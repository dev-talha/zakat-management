<?php

namespace App\Http\Controllers;

use App\Models\CaseRecord;
use App\Models\CaseNote;
use App\Models\Volunteer;
use App\Models\ZakatVerification;
use App\Services\MLScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Models\Activity;

/**
 * Volunteer-facing initial verification. Every query is scoped to the
 * logged-in active volunteer's union (primary_area_id) so a volunteer can
 * neither see nor act on applications from any other union.
 */
class VolunteerVerificationController extends Controller
{
    /** Resolve the active volunteer for the current user, or 403. */
    private function volunteer(): Volunteer
    {
        $vol = Volunteer::where('user_id', Auth::id())->whereIn('status', ['active', 'verified'])->first();
        abort_unless($vol, 403, 'Only active (verified) volunteers can access verifications.');
        return $vol;
    }

    /** Allow if assigned to this volunteer (Primary/Secondary), or unassigned in same union. */
    private function authorizeUnion(CaseRecord $case, Volunteer $vol): void
    {
        $isAssigned = $case->assignments()->where('volunteer_id', $vol->id)->exists()
            || (int) $case->assigned_volunteer_id === (int) $vol->id;

        if ($isAssigned) {
            return;
        }

        $hasAnyAssignments = $case->assignments()->exists();
        abort_unless(
            ! $hasAnyAssignments && $vol->primary_area_id && $case->beneficiary && (int) $case->beneficiary->geo_area_id === (int) $vol->primary_area_id,
            403,
            'This application is assigned to another volunteer or belongs to another area.'
        );
    }

    public function index()
    {
        $vol = $this->volunteer();

        $cases = CaseRecord::with(['beneficiary.household', 'beneficiary.geoArea', 'assignedVolunteer.user', 'assignments'])
            ->where(function ($q) use ($vol) {
                $q->whereHas('assignments', fn ($aq) => $aq->where('volunteer_id', $vol->id))
                  ->orWhere('assigned_volunteer_id', $vol->id);
                if ($vol->primary_area_id) {
                    $q->orWhere(function ($uq) use ($vol) {
                        $uq->whereDoesntHave('assignments')
                           ->whereHas('beneficiary', fn ($bq) => $bq->where('geo_area_id', $vol->primary_area_id));
                    });
                }
            })
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('public.volunteer.verifications.index', compact('cases', 'vol'));
    }

    public function show(CaseRecord $case)
    {
        $vol = $this->volunteer();
        $this->authorizeUnion($case, $vol);

        // Only auto-claim if no org-admin assignments exist yet
        if (! $case->assigned_volunteer_id && ! $case->assignments()->exists()) {
            $case->update(['assigned_volunteer_id' => $vol->id]);
        }

        $case->load(['beneficiary.household', 'beneficiary.geoArea', 'assignedVolunteer.user', 'assignments.volunteer', 'notes.author']);
        $verification = ZakatVerification::where('case_id', $case->id)->where('volunteer_id', $vol->id)->latest()->first();
        $myAssignment = $case->assignments->firstWhere('volunteer_id', $vol->id);
        $activities = $this->activityFor($case);

        return view('public.volunteer.verifications.show', compact('case', 'vol', 'verification', 'myAssignment', 'activities'));
    }

