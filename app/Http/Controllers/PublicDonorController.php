<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Donor;
use App\Models\DonorAddress;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PublicDonorController extends Controller
{
    public function create()
    {
        if (Auth::check()) {
            return Auth::user()->user_type === 'donor'
                ? redirect()->route('donor.dashboard')
                : redirect('/dashboard');
        }

        $totalDonors = \App\Models\Donor::count();
        $zakatDistributed = \App\Models\Collection::where('payment_status', 'paid')->sum('amount') ?? 0;
        return view('public.donor.register', compact('totalDonors', 'zakatDistributed'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'mobile'         => 'required|string|max:20',
            'password'       => 'required|string|min:8|confirmed',
            'donor_type'     => 'required|in:individual,corporate',
        ]);

        // Anonymity is a preference (flag), not a donor type.
        $anonymous = (bool) $request->anonymous_default;

        // Create user + donor profile (+ address) atomically so a failure
        // never leaves an orphaned user without a donor record.
        $user = DB::transaction(function () use ($request, $anonymous) {
            $user = User::create([
                'name'      => $request->name,
                'name_bn'   => $request->name_bn,
                'email'     => $request->email,
                'mobile'    => $request->mobile,
                'password'  => Hash::make($request->password),
                'user_type' => 'donor',
                'status'    => 'active',
            ]);
            $user->assignRole('donor');

            $donor = Donor::create([
                'user_id'          => $user->id,
                'donor_type'       => $request->donor_type,
                'display_name'     => $request->name,
                'anonymous_default'=> $anonymous,
                'kyc_status'       => 'pending',
            ]);

            if ($request->filled('division') || $request->filled('district')) {
                \App\Models\DonorAddress::create([
                    'donor_id'     => $donor->id,
                    'division'     => $request->division,
                    'district'     => $request->district,
                    'upazila'      => $request->upazila,
                    'union_name'   => $request->union,
                    'address_line' => $request->address,
                ]);
            }

            return $user;
        });

        // Log in the donor
        Auth::login($user);

        return redirect()->route('donor.dashboard')
            ->with('success', 'Welcome! Your donor account has been created successfully. জাযাকাল্লাহু খাইরান!');
    }

    public function dashboard(Request $request)
    {
        $user  = Auth::user();
        $donor = Donor::with('addresses')->where('user_id', $user->id)->first();
        $address = $donor?->addresses->first();

        $collections = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 8);
        $totalDonated = 0;
        $donationCount = 0;
        $latestPaid = null;
        $reminder = ['enabled' => true, 'days_before' => 15, 'hawl_date' => null];

        if ($donor) {
            $colQuery = Collection::where('donor_id', $donor->id);

            if ($request->filled('search')) {
                $s = $request->search;
                $colQuery->where(function ($q) use ($s) {
                    $q->where('receipt_no', 'like', "%{$s}%")
                      ->orWhere('payment_gateway', 'like', "%{$s}%");
                });
            }
            if ($request->filled('status')) {
                $colQuery->where('payment_status', $request->status);
            }

            $collections = $colQuery->orderByDesc('created_at')
                ->paginate(8)
                ->withQueryString();

            $totalDonated = Collection::where('donor_id', $donor->id)->where('payment_status', 'paid')->sum('amount');
            $donationCount = Collection::where('donor_id', $donor->id)->where('payment_status', 'paid')->count();
            $latestPaid = Collection::where('donor_id', $donor->id)->where('payment_status', 'paid')->latest()->first();
            $reminder = Setting::getValue('donor_hawl', 'donor_' . $donor->id, $reminder) ?: $reminder;
        }

        return view('public.donor.dashboard', compact(
            'user',
            'donor',
            'address',
            'collections',
            'totalDonated',
            'donationCount',
            'latestPaid',
            'reminder'
        ));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $donor = Donor::where('user_id', $user->id)->first();

        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'name_bn'           => 'nullable|string|max:255',
            'mobile'            => 'required|string|max:20',
            'donor_type'        => 'required|in:individual,corporate',
            'legal_name'        => 'nullable|string|max:255',
            'tax_id'            => 'nullable|string|max:100',
            'anonymous_default' => 'nullable|boolean',
            'division'          => 'nullable|string|max:100',
            'district'          => 'nullable|string|max:100',
            'upazila'           => 'nullable|string|max:100',
            'address_line'      => 'nullable|string|max:500',
        ]);

        $user->update([
            'name'    => $validated['name'],
            'name_bn' => $validated['name_bn'] ?? $user->name_bn,
            'mobile'  => $validated['mobile'],
        ]);

        if (! $donor) {
            $donor = Donor::create([
                'user_id'           => $user->id,
                'donor_type'        => $validated['donor_type'],
                'display_name'      => $validated['name'],
                'legal_name'        => $validated['legal_name'] ?? null,
                'tax_id'            => $validated['tax_id'] ?? null,
                'anonymous_default' => $request->boolean('anonymous_default'),
                'kyc_status'        => 'pending',
            ]);
        } else {
            $donor->update([
                'donor_type'        => $validated['donor_type'],
                'display_name'      => $validated['name'],
                'legal_name'        => $validated['legal_name'] ?? null,
                'tax_id'            => $validated['tax_id'] ?? null,
                'anonymous_default' => $request->boolean('anonymous_default'),
            ]);
        }

        if ($request->filled('division') || $request->filled('district') || $request->filled('address_line')) {
            $addr = DonorAddress::where('donor_id', $donor->id)->first();
            $addrData = [
                'donor_id'     => $donor->id,
                'division'     => $validated['division'] ?? null,
                'district'     => $validated['district'] ?? null,
                'upazila'      => $validated['upazila'] ?? null,
                'address_line' => $validated['address_line'] ?? null,
            ];
            if ($addr) {
                $addr->update($addrData);
            } else {
                DonorAddress::create($addrData);
            }
        }

        return redirect()->route('donor.dashboard')
            ->with('success', 'Your donor profile has been updated successfully!');
    }

    public function updateReminder(Request $request)
    {
        $user = Auth::user();
        $donor = Donor::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'enabled'     => 'nullable|boolean',
            'days_before' => 'required|integer|min:1|max:90',
            'hawl_date'   => 'nullable|date',
        ]);

        Setting::setValue('donor_hawl', 'donor_' . $donor->id, [
            'enabled'     => $request->boolean('enabled'),
            'days_before' => (int) $validated['days_before'],
            'hawl_date'   => $validated['hawl_date'] ?? null,
        ], 'Donor Hawl Zakat reminder preference');

        return redirect()->route('donor.dashboard')
            ->with('success', 'Hawl (Zakat Year) reminder settings saved!');
    }

    public function certificate()
    {
        $user = Auth::user();
        $donor = Donor::with('addresses')->where('user_id', $user->id)->first();
        $paidCollections = $donor
            ? Collection::where('donor_id', $donor->id)->where('payment_status', 'paid')->orderByDesc('created_at')->get()
            : collect();
        $totalDonated = $paidCollections->sum('amount');

        return view('public.donor.certificate', compact('user', 'donor', 'paidCollections', 'totalDonated'));
    }
}
