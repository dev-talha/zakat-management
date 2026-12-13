@extends('layouts.public')

@section('title', 'Donor Dashboard | দাতার ড্যাশবোর্ড')

@push('styles')
<style>
    .dash-hero { background: linear-gradient(135deg, #0d6e3f 0%, #065f46 100%); padding: 40px 0; color: white; }
    .dash-stat { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 16px; padding: 20px; }
    .dash-stat .stat-num { font-size: 1.8rem; font-weight: 800; display: block; }
    .dash-stat .stat-lbl { font-size: 0.78rem; opacity: 0.75; }
    .dash-card { background: white; border: 1px solid #e5e7eb; border-radius: 16px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
    .dash-card h5 { font-weight: 700; color: #111827; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid #f3f4f6; }
    .status-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
    .status-active   { background: #f0fdf4; color: #166534; }
    .status-pending  { background: #fffbeb; color: #92400e; }
    .quick-action { display: flex; align-items: center; gap: 14px; padding: 16px; border: 1.5px solid #e5e7eb; border-radius: 12px; text-decoration: none; color: inherit; transition: all 0.2s ease; }
    .quick-action:hover { border-color: #10b981; background: #f0fdf4; color: inherit; }
    .quick-action .qa-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
</style>
@endpush

@section('content')
{{-- Donor Hero --}}
<div class="dash-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:56px;height:56px;background:rgba(255,255,255,0.15);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;">🙏</div>
                    <div>
                        <h2 style="font-size:1.3rem;font-weight:700;margin:0;">As-salamu alaykum, {{ $user->name }}!</h2>
                        <div style="font-size:0.82rem;opacity:0.75;"><i class="bi bi-heart-fill me-1" style="color:#f59e0b;"></i> Zakat Donor</div>
                    </div>
                </div>
                @if($donor && $donor->kyc_status !== 'verified')
                <div style="background:rgba(245,158,11,0.2);border:1px solid rgba(245,158,11,0.4);border-radius:10px;padding:12px 16px;font-size:0.82rem;">
                    <i class="bi bi-exclamation-triangle-fill me-2" style="color:#fbbf24;"></i>
                    Your KYC verification is pending. You can still pay Zakat anytime and update your profile details below.
                </div>
                @endif
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-4"><div class="dash-stat text-center"><span class="stat-num">৳{{ number_format($totalDonated ?? 0) }}</span><span class="stat-lbl">Total Donated</span></div></div>
                    <div class="col-4"><div class="dash-stat text-center"><span class="stat-num">{{ $donationCount ?? 0 }}</span><span class="stat-lbl">Donations Made</span></div></div>
                    <div class="col-4"><div class="dash-stat text-center"><span class="stat-num">{{ $donationCount ?? 0 }}</span><span class="stat-lbl">Families Helped</span></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Dashboard Content --}}
<div style="background:#f8faf9;padding:40px 0;min-height:60vh;">
    <div class="container">
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="row g-4">
            {{-- Left --}}
            <div class="col-lg-8">
                {{-- Quick Actions --}}
                <div class="dash-card">
                    <h5><i class="bi bi-lightning-charge-fill me-2" style="color:#10b981;"></i>Quick Actions</h5>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <a href="{{ route('public.calculator') }}" class="quick-action">
                                <div class="qa-icon" style="background:#f0fdf4;color:#10b981;"><i class="bi bi-calculator-fill"></i></div>
                                <div>
                                    <div style="font-weight:700;font-size:0.9rem;">Calculate Zakat</div>
                                    <div style="font-size:0.78rem;color:#9ca3af;">Shariah-certified calculator</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ url('/pay') }}" class="quick-action">
                                <div class="qa-icon" style="background:#eff6ff;color:#3b82f6;"><i class="bi bi-credit-card-fill"></i></div>
                                <div>
                                    <div style="font-weight:700;font-size:0.9rem;">Pay Zakat Now</div>
                                    <div style="font-size:0.78rem;color:#9ca3af;">bKash, Nagad, SSLCommerz</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('donor.certificate') }}" class="quick-action">
                                <div class="qa-icon" style="background:#fffbeb;color:#f59e0b;"><i class="bi bi-file-earmark-pdf-fill"></i></div>
                                <div>
                                    <div style="font-weight:700;font-size:0.9rem;">Download Receipts</div>
                                    <div style="font-size:0.78rem;color:#9ca3af;">Tax certificates &amp; receipts</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('public.transparency') }}" class="quick-action">
                                <div class="qa-icon" style="background:#f5f3ff;color:#8b5cf6;"><i class="bi bi-eye-fill"></i></div>
                                <div>
                                    <div style="font-weight:700;font-size:0.9rem;">Track Impact</div>
                                    <div style="font-size:0.78rem;color:#9ca3af;">See where your Zakat went</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Donation History --}}
                <div class="dash-card" id="historySection">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2" style="border-bottom:2px solid #f3f4f6;">
                        <h5 class="mb-0 pb-0 border-0"><i class="bi bi-clock-history me-2" style="color:#3b82f6;"></i>Donation History</h5>
                        <span class="badge bg-light text-dark border">{{ $collections->total() }} Records</span>
                    </div>

                    <div style="background:#f0fdf4;border:1px solid #dcfce7;border-radius:10px;padding:12px;font-size:0.78rem;color:#15803d;margin-bottom:16px;display:flex;align-items:start;gap:8px;">
                        <i class="bi bi-shield-lock-fill" style="font-size:1.1rem;margin-top:1px;"></i>
                        <div class="privacyNoticeTxt">
                            Privacy Shield Active: Your exact donation amounts are confidential. Public leaderboards use range bands only.
                        </div>
                    </div>

                    <form method="GET" action="{{ route('donor.dashboard') }}#historySection" class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search receipt no or gateway..." value="{{ request('search') }}">
                        </div>
                        <div class="col-sm-3">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All Status</option>
                                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                        </div>
                        <div class="col-sm-3 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="bi bi-search"></i> Filter</button>
                            @if(request('search') || request('status'))
                            <a href="{{ route('donor.dashboard') }}#historySection" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>

                    @if($collections->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                                <thead style="background:#f3f4f6;color:#6b7280;font-weight:600;">
                                    <tr>
                                        <th>Date</th>
                                        <th>Receipt No</th>
                                        <th>Method</th>
                                        <th>Status</th>
                                        <th class="text-end">Amount</th>
                                        <th class="text-end">Receipt</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($collections as $col)
                                    <tr>
                                        <td style="color:#6b7280;">{{ $col->created_at->format('d M Y') }}</td>
                                        <td style="font-weight:600;color:#111827;">{{ $col->receipt_no }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ strtoupper($col->payment_gateway ?? 'N/A') }}</span></td>
                                        <td>
                                            @if($col->payment_status === 'paid')
                                                <span class="status-badge status-active"><i class="bi bi-check-circle-fill"></i> Paid</span>
                                            @else
                                                <span class="status-badge status-pending"><i class="bi bi-clock-fill"></i> Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-end" style="font-weight:700;color:#0d6e3f;">৳{{ number_format($col->amount) }}</td>
                                        <td class="text-end">
                                            @if($col->payment_status === 'paid')
                                            <a href="{{ route('payment.success', ['receipt' => $col->receipt_no]) }}" class="btn btn-sm btn-outline-success py-0 px-2" style="font-size:0.75rem;">
                                                <i class="bi bi-receipt"></i> View
                                            </a>
                                            @else
                                            <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($collections->hasPages())
                        <div class="mt-3">
                            {{ $collections->links('pagination::bootstrap-5') }}
                        </div>
                        @endif
                    @else
                        <div style="text-align:center;padding:40px 20px;">
                            <div style="font-size:3rem;margin-bottom:12px;">💝</div>
                            <h6 style="font-weight:700;color:#111827;">No Donations Found</h6>
                            <p style="font-size:0.875rem;color:#9ca3af;margin-bottom:20px;">Make your first Zakat payment or adjust your filter.</p>
                            <a href="{{ url('/pay') }}" class="btn-pub-primary" style="display:inline-flex;">
                                <i class="bi bi-credit-card"></i> Pay Zakat Online
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right --}}
            <div class="col-lg-4">
                {{-- Profile Card --}}
                <div class="dash-card">
                    <h5><i class="bi bi-person-circle me-2" style="color:#10b981;"></i>My Profile</h5>
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <div style="font-size:0.75rem;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Name</div>
                            <div style="font-weight:600;color:#111827;">{{ $user->name }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Email</div>
                            <div style="font-weight:600;color:#111827;">{{ $user->email }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Mobile</div>
                            <div style="font-weight:600;color:#111827;">{{ $user->mobile ?? 'Not set' }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">KYC Status</div>
                            @if($donor)
                            <span class="status-badge {{ $donor->kyc_status === 'verified' ? 'status-active' : 'status-pending' }}">
                                <i class="bi bi-{{ $donor->kyc_status === 'verified' ? 'patch-check-fill' : 'clock' }}"></i>
                                {{ ucfirst($donor->kyc_status ?? 'pending') }}
                            </span>
                            @else
                            <span class="status-badge status-pending"><i class="bi bi-clock"></i> Pending</span>
                            @endif
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Donor Type</div>
                            <div style="font-weight:600;color:#111827;">{{ ucfirst($donor->donor_type ?? 'individual') }}</div>
                        </div>
                        @if($address)
                        <div>
                            <div style="font-size:0.75rem;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Location</div>
                            <div style="font-weight:600;color:#111827;">{{ collect([$address->upazila, $address->district, $address->division])->filter()->implode(', ') ?: 'Not set' }}</div>
                        </div>
                        @endif
                    </div>
                    <button type="button" class="btn-pub-outline w-100 mt-4" style="justify-content:center;" data-bs-toggle="modal" data-bs-target="#editDonorModal">
                        <i class="bi bi-pencil"></i> Edit Profile
                    </button>
                </div>

                {{-- Shariah Reminder (Hawl) --}}
                <div style="background:linear-gradient(135deg,#0d6e3f,#10b981);border-radius:16px;padding:24px;color:white;margin-bottom:20px;position:relative;overflow:hidden;">
                    <div style="position:absolute;right:-20px;top:-20px;font-size:6rem;opacity:0.1;line-height:1;">🌙</div>
                    <div style="font-size:1.3rem;margin-bottom:8px;">🌙</div>
                    <h6 style="font-weight:700;margin-bottom:8px;">Hawl (Zakat Year) Tracker</h6>
                    @if(!empty($reminder['hawl_date']))
                        @php $nextDueDate = \Carbon\Carbon::parse($reminder['hawl_date']); @endphp
                        <p style="font-size:0.82rem;opacity:0.9;margin-bottom:12px;">Custom Hawl date configured ({{ !empty($reminder['enabled']) ? 'Reminder On' : 'Reminder Off' }}).</p>
                        <div style="background:rgba(255,255,255,0.2);border-radius:8px;padding:12px;margin-bottom:16px;">
                            <div style="font-size:0.75rem;text-transform:uppercase;opacity:0.8;">Next Zakat Due By</div>
                            <div style="font-weight:800;font-size:1.1rem;">{{ $nextDueDate->format('d M Y') }}</div>
                        </div>
                    @elseif($latestPaid)
                        @php $nextDueDate = $latestPaid->created_at->copy()->addDays(354); @endphp
                        <p style="font-size:0.82rem;opacity:0.9;margin-bottom:12px;">Your last Zakat was paid on <strong>{{ $latestPaid->created_at->format('d M Y') }}</strong>.</p>
                        <div style="background:rgba(255,255,255,0.2);border-radius:8px;padding:12px;margin-bottom:16px;">
                            <div style="font-size:0.75rem;text-transform:uppercase;opacity:0.8;">Next Zakat Due By</div>
                            <div style="font-weight:800;font-size:1.1rem;">{{ $nextDueDate->format('d M Y') }}</div>
                        </div>
                    @else
                        <p style="font-size:0.82rem;opacity:0.8;margin-bottom:16px;">Zakat is due once per Islamic year (Hawl). Make your first payment or set a Hawl date to start tracking.</p>
                    @endif
                    <button type="button" style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);color:white;padding:8px 16px;border-radius:8px;font-size:0.82rem;font-weight:600;display:inline-flex;align-items:center;gap:6px;cursor:pointer;" data-bs-toggle="modal" data-bs-target="#reminderModal">
                        <i class="bi bi-bell"></i> Manage Reminder
                    </button>
                </div>

                {{-- Navigation --}}
                <div class="dash-card">
                    <h5><i class="bi bi-grid me-2" style="color:#8b5cf6;"></i>Navigation</h5>
                    @foreach([
                        ['bi-house-fill', 'Public Homepage', url('/'), '#10b981'],
                        ['bi-calculator-fill', 'Zakat Calculator', route('public.calculator'), '#3b82f6'],
                        ['bi-book-fill', 'Shariah Guidelines', url('/about'), '#f59e0b'],
                        ['bi-telephone-fill', 'Contact Support', url('/contact'), '#8b5cf6'],
                    ] as $nav)
                    <a href="{{ $nav[2] }}" style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;text-decoration:none;color:#374151;font-size:0.875rem;font-weight:500;transition:all 0.2s;margin-bottom:4px;" onmouseover="this.style.background='#f8faf9'" onmouseout="this.style.background='transparent'">
                        <i class="bi {{ $nav[0] }}" style="color:{{ $nav[3] }};font-size:1rem;width:20px;text-align:center;"></i>
                        {{ $nav[1] }}
                        <i class="bi bi-chevron-right ms-auto" style="font-size:0.7rem;color:#d1d5db;"></i>
                    </a>
                    @endforeach
                    <hr style="border-color:#f3f4f6;margin:8px 0;">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="display:flex;align-items:center;gap:10px;padding:10px 12px;width:100%;border:none;background:none;color:#dc2626;font-size:0.875rem;font-weight:600;cursor:pointer;border-radius:8px;transition:all 0.2s;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='transparent'">
                            <i class="bi bi-box-arrow-right" style="width:20px;text-align:center;"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Edit Donor Profile Modal --}}