    public function submit(Request $request, CaseRecord $case)
    {
        $vol = $this->volunteer();
        $this->authorizeUnion($case, $vol);

        $data = $request->validate([
            'recommendation'     => 'required|in:approve,reject,reduce_amount,needs_more_info',
            'requested_amount'   => 'nullable|numeric|min:0',
            'recommended_amount' => 'nullable|numeric|min:0',
            'notes_bn'           => 'nullable|string|max:2000',
        ]);

        if ($request->filled('requested_amount')) {
            $case->requested_amount = $data['requested_amount'];
        }
        // A concrete recommendation moves the case to org-admin final review;
        // "needs more info" keeps it in the field-verification stage.
        $case->stage = in_array($data['recommendation'], ['approve', 'reject', 'reduce_amount'])
            ? 'supervisor_review'
            : 'field_verification';
        if (! $case->assigned_volunteer_id) {
            $case->assigned_volunteer_id = $vol->id;
        }
        $case->save();

        $case->beneficiary->update(['status' => 'under_review']);

        // Auto-rescore with ML service if verified positively
        if (in_array($data['recommendation'], ['approve', 'reduce_amount']) && $case->beneficiary) {
            try {
                $mlService = app(MLScoringService::class);
                $cat = $case->beneficiary->zakat_category ?? 'fakir';
                $scoringResult = $mlService->predictPriorityScore($case->beneficiary, $cat);
                $score = (float) $scoringResult['score'];

                $case->beneficiary->update([
                    'ml_priority_score'      => $score,
                    'ml_model_version'       => $scoringResult['version'],
                    'ml_feature_vector_json' => $scoringResult['feature_vector'],
                    'vulnerability_score'    => (int) round($score),
                    'ai_score'               => (int) round($score),
                ]);
            } catch (\Throwable $e) {
                Log::warning('VolunteerVerification ML auto-rescore failed: ' . $e->getMessage());
            }
        }

        ZakatVerification::updateOrCreate(
            ['case_id' => $case->id, 'volunteer_id' => $vol->id],
            [
                'beneficiary_id'   => $case->beneficiary_id,
                'verifier_id'      => Auth::id(),
                'verifier_type'    => 'volunteer',
                'organization_id'  => $vol->organization_id,
                'verified_area_id' => $case->beneficiary->geo_area_id,
                'is_within_authority' => true,
                'recommendation'   => $data['recommendation'],
                'recommended_amount' => $data['recommended_amount'] ?? null,
                'notes_bn'         => $data['notes_bn'] ?? null,
                'status'           => 'submitted',
                'visit_date'       => now(),
            ]
        );

        if (! empty($data['notes_bn'])) {
            CaseNote::create([
                'case_id' => $case->id, 'author_id' => Auth::id(),
                'note_type' => 'assessment', 'body' => $data['notes_bn'],
            ]);
        }

        $amountTxt = ($data['recommended_amount'] ?? null) ? ' (৳' . number_format((float) $data['recommended_amount']) . ')' : '';
        activity('verification')
            ->causedBy(Auth::user())
            ->performedOn($case)
            ->withProperties([
                'role' => 'volunteer',
                'recommendation' => $data['recommendation'],
                'recommended_amount' => $data['recommended_amount'] ?? null,
                'union' => optional($case->beneficiary->geoArea)->name_en,
            ])
            ->log('Volunteer ' . $vol->name_en . ' submitted initial verification: ' . strtoupper($data['recommendation']) . $amountTxt);

        return redirect()->route('volunteer.verifications.show', $case)
            ->with('success', 'Initial verification submitted. Awaiting organization admin final review.');
    }

    public function note(Request $request, CaseRecord $case)
    {
        $vol = $this->volunteer();
        $this->authorizeUnion($case, $vol);

        $data = $request->validate(['body' => 'required|string|max:2000']);
        CaseNote::create([
            'case_id' => $case->id, 'author_id' => Auth::id(),
            'note_type' => 'general', 'body' => $data['body'],
        ]);

        activity('verification')->causedBy(Auth::user())->performedOn($case)
            ->withProperties(['role' => 'volunteer'])
            ->log('Volunteer ' . $vol->name_en . ' added a note');

        return back()->with('success', 'Note added.');
    }

    public function checkGovAllowance(CaseRecord $case)
    {
        $vol = $this->volunteer();
        $this->authorizeUnion($case, $vol);

        if ($case->beneficiary) {
            app(\App\Services\GovAllowanceService::class)->checkAndSave($case->beneficiary);
        }

        return back()->with('success', 'BD Gov allowance status checked for this applicant.');
    }

    private function activityFor(CaseRecord $case)
    {
        return Activity::where('subject_type', CaseRecord::class)
            ->where('subject_id', $case->id)
            ->with('causer')->latest()->get();
    }
}
