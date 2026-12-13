@extends('layouts.public')

@section('title', 'Volunteer Dashboard | স্বেচ্ছাসেবী ড্যাশবোর্ড')

@push('styles')
<style>
    .dash-hero { background: linear-gradient(135deg, #d97706 0%, #b45309 100%); padding: 40px 0; color: white; }
    .dash-stat { background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2); border-radius: 14px; padding: 18px; text-align: center; }
    .dash-stat .stat-num { font-size: 1.6rem; font-weight: 800; display: block; }
    .dash-stat .stat-lbl { font-size: 0.75rem; opacity: 0.75; }
    .dash-card { background: white; border: 1px solid #e5e7eb; border-radius: 16px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
    .dash-card h5 { font-weight: 700; color: #111827; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid #f3f4f6; }
    .quick-action { display: flex; align-items: center; gap: 14px; padding: 14px; border: 1.5px solid #e5e7eb; border-radius: 12px; text-decoration: none; color: inherit; transition: all 0.2s ease; }
    .quick-action:hover { border-color: #f59e0b; background: #fffbeb; color: inherit; }
</style>
@endpush

@section('content')
@php
    $isApproved = $volunteer && in_array($volunteer->status, ['active', 'verified']);
@endphp

<div class="dash-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div style="width:56px;height:56px;background:rgba(255,255,255,0.15);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">🤝</div>
                    <div>
                        <h2 style="font-size:1.3rem;font-weight:700;margin:0;">Welcome, {{ $user->name }}!</h2>
                        <div style="font-size:0.82rem;opacity:0.8;">
                            <i class="bi bi-people-fill me-1"></i> Field Volunteer
                            @if($volunteer?->organization)
                                • {{ $volunteer->organization->name_en }}
                            @endif
                        </div>
                    </div>
                </div>
                @if($volunteer && $volunteer->status === 'pending')
                <div style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);border-radius:10px;padding:12px 16px;font-size:0.82rem;margin-top:12px;">
                    <i class="bi bi-hourglass-split me-2"></i>
                    Your application is under review. We will contact you within 3 business days.
                </div>
                @endif
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-4"><div class="dash-stat"><span class="stat-num">{{ $verificationsCount ?? ($volunteer->total_verifications ?? 0) }}</span><span class="stat-lbl">Verifications</span></div></div>
                    <div class="col-4"><div class="dash-stat"><span class="stat-num">৳{{ number_format($volunteer->total_collected_via_referral ?? 0) }}</span><span class="stat-lbl">Zakat Raised</span></div></div>
                    <div class="col-4"><div class="dash-stat"><span class="stat-num">{{ ucfirst($volunteer->status ?? 'pending') }}</span><span class="stat-lbl">Status</span></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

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
            <div class="col-lg-8">
                <div class="dash-card">
                    <h5><i class="bi bi-lightning-charge-fill me-2" style="color:#f59e0b;"></i>My Tasks</h5>
                    @if($isApproved)
                    <a href="{{ route('volunteer.verifications.index') }}" class="quick-action">
                        <div style="width:42px;height:42px;border-radius:12px;background:#fffbeb;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">📋</div>
                        <div>
                            <div style="font-weight:700;color:#111827;">Zakat Application Verifications</div>
                            <div style="font-size:0.8rem;color:#9ca3af;">Review &amp; verify applications from your assigned area</div>
                        </div>
                        <i class="bi bi-chevron-right ms-auto" style="color:#9ca3af;"></i>
                    </a>
                    @else
                    <div style="text-align:center;padding:30px 20px;">
                        <div style="font-size:2.5rem;margin-bottom:10px;">📋</div>
                        <h6 style="font-weight:700;color:#111827;">No Active Assignments</h6>
                        <p style="font-size:0.875rem;color:#9ca3af;margin-bottom:0;">
                            Once your application is approved by your partner organization or admin, verification tasks will appear here.
                        </p>
                    </div>
                    @endif
                </div>

                @if($volunteer)
                <div class="dash-card">
                    <h5><i class="bi bi-map-fill me-2" style="color:#3b82f6;"></i>My Coverage &amp; Referral Link</h5>
                    {{-- Referral Widget --}}
                    <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:12px;padding:20px;margin-bottom:20px;">
                        <h6 style="font-weight:700;color:#92400e;margin-bottom:8px;"><i class="bi bi-link-45deg fs-5"></i> My Zakat Collection Link</h6>
                        <p style="font-size:0.875rem;color:#b45309;margin-bottom:12px;">Share this link to collect Zakat online. Donations count toward both your rank and your partner organization.</p>

                        <div class="d-flex align-items-center gap-2 mb-3">
                            <input type="text" class="form-control form-control-sm" value="{{ $volunteer->referral_url }}" id="refLinkInput" readonly style="background:white;color:#111827;font-weight:600;font-family:monospace;">
                            <button type="button" class="btn btn-sm" id="copyRefBtn" style="background:#f59e0b;color:white;font-weight:600;border:none;flex-shrink:0;" onclick="copyRefLink()">Copy Link</button>
                        </div>

                        <div class="row g-2 text-center" style="border-top:1px dashed #fcd34d;padding-top:16px;margin-top:16px;">
                            <div class="col-4">
                                <div style="font-size:1.1rem;font-weight:800;color:#92400e;">৳{{ number_format($volunteer->total_collected_via_referral ?? 0) }}</div>
                                <div style="font-size:0.75rem;text-transform:uppercase;color:#d97706;">Raised</div>
                            </div>
                            <div class="col-4">
                                <div style="font-size:1.1rem;font-weight:800;color:#92400e;">{{ $volunteer->total_donors_via_referral ?? 0 }}</div>
                                <div style="font-size:0.75rem;text-transform:uppercase;color:#d97706;">Donors</div>
                            </div>
                            <div class="col-4">
                                <div style="font-size:1.1rem;font-weight:800;color:#92400e;">#{{ $leaderboardRank ?? '-' }}</div>
                                <div style="font-size:0.75rem;text-transform:uppercase;color:#d97706;">Rank</div>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('leaderboard') }}" style="font-size:0.875rem;color:#b45309;font-weight:600;text-decoration:none;"><i class="bi bi-trophy"></i> View Leaderboard</a>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div style="background:#fffbeb;border-radius:10px;padding:14px;text-align:center;">
                                <div style="font-size:0.75rem;color:#9ca3af;">Level</div>
                                <div style="font-weight:700;color:#d97706;">{{ ucfirst($volunteer->coverage_level ?? 'union') }}</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div style="background:#eff6ff;border-radius:10px;padding:14px;text-align:center;">
                                <div style="font-size:0.75rem;color:#9ca3af;">Code</div>
                                <div style="font-weight:700;color:#3b82f6;font-size:0.9rem;">{{ $volunteer->volunteer_code }}</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div style="background:#f0fdf4;border-radius:10px;padding:14px;text-align:center;">
                                <div style="font-size:0.75rem;color:#9ca3af;">Area</div>
                                <div style="font-weight:700;color:#059669;font-size:0.9rem;">{{ collect([$volunteer->upazila, $volunteer->district])->filter()->implode(', ') ?: 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Searchable & Paginated Referral Collections Table --}}
                <div class="dash-card" id="volCollectionsSection">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2" style="border-bottom:2px solid #f3f4f6;">
                        <h5 class="mb-0 pb-0 border-0"><i class="bi bi-cash-coin me-2" style="color:#10b981;"></i>Donations via My Link</h5>
                        <span class="badge bg-light text-dark border">{{ $collections->total() }} Paid</span>
                    </div>

                    <form method="GET" action="{{ route('volunteer.dashboard') }}#volCollectionsSection" class="row g-2 mb-3">
                        <div class="col-sm-8">
                            <input type="text" name="col_search" class="form-control form-control-sm" placeholder="Search receipt no or gateway..." value="{{ request('col_search') }}">
                        </div>
                        <div class="col-sm-4 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-warning text-white flex-grow-1"><i class="bi bi-search"></i> Search</button>
                            @if(request('col_search'))
                            <a href="{{ route('volunteer.dashboard') }}#volCollectionsSection" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>

                    @if($collections->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size:0.86rem;">
                                <thead style="background:#f3f4f6;color:#6b7280;font-weight:600;">
                                    <tr>
                                        <th>Date</th>
                                        <th>Receipt No</th>
                                        <th>Gateway</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($collections as $col)
                                    <tr>
                                        <td class="text-muted">{{ $col->created_at->format('d M Y') }}</td>
                                        <td class="fw-bold">{{ $col->receipt_no }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ strtoupper($col->payment_gateway ?? 'N/A') }}</span></td>
                                        <td class="text-end fw-bold text-success">৳{{ number_format($col->amount) }}</td>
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
                        <div style="text-align:center;padding:20px;color:#9ca3af;">
                            <i class="bi bi-inbox fs-2 mb-2 d-block"></i>
                            <p class="mb-0">No donations collected via your link yet.</p>
                        </div>
                    @endif
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="dash-card">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom:2px solid #f3f4f6;">
                        <h5 class="mb-0 pb-0 border-0"><i class="bi bi-person-circle me-2" style="color:#f59e0b;"></i>My Profile</h5>
                        @if($volunteer)
                        <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editVolModal">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </button>
                        @endif
                    </div>
                    <div class="d-flex flex-column gap-3" style="font-size:0.875rem;">
                        <div><div style="font-size:0.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;">Name</div><div style="font-weight:600;">{{ $user->name }}</div></div>
                        <div><div style="font-size:0.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;">Email</div><div style="font-weight:600;">{{ $user->email }}</div></div>
                        <div><div style="font-size:0.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;">Mobile</div><div style="font-weight:600;">{{ $user->mobile ?? 'Not set' }}</div></div>
                        @if($volunteer)
                        <div><div style="font-size:0.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;">NID No.</div><div style="font-weight:600;">{{ $volunteer->nid_no }}</div></div>
                        <div><div style="font-size:0.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;">Occupation</div><div style="font-weight:600;">{{ $volunteer->occupation ?: 'Not provided' }}</div></div>
                        <div><div style="font-size:0.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;">Partner Org</div><div style="font-weight:600;">{{ $volunteer->organization?->name_en ?? '—' }}</div></div>
                        @endif
                    </div>
                </div>

                <div class="dash-card">
                    <h5><i class="bi bi-book-fill me-2" style="color:#8b5cf6;"></i>Field Guidelines</h5>
                    <button type="button" class="btn btn-sm btn-light w-100 text-start d-flex align-items-center gap-2 mb-2" data-bs-toggle="modal" data-bs-target="#guideModal">
                        <i class="bi bi-check2-square text-success"></i><span>Field Verification Checklist</span><i class="bi bi-chevron-right ms-auto text-muted"></i>
                    </button>
                    <a href="{{ route('public.how') }}" class="btn btn-sm btn-light w-100 text-start d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-diagram-3 text-primary"></i><span>Platform Process Guide</span><i class="bi bi-chevron-right ms-auto text-muted"></i>
                    </a>
                    <a href="{{ route('public.transparency') }}" class="btn btn-sm btn-light w-100 text-start d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-warning"></i><span>Blockchain Transparency Ledger</span><i class="bi bi-chevron-right ms-auto text-muted"></i>
                    </a>
                </div>

                <div class="dash-card">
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

@if($volunteer)
{{-- Edit Volunteer Profile Modal --}}
<div class="modal fade" id="editVolModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('volunteer.profile.update') }}" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-gear me-2 text-warning"></i>Update Volunteer Profile</h5>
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
                        <input type="text" name="name_bn" class="form-control" value="{{ old('name_bn', $volunteer->name_bn) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mobile Number *</label>
                        <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $user->mobile) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Occupation</label>
                        <input type="text" name="occupation" class="form-control" value="{{ old('occupation', $volunteer->occupation) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Coverage Level</label>
                        <select name="coverage_level" class="form-select">
                            @foreach(['union' => 'Union / Ward', 'upazila' => 'Upazila / City Corp.', 'district' => 'District'] as $val => $lbl)
                            <option value="{{ $val }}" {{ old('coverage_level', $volunteer->coverage_level) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Address</label>
                        <input type="text" name="address_bn" class="form-control" value="{{ old('address_bn', $volunteer->address_bn) }}">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning text-white"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Field Verification Checklist Modal --}}
<div class="modal fade" id="guideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-check2-square me-2 text-success"></i>Field Verification Checklist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="font-size:0.9rem;">
                <ul class="mb-0 ps-3" style="line-height:1.8;">
                    <li>Verify applicant NID / Identity and Muslim eligibility in person.</li>
                    <li>Assess actual household income, dependents, illness, and debt claims.</li>
                    <li>Confirm living arrangement and food security status objectively.</li>
                    <li>Capture GPS coordinates and upload clear verification notes.</li>
                    <li>Keep all beneficiary personal data strictly confidential.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyRefLink() {
    var copyText = document.getElementById("refLinkInput");
    var btn = document.getElementById("copyRefBtn");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value).then(() => {
        if (btn) {
            const orig = btn.textContent;
            btn.textContent = 'Copied!';
            setTimeout(() => { btn.textContent = orig; }, 1500);
        }
    });
}
function applyPageTranslations(lang) {}
</script>
@endpush