<div class="modal fade" id="editDonorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form method="POST" action="{{ route('donor.profile.update') }}" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-gear me-2 text-success"></i>Edit Donor Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Full Name (English) *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Full Name (Bangla)</label>
                        <input type="text" name="name_bn" class="form-control" value="{{ old('name_bn', $user->name_bn) }}" placeholder="যেমন: মোহাম্মদ রহমান">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mobile Number *</label>
                        <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $user->mobile) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Donor Type *</label>
                        <select name="donor_type" class="form-select" required>
                            <option value="individual" {{ old('donor_type', $donor->donor_type ?? 'individual') === 'individual' ? 'selected' : '' }}>Individual</option>
                            <option value="corporate" {{ old('donor_type', $donor->donor_type ?? '') === 'corporate' ? 'selected' : '' }}>Corporate / Company</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Legal / Company Name (For Tax Certificate)</label>
                        <input type="text" name="legal_name" class="form-control" value="{{ old('legal_name', $donor->legal_name ?? '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">TIN / Tax ID</label>
                        <input type="text" name="tax_id" class="form-control" value="{{ old('tax_id', $donor->tax_id ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Division</label>
                        <input type="text" name="division" class="form-control" value="{{ old('division', $address->division ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">District</label>
                        <input type="text" name="district" class="form-control" value="{{ old('district', $address->district ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Upazila / Area</label>
                        <input type="text" name="upazila" class="form-control" value="{{ old('upazila', $address->upazila ?? '') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Address Line</label>
                        <input type="text" name="address_line" class="form-control" value="{{ old('address_line', $address->address_line ?? '') }}">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="anonymous_default" value="1" id="editAnonCheck" {{ old('anonymous_default', $donor->anonymous_default ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="editAnonCheck">Keep my donations anonymous by default</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
            </div>
        </form>
    </div>
</div>

@if($donor)
{{-- Hawl Reminder Modal --}}
<div class="modal fade" id="reminderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('donor.reminder.update') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-bell-fill me-2 text-success"></i>Hawl (Zakat Year) Reminder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="enabled" value="1" id="remEnabled" {{ !empty($reminder['enabled']) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="remEnabled">Enable annual Zakat Hawl reminder</label>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Remind me before (days) *</label>
                    <select name="days_before" class="form-select" required>
                        @foreach([7, 15, 30, 45] as $d)
                        <option value="{{ $d }}" {{ ($reminder['days_before'] ?? 15) == $d ? 'selected' : '' }}>{{ $d }} days before due date</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold">Custom Next Zakat Due Date (Optional)</label>
                    <input type="date" name="hawl_date" class="form-control" value="{{ $reminder['hawl_date'] ?? '' }}">
                    <div class="form-text">Leave blank to auto-calculate 354 days from your last paid Zakat.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Save Reminder</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const donorTranslations = {
        privacyNotice: {
            en: 'Privacy Shield Active: Your exact donation amounts are confidential. Public leaderboards use range bands only.',
            bn: 'গোপনীয়তা সচল: আপনার যাকাত প্রদানের সুনির্দিষ্ট পরিমাণ সুরক্ষিত ও অপ্রকাশিত। জনসমক্ষে তা কেবল রেঞ্জ ব্যান্ডে প্রদর্শিত হয়।'
        }
    };
    function applyPageTranslations(lang) {
        document.querySelectorAll('.privacyNoticeTxt').forEach(el => {
            el.textContent = donorTranslations.privacyNotice[lang];
        });
    }
</script>
@endpush
