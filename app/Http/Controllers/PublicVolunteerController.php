<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PublicVolunteerController extends Controller
{
    public function create()
    {
        // Load active/approved organizations for selection
        $organizations = Organization::whereIn('status', ['active', 'verified'])
            ->select('id', 'name_en', 'name_bn', 'type', 'district', 'org_code')
            ->orderBy('name_en')
            ->get();

        return view('public.volunteer.register', compact('organizations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email',
            'mobile'          => 'required|string|max:20',
            'nid_no'          => 'required|string|max:30',
            'organization_id' => 'required|exists:organizations,id',
            'division'        => 'required|string',
            'district'        => 'required|string',
            'upazila'         => 'nullable|string',
            'union'           => 'nullable|string',
            'district_id'     => 'required|exists:geographic_areas,id',
            'upazila_id'      => 'nullable|exists:geographic_areas,id',
            'union_id'        => 'nullable|exists:geographic_areas,id',
            'password'        => 'required|string|min:8|confirmed',
        ]);

        // Most specific selected area becomes the volunteer's primary area.
        $primaryAreaId = $request->union_id ?: $request->upazila_id ?: $request->district_id;

        // Create user account
        $user = User::create([
            'name'      => $request->name,
            'name_bn'   => $request->name_bn,
            'email'     => $request->email,
            'mobile'    => $request->mobile,
            'password'  => Hash::make($request->password),
            'user_type' => 'volunteer',
            'status'    => 'active',
        ]);

        $user->assignRole('volunteer');

        // Create volunteer profile with organization link and referral code
        Volunteer::create([
            'volunteer_code'   => Volunteer::generateCode(),
            'referral_code'    => Volunteer::generateReferralCode(),
            'user_id'          => $user->id,
            'organization_id'  => $request->organization_id,
            'nid_no'           => $request->nid_no,
            'name_en'          => $request->name,
            'name_bn'          => $request->name_bn ?? $request->name,
            'mobile'           => $request->mobile,
            'occupation'       => $request->occupation,
            'division'         => $request->division,
            'district'         => $request->district,
            'upazila'          => $request->upazila,
            'union_name'       => $request->union,
            'primary_area_id'  => $primaryAreaId,
            'address_bn'       => $request->address,
            'status'           => 'pending',   // Requires admin approval
            'coverage_level'   => $request->coverage_level ?? 'union',
        ]);

        Auth::login($user);

        return redirect()->route('volunteer.dashboard')
            ->with('success', 'Your volunteer application has been submitted! We will review it within 3 business days. আপনার স্বেচ্ছাসেবী আবেদন জমা হয়েছে!');
    }

    public function dashboard(Request $request)
    {
        $user      = Auth::user();
        $volunteer = Volunteer::with('organization')->where('user_id', $user->id)->first();

        $referralStats = null;
        $leaderboardRank = null;
        $collections = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 8);
        $verificationsCount = 0;

        if ($volunteer) {
            $leaderboardRank = Volunteer::where('total_collected_via_referral', '>', $volunteer->total_collected_via_referral)->count() + 1;
            $verificationsCount = \App\Models\ZakatVerification::where('volunteer_id', $volunteer->id)->count();

            if ($volunteer->referral_code) {
                $referralStats = \App\Models\Collection::where('referral_code', $volunteer->referral_code)
                    ->where('payment_status', 'paid')
                    ->selectRaw('COUNT(*) as donor_count, SUM(amount) as total_amount')
                    ->first();

                $colQuery = \App\Models\Collection::with('donor')
                    ->where('referral_code', $volunteer->referral_code)
                    ->where('payment_status', 'paid');

                if ($request->filled('col_search')) {
                    $s = $request->col_search;
                    $colQuery->where(function ($q) use ($s) {
                        $q->where('receipt_no', 'like', "%{$s}%")
                          ->orWhere('payment_gateway', 'like', "%{$s}%");
                    });
                }

                $collections = $colQuery->orderByDesc('created_at')
                    ->paginate(8, ['*'], 'col_page')
                    ->withQueryString();
            }
        }

        return view('public.volunteer.dashboard', compact(
            'user',
            'volunteer',
            'referralStats',
            'leaderboardRank',
            'collections',
            'verificationsCount'
        ));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $volunteer = Volunteer::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'name_bn'        => 'nullable|string|max:255',
            'mobile'         => 'required|string|max:20',
            'occupation'     => 'nullable|string|max:255',
            'coverage_level' => 'nullable|in:union,upazila,district',
            'address_bn'     => 'nullable|string|max:500',
        ]);

        $user->update([
            'name'    => $validated['name'],
            'name_bn' => $validated['name_bn'] ?? $user->name_bn,
            'mobile'  => $validated['mobile'],
        ]);

        $volunteer->update([
            'name_en'        => $validated['name'],
            'name_bn'        => $validated['name_bn'] ?? $volunteer->name_bn,
            'mobile'         => $validated['mobile'],
            'occupation'     => $validated['occupation'] ?? $volunteer->occupation,
            'coverage_level' => $validated['coverage_level'] ?? $volunteer->coverage_level,
            'address_bn'     => $validated['address_bn'] ?? $volunteer->address_bn,
        ]);

        return redirect()->route('volunteer.dashboard')
            ->with('success', 'Volunteer profile updated successfully!');
    }
}
