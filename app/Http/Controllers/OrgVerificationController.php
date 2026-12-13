<?php

namespace App\Http\Controllers;

use App\Models\CaseNote;
use App\Models\CaseRecord;
use App\Models\CaseVolunteerAssignment;
use App\Models\Organization;
use App\Models\Volunteer;
use App\Models\ZakatVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

/**
 * Organization-admin volunteer assignment & final verification.
 * An org admin can assign primary + secondary volunteers (auto-suggested by area/proximity)
 * and review all submitted volunteer reports before finalizing.
 */
class OrgVerificationController extends Controller
{
    /** Resolve the organization owned by the current user, or 403. */
    private function organization(): Organization
    {
        $org = Organization::where('created_by', Auth::id())->first();
        abort_unless($org, 403, 'No organization is linked to your account.');
        return $org;
    }

    private function authorizeOrg(ZakatVerification $verification, Organization $org): void
    {
        abort_unless((int) $verification->organization_id === (int) $org->id, 403,
            'This verification belongs to another organization.');
    }

    /**
     * Rank an organization's active volunteers by geographic proximity to a beneficiary.
     */
    private function rankVolunteersForCase(CaseRecord $case, Collection $orgVolunteers): Collection
    {
        $b = $case->beneficiary;
        return $orgVolunteers->map(function (Volunteer $v) use ($b) {
            $tier = 4;
            $matchLabel = 'Other Area';
            if ($b) {
                if ($b->geo_area_id && $v->primary_area_id && (int) $v->primary_area_id === (int) $b->geo_area_id) {
                    $tier = 1;
                    $matchLabel = 'Exact Union/Area';
                } elseif ($b->upazila && $v->upazila && strcasecmp(trim($v->upazila), trim($b->upazila)) === 0) {
                    $tier = 2;
                    $matchLabel = 'Nearby (Same Upazila)';
                } elseif ($b->district && $v->district && strcasecmp(trim($v->district), trim($b->district)) === 0) {
                    $tier = 3;
                    $matchLabel = 'Same District';
                }
            }

            return (object) [
                'volunteer'  => $v,
                'tier'       => $tier,
                'matchLabel' => $matchLabel,
            ];
        })->sortBy([
            ['tier', 'asc'],
            fn ($a, $b) => strcmp($a->volunteer->name_en ?? '', $b->volunteer->name_en ?? ''),
        ])->values();
    }

    public function index(Request $request)
    {
        $org = $this->organization();

        $orgVolunteers = Volunteer::where('organization_id', $org->id)
            ->whereIn('status', ['active', 'verified'])
            ->orderBy('name_en')
            ->get();

        // Cases owned by this org OR unassigned (never show cases claimed by another org)
        $caseQuery = CaseRecord::with(['beneficiary.geoArea', 'assignments.volunteer', 'assignedVolunteer'])
            ->whereIn('stage', ['assessment', 'field_verification', 'supervisor_review'])
            ->where(function ($q) use ($org) {
                $q->whereNull('organization_id')
                  ->orWhere('organization_id', $org->id);
            });

        if ($request->filled('case_search')) {
            $s = $request->case_search;
            $caseQuery->where(function ($q) use ($s) {
                $q->where('case_no', 'like', "%{$s}%")
                  ->orWhereHas('beneficiary', function ($bq) use ($s) {
                      $bq->where('primary_person_name', 'like', "%{$s}%")
                         ->orWhere('district', 'like', "%{$s}%")
                         ->orWhere('upazila', 'like', "%{$s}%");
                  });
            });
        }

        // Prioritize cases in the organization's district first
        if ($org->district) {
            $caseQuery->orderByRaw(
                'CASE WHEN EXISTS (SELECT 1 FROM beneficiaries b WHERE b.id = cases.beneficiary_id AND b.district = ?) THEN 0 ELSE 1 END',
                [$org->district]
            );
        }

        $assignableCases = $caseQuery->orderByDesc('created_at')
            ->paginate(10, ['*'], 'case_page')
            ->withQueryString();

        // Build suggested volunteer rankings per case
        $suggestedByCase = [];
        foreach ($assignableCases as $c) {
            $suggestedByCase[$c->id] = $this->rankVolunteersForCase($c, $orgVolunteers);
        }

        $pending = ZakatVerification::with(['beneficiary', 'volunteer.user', 'caseRecord.assignments', 'verifiedArea'])
            ->where('organization_id', $org->id)
            ->where('verifier_type', 'volunteer')
            ->where('status', 'submitted')
            ->orderByDesc('updated_at')
            ->get();

        $history = ZakatVerification::with(['beneficiary', 'volunteer.user', 'reviewer'])
            ->where('organization_id', $org->id)
            ->whereIn('status', ['approved', 'rejected'])
            ->orderByDesc('reviewed_at')
            ->limit(30)->get();

        return view('public.organization.verifications.index', compact(
            'pending',
            'history',
            'org',
            'orgVolunteers',
            'assignableCases',
            'suggestedByCase'
        ));
    }

