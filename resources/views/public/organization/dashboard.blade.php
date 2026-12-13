@extends('layouts.public')

@section('title', 'Organization Dashboard | সংগঠন ড্যাশবোর্ড')

@push('styles')
<style>
    .dash-hero { background: linear-gradient(135deg, #7c3aed 0%, #4c1d95 100%); padding: 40px 0; color: white; }
    .dash-stat { background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2); border-radius: 14px; padding: 18px; text-align: center; }
    .dash-stat .stat-num { font-size: 1.5rem; font-weight: 800; display: block; }
    .dash-stat .stat-lbl { font-size: 0.75rem; opacity: 0.75; }
    .dash-card { background: white; border: 1px solid #e5e7eb; border-radius: 16px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
    .dash-card h5 { font-weight: 700; color: #111827; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid #f3f4f6; }
</style>
@endpush

@section('content')
@php
    $isApproved = $org && in_array($org->status, ['active', 'verified']);
@endphp

<div class="dash-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div style="width:56px;height:56px;background:rgba(255,255,255,0.15);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">🏢</div>
                    <div>
                        <h2 style="font-size:1.25rem;font-weight:700;margin:0;">{{ $org ? $org->name_en : 'Organization Dashboard' }}</h2>
                        <div style="font-size:0.82rem;opacity:0.8;"><i class="bi bi-building me-1"></i> {{ $org ? ucfirst($org->type ?? 'NGO') : 'Partner Organization' }} {{ $org?->district ? '• ' . $org->district : '' }}</div>
                    </div>
                </div>
                @if($org && $org->status === 'pending')
                <div style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);border-radius:10px;padding:12px 16px;font-size:0.82rem;margin-top:12px;">
                    <i class="bi bi-hourglass-split me-2"></i>
                    Your organization is under review. Approval typically takes 5–7 business days.
                </div>
                @endif
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-4"><div class="dash-stat"><span class="stat-num">{{ $activeVolunteersCount }}</span><span class="stat-lbl">Active Volunteers</span></div></div>
                    <div class="col-4"><div class="dash-stat"><span class="stat-num">{{ $casesHandledCount }}</span><span class="stat-lbl">Cases Handled</span></div></div>
                    <div class="col-4"><div class="dash-stat"><span class="stat-num">{{ $org ? ucfirst($org->status) : 'Pending' }}</span><span class="stat-lbl">Approval Status</span></div></div>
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
                @if($org)
                <a href="{{ route('organization.verifications.index') }}" class="dash-card" style="display:flex;align-items:center;gap:14px;text-decoration:none;color:inherit;border-left:4px solid #7c3aed;">
                    <div style="width:46px;height:46px;border-radius:12px;background:#f5f3ff;display:flex;align-items:center;justify-content:center;font-size:1.4rem;">✔️</div>
                    <div>
                        <div style="font-weight:700;color:#111827;">
                            Final Verification Queue
                            @if($pendingVerificationsCount > 0)
                                <span class="badge bg-danger ms-1">{{ $pendingVerificationsCount }} Pending</span>
                            @endif
                        </div>
                        <div style="font-size:0.82rem;color:#9ca3af;">Review &amp; finalize Zakat applications verified by your volunteers</div>
                    </div>
                    <i class="bi bi-chevron-right ms-auto" style="color:#9ca3af;"></i>
                </a>
                @endif

                {{-- Organization Details + Edit Button --}}
                <div class="dash-card">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom:2px solid #f3f4f6;">
                        <h5 class="mb-0 pb-0 border-0"><i class="bi bi-info-circle-fill me-2" style="color:#8b5cf6;"></i>Organization Details</h5>
                        @if($org)
                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editOrgModal">
                            <i class="bi bi-pencil-square me-1"></i>Edit Profile
                        </button>
                        @endif
                    </div>
                    @if($org)
                    <div class="row g-3">
                        @foreach([
                            ['Organization Code', $org->org_code],
                            ['Type', ucfirst($org->type ?? 'NGO')],
                            ['Name (Bangla)', $org->name_bn ?: '—'],
                            ['Contact Person', $org->contact_person_name],
                            ['Contact Email', $org->contact_email],
                            ['Mobile', $org->contact_mobile],
                            ['Division', $org->division],
                            ['District', $org->district],
                            ['Upazila / Area', $org->upazila ?: '—'],
                            ['Website', $org->website ?: '—'],
                        ] as $field)
                        <div class="col-sm-6">
                            <div style="background:#f8faf9;border-radius:10px;padding:12px 14px;">
                                <div style="font-size:0.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;margin-bottom:2px;">{{ $field[0] }}</div>
                                <div style="font-weight:700;color:#111827;font-size:0.9rem;">{{ $field[1] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p style="color:#9ca3af;text-align:center;padding:20px 0;">Organization profile not found.</p>
                    @endif
                </div>

                @if($org)
                {{-- Referral Widget --}}
                <div style="background:#f3e8ff;border:1px solid #e9d5ff;border-radius:16px;padding:22px;margin-bottom:20px;">
                    <h6 style="font-weight:700;color:#6b21a8;margin-bottom:8px;"><i class="bi bi-link-45deg fs-5"></i> Organization Collection Link</h6>
                    <p style="font-size:0.875rem;color:#7e22ce;margin-bottom:12px;">Share this link to collect Zakat directly on behalf of your organization (includes your volunteers' referrals).</p>

                    <div class="d-flex align-items-center gap-2 mb-3">
                        <input type="text" class="form-control form-control-sm" value="{{ $org->referral_url }}" id="refLinkInput" readonly style="background:white;color:#111827;font-weight:600;font-family:monospace;">
                        <button type="button" class="btn btn-sm" id="copyRefBtn" style="background:#8b5cf6;color:white;font-weight:600;border:none;flex-shrink:0;" onclick="copyRefLink()">Copy Link</button>
                    </div>

                    <div class="row g-2 text-center" style="border-top:1px dashed #d8b4fe;padding-top:16px;margin-top:16px;">
                        <div class="col-4">
                            <div style="font-size:1.1rem;font-weight:800;color:#6b21a8;">৳{{ number_format($org->total_collected_via_referral ?? 0) }}</div>
                            <div style="font-size:0.75rem;text-transform:uppercase;color:#9333ea;">Raised</div>
                        </div>
                        <div class="col-4">
                            <div style="font-size:1.1rem;font-weight:800;color:#6b21a8;">{{ $org->total_donors_via_referral ?? 0 }}</div>
                            <div style="font-size:0.75rem;text-transform:uppercase;color:#9333ea;">Donors</div>
                        </div>
                        <div class="col-4">
                            <div style="font-size:1.1rem;font-weight:800;color:#6b21a8;">#{{ $leaderboardRank ?? '-' }}</div>
                            <div style="font-size:0.75rem;text-transform:uppercase;color:#9333ea;">Rank</div>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('leaderboard') }}" style="font-size:0.875rem;color:#6b21a8;font-weight:600;text-decoration:none;"><i class="bi bi-trophy"></i> View Leaderboard</a>
                    </div>
                </div>

                {{-- Searchable & Paginated Volunteers Table --}}
                <div class="dash-card" id="volunteersSection">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2" style="border-bottom:2px solid #f3f4f6;">
                        <h5 class="mb-0 pb-0 border-0"><i class="bi bi-people-fill me-2" style="color:#f59e0b;"></i>Our Volunteers</h5>
                        <span class="badge bg-light text-dark border">{{ $volunteers->total() }} Total</span>
                    </div>

                    <form method="GET" action="{{ route('organization.dashboard') }}#volunteersSection" class="row g-2 mb-3">
                        <input type="hidden" name="col_search" value="{{ request('col_search') }}">
                        <div class="col-sm-6">
                            <input type="text" name="vol_search" class="form-control form-control-sm" placeholder="Search name, code, mobile, district..." value="{{ request('vol_search') }}">
                        </div>
                        <div class="col-sm-3">
                            <select name="vol_status" class="form-select form-select-sm">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('vol_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="active" {{ request('vol_status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="verified" {{ request('vol_status') === 'verified' ? 'selected' : '' }}>Verified</option>
                                <option value="suspended" {{ request('vol_status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                        </div>
                        <div class="col-sm-3 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="bi bi-search"></i> Search</button>
                            @if(request('vol_search') || request('vol_status'))
                            <a href="{{ route('organization.dashboard', ['col_search' => request('col_search')]) }}#volunteersSection" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>

                    @if($volunteers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size:0.86rem;">
                                <thead style="background:#f3f4f6;color:#6b7280;font-weight:600;">
                                    <tr>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Area</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($volunteers as $vol)
                                    <tr>
                                        <td>
                                            <div style="font-weight:600;color:#111827;">{{ $vol->name_en }}</div>
                                            <div class="text-muted" style="font-size:0.75rem;">{{ $vol->mobile }}</div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border">{{ $vol->volunteer_code }}</span></td>
                                        <td class="text-muted">{{ $vol->district ?: ucfirst($vol->coverage_level) }}</td>
                                        <td>
                                            @if(in_array($vol->status, ['active', 'verified']))
                                                <span class="badge bg-success">{{ ucfirst($vol->status) }}</span>
                                            @elseif($vol->status === 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @else
                                                <span class="badge bg-danger">{{ ucfirst($vol->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if($vol->status === 'pending' || $vol->status === 'suspended')
                                            <form method="POST" action="{{ route('organization.volunteers.status', $vol) }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="active">
                                                <button type="submit" class="btn btn-sm btn-outline-success py-0 px-2" style="font-size:0.75rem;">Approve</button>
                                            </form>
                                            @else
                                            <form method="POST" action="{{ route('organization.volunteers.status', $vol) }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="suspended">
                                                <button type="submit" class="btn btn-sm btn-outline-warning py-0 px-2" style="font-size:0.75rem;">Suspend</button>
                                            </form>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($volunteers->hasPages())
                        <div class="mt-3">
                            {{ $volunteers->links('pagination::bootstrap-5') }}
                        </div>
                        @endif
                    @else
                        <div style="text-align:center;padding:20px;color:#9ca3af;">
                            <i class="bi bi-person-x fs-1 mb-2 d-block"></i>
                            <p class="mb-0">No volunteers found matching your criteria.</p>
                        </div>
                    @endif
                </div>

                {{-- Searchable & Paginated Collections Table --}}
                <div class="dash-card" id="collectionsSection">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2" style="border-bottom:2px solid #f3f4f6;">
                        <h5 class="mb-0 pb-0 border-0"><i class="bi bi-cash-coin me-2" style="color:#10b981;"></i>Zakat Collections (Org &amp; Volunteers)</h5>
                        <span class="badge bg-light text-dark border">{{ $collections->total() }} Paid</span>
                    </div>

                    <form method="GET" action="{{ route('organization.dashboard') }}#collectionsSection" class="row g-2 mb-3">
                        <input type="hidden" name="vol_search" value="{{ request('vol_search') }}">
                        <input type="hidden" name="vol_status" value="{{ request('vol_status') }}">
                        <div class="col-sm-8">
                            <input type="text" name="col_search" class="form-control form-control-sm" placeholder="Search receipt no, referral code, gateway..." value="{{ request('col_search') }}">
                        </div>
                        <div class="col-sm-4 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-success flex-grow-1"><i class="bi bi-search"></i> Search</button>
                            @if(request('col_search'))
                            <a href="{{ route('organization.dashboard', ['vol_search' => request('vol_search'), 'vol_status' => request('vol_status')]) }}#collectionsSection" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>

                    @if($collections->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size:0.86rem;">
                                <thead style="background:#f3f4f6;color:#6b7280;font-weight:600;">
                                    <tr>
                                        <th>Receipt</th>
                                        <th>Donor</th>
                                        <th>Referral</th>
                                        <th>Gateway</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($collections as $col)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $col->receipt_no }}</div>
                                            <div class="text-muted" style="font-size:0.75rem;">{{ $col->created_at->format('d M Y, h:i A') }}</div>
                                        </td>
                                        <td>{{ $col->is_anonymous ? 'Anonymous' : ($col->donor?->display_name ?? 'Donor') }}</td>
                                        <td><span class="badge bg-purple-subtle text-dark border">{{ $col->referral_code }}</span></td>
                                        <td>{{ strtoupper($col->payment_gateway ?? 'N/A') }}</td>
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
                            <p class="mb-0">No collections recorded yet.</p>
                        </div>
                    @endif
                </div>
                @endif

                <div class="dash-card">
                    <h5><i class="bi bi-diagram-3-fill me-2" style="color:#3b82f6;"></i>Partnership Features</h5>
                    <div class="row g-3">
                        @foreach([
                            ['Verification Queue', 'Review & finalize volunteer field reports', '#10b981', 'bi-patch-check-fill', route('organization.verifications.index')],
                            ['Collection Analytics', 'Track Zakat raised by org & volunteers', '#3b82f6', 'bi-cash-stack', '#collectionsSection'],
                            ['Volunteer Network', 'Approve and manage your volunteers', '#f59e0b', 'bi-diagram-3', '#volunteersSection'],
                            ['Public Leaderboard', 'Compare your rank across Bangladesh', '#8b5cf6', 'bi-trophy-fill', route('leaderboard')],
                        ] as $feat)
                        <div class="col-sm-6">
                            <a href="{{ $isApproved ? $feat[4] : '#' }}" style="display:block;text-decoration:none;border:1.5px solid #e5e7eb;border-radius:12px;padding:16px;opacity:{{ $isApproved ? '1' : '0.55' }};transition:border-color 0.2s;">
                                <div style="width:36px;height:36px;background:{{ $feat[2] }}15;border-radius:10px;display:flex;align-items:center;justify-content:center;color:{{ $feat[2] }};margin-bottom:10px;">
                                    <i class="bi {{ $feat[3] }}"></i>
                                </div>
                                <div style="font-weight:700;font-size:0.875rem;color:#111827;margin-bottom:4px;">{{ $feat[0] }}</div>
                                <div style="font-size:0.78rem;color:#6b7280;">{{ $feat[1] }}</div>
                                @if(!$isApproved)
                                <div style="font-size:0.72rem;color:#ef4444;margin-top:6px;"><i class="bi bi-lock me-1"></i>Unlocks after approval</div>
                                @endif
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="dash-card">
                    <h5><i class="bi bi-person-circle me-2" style="color:#8b5cf6;"></i>Admin Account</h5>
                    <div class="d-flex flex-column gap-3" style="font-size:0.875rem;">
                        <div><div style="font-size:0.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;">Name</div><div style="font-weight:600;">{{ $user->name }}</div></div>
                        <div><div style="font-size:0.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;">Email</div><div style="font-weight:600;">{{ $user->email }}</div></div>
                        <div><div style="font-size:0.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;">Role</div><div style="font-weight:600;">Organization Admin</div></div>
                    </div>
                </div>

                <div class="dash-card">
                    <h5><i class="bi bi-envelope me-2" style="color:#3b82f6;"></i>Support</h5>
                    <p style="font-size:0.82rem;color:#6b7280;margin-bottom:12px;">For partnership inquiries or assistance:</p>
                    <div style="font-weight:700;color:#8b5cf6;">partner@czm.gov.bd</div>
                    <div style="font-size:0.82rem;color:#9ca3af;">or call: 16789 (Ext. 3)</div>
                </div>

                <div class="dash-card">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="display:flex;align-items:center;gap:10px;padding:10px 12px;width:100%;border:none;background:none;color:#dc2626;font-size:0.875rem;font-weight:600;cursor:pointer;border-radius:8px;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='transparent'">
                            <i class="bi bi-box-arrow-right" style="width:20px;text-align:center;"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if($org)
{{-- Edit Organization Modal --}}
<div class="modal fade" id="editOrgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form method="POST" action="{{ route('organization.profile.update') }}" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-building me-2 text-primary"></i>Update Organization Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Organization Name (English) *</label>
                        <input type="text" name="name_en" class="form-control" value="{{ old('name_en', $org->name_en) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Organization Name (Bangla)</label>
                        <input type="text" name="name_bn" class="form-control" value="{{ old('name_bn', $org->name_bn) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Organization Type *</label>
                        <select name="type" class="form-select" required>
                            @foreach(['ngo' => 'NGO / Charity', 'mosque' => 'Mosque Committee', 'madrasa' => 'Madrasa', 'foundation' => 'Foundation', 'club' => 'Social Club', 'other' => 'Other'] as $val => $lbl)
                            <option value="{{ $val }}" {{ old('type', $org->type) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Website</label>
                        <input type="text" name="website" class="form-control" value="{{ old('website', $org->website) }}" placeholder="https://...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Contact Person *</label>
                        <input type="text" name="contact_person_name" class="form-control" value="{{ old('contact_person_name', $org->contact_person_name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Contact Mobile *</label>
                        <input type="text" name="contact_mobile" class="form-control" value="{{ old('contact_mobile', $org->contact_mobile) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Contact Email *</label>
                        <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $org->contact_email) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Registration No.</label>
                        <input type="text" name="registration_no" class="form-control" value="{{ old('registration_no', $org->registration_no) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Trade License No.</label>
                        <input type="text" name="trade_license_no" class="form-control" value="{{ old('trade_license_no', $org->trade_license_no) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">NGO Reg No.</label>
                        <input type="text" name="ngo_registration_no" class="form-control" value="{{ old('ngo_registration_no', $org->ngo_registration_no) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Division</label>
                        <input type="text" name="division" class="form-control" value="{{ old('division', $org->division) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">District</label>
                        <input type="text" name="district" class="form-control" value="{{ old('district', $org->district) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Full Address</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $org->address) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description (Bangla / English)</label>
                        <textarea name="description_bn" class="form-control" rows="3">{{ old('description_bn', $org->description_bn) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endif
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
