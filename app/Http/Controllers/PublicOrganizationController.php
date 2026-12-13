<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Organization;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\ZakatVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PublicOrganizationController extends Controller
{
    public function create()
    {
        return view('public.organization.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en'              => 'required|string|max:255',
            'contact_person_name'  => 'required|string|max:255',
            'contact_mobile'       => 'required|string|max:20',
            'contact_email'        => 'required|email',
            'division'             => 'required|string',
            'district'             => 'required|string',
            'email'                => 'required|email|unique:users,email',
            'admin_name'           => 'required|string|max:255',
            'password'             => 'required|string|min:8|confirmed',
        ]);

        // Create admin user for the organization
        $user = User::create([
            'name'      => $request->admin_name,
            'email'     => $request->email,
            'mobile'    => $request->contact_mobile,
            'password'  => Hash::make($request->password),
            'user_type' => 'org_admin',
            'status'    => 'active',
        ]);

        $user->assignRole('organization');

        // Create organization profile
        Organization::create([
            'org_code'             => Organization::generateCode(),
            'referral_code'        => Organization::generateReferralCode(),
            'name_en'              => $request->name_en,
            'name_bn'              => $request->name_bn,
            'type'                 => $request->org_type ?? 'ngo',
            'registration_no'      => $request->registration_no,
            'trade_license_no'     => $request->trade_license_no,
            'ngo_registration_no'  => $request->ngo_registration_no,
            'contact_person_name'  => $request->contact_person_name,
            'contact_mobile'       => $request->contact_mobile,
            'contact_email'        => $request->contact_email,
            'website'              => $request->website,
            'description_bn'       => $request->description,
            'division'             => $request->division,
            'district'             => $request->district,
            'upazila'              => $request->upazila,
            'union_name'           => $request->union,
            'address'              => $request->address,
            'status'               => 'pending',  // Requires admin verification
            'created_by'           => $user->id,
        ]);

        Auth::login($user);

        return redirect()->route('organization.dashboard')
            ->with('success', 'Your organization has been registered! Our team will review your application within 5–7 business days.');
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $org = Organization::where('created_by', $user->id)->first();

        $leaderboardRank = null;
        $activeVolunteersCount = 0;
        $casesHandledCount = 0;
        $pendingVerificationsCount = 0;
        $volunteers = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 8);
        $collections = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 8);

        if ($org) {
            $leaderboardRank = Organization::where('total_collected_via_referral', '>', $org->total_collected_via_referral)->count() + 1;

            $activeVolunteersCount = Volunteer::where('organization_id', $org->id)
                ->whereIn('status', ['active', 'verified'])
                ->count();

            $casesHandledCount = ZakatVerification::where('organization_id', $org->id)->count();
            $pendingVerificationsCount = ZakatVerification::where('organization_id', $org->id)
                ->where('status', 'pending')
                ->count();

            // Searchable & paginated volunteers
            $volQuery = Volunteer::where('organization_id', $org->id);
            if ($request->filled('vol_search')) {
                $s = $request->vol_search;
                $volQuery->where(function ($q) use ($s) {
                    $q->where('name_en', 'like', "%{$s}%")
                      ->orWhere('name_bn', 'like', "%{$s}%")
                      ->orWhere('volunteer_code', 'like', "%{$s}%")
                      ->orWhere('mobile', 'like', "%{$s}%")
                      ->orWhere('district', 'like', "%{$s}%");
                });
            }
            if ($request->filled('vol_status')) {
                $volQuery->where('status', $request->vol_status);
            }
            $volunteers = $volQuery->orderByDesc('created_at')
                ->paginate(8, ['*'], 'vol_page')
                ->withQueryString();

            // Searchable & paginated collections via this org or its volunteers
            $refCodes = Volunteer::where('organization_id', $org->id)
                ->whereNotNull('referral_code')
                ->pluck('referral_code')
                ->all();
            if ($org->referral_code) {
                $refCodes[] = $org->referral_code;
            }

            if (! empty($refCodes)) {
                $colQuery = Collection::with('donor')
                    ->whereIn('referral_code', $refCodes)
                    ->where('payment_status', 'paid');

                if ($request->filled('col_search')) {
                    $cs = $request->col_search;
                    $colQuery->where(function ($q) use ($cs) {
                        $q->where('receipt_no', 'like', "%{$cs}%")
                          ->orWhere('referral_code', 'like', "%{$cs}%")
                          ->orWhere('payment_gateway', 'like', "%{$cs}%");
                    });
                }

                $collections = $colQuery->orderByDesc('created_at')
                    ->paginate(8, ['*'], 'col_page')
                    ->withQueryString();
            }
        }

        return view('public.organization.dashboard', compact(
            'user',
            'org',
            'leaderboardRank',
            'activeVolunteersCount',
            'casesHandledCount',
            'pendingVerificationsCount',
            'volunteers',
            'collections'
        ));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $org = Organization::where('created_by', $user->id)->firstOrFail();

        $validated = $request->validate([
            'name_en'              => 'required|string|max:255',
            'name_bn'              => 'nullable|string|max:255',
            'type'                 => 'required|in:ngo,mosque,madrasa,foundation,club,other',
            'contact_person_name'  => 'required|string|max:255',
            'contact_mobile'       => 'required|string|max:20',
            'contact_email'        => 'required|email|max:255',
            'website'              => 'nullable|string|max:255',
            'registration_no'      => 'nullable|string|max:100',
            'trade_license_no'     => 'nullable|string|max:100',
            'ngo_registration_no'  => 'nullable|string|max:100',
            'division'             => 'nullable|string|max:100',
            'district'             => 'nullable|string|max:100',
            'upazila'              => 'nullable|string|max:100',
            'union_name'           => 'nullable|string|max:100',
            'address'              => 'nullable|string|max:500',
            'description_bn'       => 'nullable|string|max:1000',
        ]);

        $org->update($validated);

        return redirect()->route('organization.dashboard')
            ->with('success', 'Organization profile updated successfully!');
    }

    public function updateVolunteerStatus(Request $request, Volunteer $volunteer)
    {
        $user = Auth::user();
        $org = Organization::where('created_by', $user->id)->firstOrFail();

        if ($volunteer->organization_id !== $org->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|in:active,suspended',
        ]);

        $volunteer->update(['status' => $request->status]);

        return redirect()->route('organization.dashboard')
            ->with('success', "Volunteer {$volunteer->name_en} status updated to " . ucfirst($request->status) . '.');
    }
}