    public function assignVolunteers(Request $request, CaseRecord $case)
    {
        $org = $this->organization();

        $data = $request->validate([
            'primary_volunteer_id'    => 'required|exists:volunteers,id',
            'secondary_volunteer_ids' => 'nullable|array',
            'secondary_volunteer_ids.*' => 'exists:volunteers,id',
        ]);

        $primary = Volunteer::where('id', $data['primary_volunteer_id'])
            ->where('organization_id', $org->id)
            ->whereIn('status', ['active', 'verified'])
            ->firstOrFail();

        $secondaryIds = collect($data['secondary_volunteer_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id !== (int) $primary->id)
            ->unique()
            ->values();

        if ($secondaryIds->isNotEmpty()) {
            $validCount = Volunteer::whereIn('id', $secondaryIds)
                ->where('organization_id', $org->id)
                ->whereIn('status', ['active', 'verified'])
                ->count();
            abort_unless($validCount === $secondaryIds->count(), 403, 'All assigned volunteers must belong to your organization.');
        }

        $claimedByOther = false;
        DB::transaction(function () use ($case, $org, $primary, $secondaryIds, &$claimedByOther) {
            $locked = CaseRecord::where('id', $case->id)->lockForUpdate()->firstOrFail();
            if ($locked->organization_id !== null && (int) $locked->organization_id !== (int) $org->id) {
                $claimedByOther = true;
                return;
            }

            CaseVolunteerAssignment::where('case_id', $locked->id)
                ->where('organization_id', $org->id)
                ->delete();

            CaseVolunteerAssignment::create([
                'case_id'         => $locked->id,
                'volunteer_id'    => $primary->id,
                'organization_id' => $org->id,
                'role'            => 'primary',
                'assigned_by'     => Auth::id(),
            ]);

            foreach ($secondaryIds as $secId) {
                CaseVolunteerAssignment::create([
                    'case_id'         => $locked->id,
                    'volunteer_id'    => $secId,
                    'organization_id' => $org->id,
                    'role'            => 'secondary',
                    'assigned_by'     => Auth::id(),
                ]);
            }

            $updates = [
                'organization_id'       => $org->id,
                'assigned_volunteer_id' => $primary->id,
            ];
            if ($locked->stage === 'assessment') {
                $updates['stage'] = 'field_verification';
            }
            $locked->update($updates);
        });

        if ($claimedByOther) {
            return back()->with('error', 'This application has already been claimed by another partner organization.');
        }

        activity('verification')
            ->causedBy(Auth::user())
            ->performedOn($case)
            ->withProperties([
                'role' => 'org_admin',
                'primary_volunteer_id' => $primary->id,
                'secondary_count' => $secondaryIds->count(),
            ])
            ->log('Org Admin assigned Primary: ' . $primary->name_en . ($secondaryIds->isNotEmpty() ? ' (+' . $secondaryIds->count() . ' secondary)' : ''));

        return back()->with('success', "Assigned {$primary->name_en} (Primary)" . ($secondaryIds->isNotEmpty() ? " and {$secondaryIds->count()} secondary volunteer(s)" : '') . " to {$case->case_no}.");
    }

    public function show(ZakatVerification $verification)
    {
        $org = $this->organization();
        $this->authorizeOrg($verification, $org);

        $verification->load(['beneficiary.household', 'beneficiary.geoArea', 'volunteer.user', 'caseRecord.assignments.volunteer', 'reviewer']);
        $case = $verification->caseRecord;

        $allReports = $case
            ? ZakatVerification::with('volunteer')
                ->where('case_id', $case->id)
                ->orderByRaw('CASE WHEN volunteer_id = ? THEN 0 ELSE 1 END', [$case->assigned_volunteer_id ?? 0])
                ->latest()
                ->get()
            : collect([$verification]);

        $roleByVolunteer = $case
            ? $case->assignments->pluck('role', 'volunteer_id')
            : collect();

        $activities = $case
            ? Activity::where('subject_type', CaseRecord::class)->where('subject_id', $case->id)->with('causer')->latest()->get()
            : collect();

        return view('public.organization.verifications.show', compact(
            'verification',
            'case',
            'activities',
            'org',
            'allReports',
            'roleByVolunteer'
        ));
    }

    public function finalize(Request $request, ZakatVerification $verification)
    {
        $org = $this->organization();
        $this->authorizeOrg($verification, $org);
        abort_unless($verification->status === 'submitted', 422, 'This verification has already been finalized.');

        $data = $request->validate([
            'decision'        => 'required|in:approve,reject',
            'approved_amount' => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:2000',
        ]);

        $case = $verification->caseRecord;
        $newStatus = $data['decision'] === 'approve' ? 'approved' : 'rejected';

        if ($data['decision'] === 'approve') {
            $verification->update(['status' => 'approved', 'reviewed_by' => Auth::id(), 'reviewed_at' => now()]);
            $final = $data['approved_amount'] ?? $verification->recommended_amount ?? optional($case)->requested_amount;
            if ($case) {
                $case->update(['stage' => 'approved', 'approved_amount' => $final]);
                $case->beneficiary?->update(['status' => 'approved']);
            }
            $desc = 'Org-admin finalized: APPROVED' . ($final ? ' (৳' . number_format((float) $final) . ')' : '');
        } else {
            $verification->update(['status' => 'rejected', 'reviewed_by' => Auth::id(), 'reviewed_at' => now()]);
            if ($case) {
                $case->update(['stage' => 'rejected']);
                $case->beneficiary?->update(['status' => 'rejected', 'rejection_reason' => $data['notes'] ?? 'Rejected at final verification']);
            }
            $desc = 'Org-admin finalized: REJECTED';
        }

        // Sync status of any other submitted volunteer reports for the same case
        if ($case) {
            ZakatVerification::where('case_id', $case->id)
                ->where('id', '!=', $verification->id)
                ->where('status', 'submitted')
                ->update([
                    'status'      => $newStatus,
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                ]);
        }

        if ($case && ! empty($data['notes'])) {
            CaseNote::create([
                'case_id' => $case->id, 'author_id' => Auth::id(),
                'note_type' => 'decision', 'body' => $data['notes'],
            ]);
        }

        if ($case) {
            activity('verification')->causedBy(Auth::user())->performedOn($case)
                ->withProperties(['role' => 'org_admin', 'decision' => $data['decision'], 'approved_amount' => $data['approved_amount'] ?? null])
                ->log($desc);
        }

        return redirect()->route('organization.verifications.index')
            ->with('success', 'Final verification recorded: ' . strtoupper($data['decision']) . '.');
    }

    public function checkGovAllowance(ZakatVerification $verification)
    {
        $org = $this->organization();
        $this->authorizeOrg($verification, $org);

        if ($verification->beneficiary) {
            app(\App\Services\GovAllowanceService::class)->checkAndSave($verification->beneficiary);
        }

        return back()->with('success', 'BD Gov allowance status checked for this applicant.');
    }
}
