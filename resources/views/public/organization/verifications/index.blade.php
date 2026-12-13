@extends('layouts.public')

@section('title', 'Final Verifications & Team Assignment | চূড়ান্ত যাচাই')

@push('styles')
<style>
    .vf-hero { background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%); padding: 32px 0; color:#fff; }
    .vf-card { background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:0; overflow:hidden; box-shadow:0 2px 12px rgba(0,0,0,0.04); margin-bottom:24px; }
    .vf-card > .hd { padding:14px 20px; font-weight:700; color:#111827; border-bottom:2px solid #f3f4f6; display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:10px; }
    .vf-row { display:flex; flex-wrap:wrap; align-items:center; gap:14px; padding:16px 20px; border-bottom:1px solid #f3f4f6; }
    .vf-row:last-child { border-bottom:0; }
    .vf-badge { font-size:0.72rem; font-weight:700; padding:3px 10px; border-radius:20px; }
    .vf-empty { text-align:center; padding:40px 20px; color:#9ca3af; }
</style>
@endpush

@section('content')
<div class="vf-hero">
    <div class="container">
        <div style="font-size:0.8rem;opacity:0.85;"><a href="{{ route('organization.dashboard') }}" style="color:#fff;text-decoration:none;"><i class="bi bi-arrow-left"></i> Dashboard</a></div>
        <h2 style="font-size:1.3rem;font-weight:700;margin:6px 0 0;"><i class="bi bi-patch-check me-2"></i>Volunteer Assignment &amp; Final Verification</h2>
        <div style="font-size:0.85rem;opacity:0.85;margin-top:4px;"><i class="bi bi-building me-1"></i>{{ $org->name_en }}</div>
    </div>
</div>

<div style="background:#f8faf9;padding:32px 0;min-height:60vh;">
    <div class="container">
        @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        {{-- 1. Assign Volunteers to Applications (with Auto-Suggested Nearby Volunteers) --}}
        <div class="vf-card">
            <div class="hd">
                <div><i class="bi bi-people-fill me-2" style="color:#3b82f6;"></i>Assign Volunteers to Applications ({{ $assignableCases->total() }})</div>
                <form method="GET" action="{{ route('organization.verifications.index') }}" class="d-flex gap-2">
                    <input type="text" name="case_search" class="form-control form-control-sm" placeholder="Search case no, name, area..." value="{{ request('case_search') }}" style="min-width:210px;">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
                    @if(request('case_search'))
                    <a href="{{ route('organization.verifications.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>
            @forelse($assignableCases as $c)
                @php
                    $b = $c->beneficiary;
                    $suggested = $suggestedByCase[$c->id] ?? collect();
                    $primaryAssign = $c->assignments->firstWhere('role', 'primary');
                    $secAssigns = $c->assignments->where('role', 'secondary');
                    $topMatch = $suggested->first();
                @endphp
                <div class="vf-row">
                    <div style="flex:1;min-width:240px;">
                        <div style="font-weight:700;color:#111827;">
                            {{ optional($b)->primary_person_name ?? 'Applicant' }}
                            <span style="font-weight:500;color:#9ca3af;font-size:0.8rem;">· {{ $c->case_no }}</span>
                            @if($b && $b->ai_score)
                                <span class="badge bg-info bg-opacity-10 text-info ms-1" style="font-size:0.7rem;">AI Score: {{ $b->ai_score }}</span>
                            @endif
                            @if($c->organization_id === $org->id)
                                <span class="badge bg-primary bg-opacity-10 text-primary ms-1" style="font-size:0.7rem;">Claimed by Your Org</span>
                            @elseif($org->district && $b?->district && strcasecmp($org->district, $b->district) !== 0)
                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning ms-1" style="font-size:0.7rem;">Outside-Area Fallback</span>
                            @endif
                        </div>
                        <div style="font-size:0.8rem;color:#6b7280;margin-top:3px;">
                            <i class="bi bi-geo-alt-fill text-danger"></i>
                            {{ collect([optional($b?->geoArea)->name_en, $b?->upazila, $b?->district])->filter()->implode(', ') ?: 'Area not specified' }}
                            · Stage: <b class="text-capitalize">{{ str_replace('_', ' ', $c->stage) }}</b>
                        </div>
                        <div class="mt-2 d-flex flex-wrap gap-1 align-items-center" style="font-size:0.75rem;">
                            @if($primaryAssign)
                                <span class="badge bg-success"><i class="bi bi-star-fill me-1"></i>Primary: {{ optional($primaryAssign->volunteer)->name_en }}</span>
                                @foreach($secAssigns as $sa)
                                    <span class="badge bg-secondary">Secondary: {{ optional($sa->volunteer)->name_en }}</span>
                                @endforeach
                            @elseif($topMatch && $topMatch->tier <= 3)
                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning">
                                    <i class="bi bi-lightbulb-fill text-warning me-1"></i>Suggested: {{ $topMatch->volunteer->name_en }} ({{ $topMatch->matchLabel }})
                                </span>
                            @else
                                <span class="badge bg-light text-muted border">Unassigned</span>
                            @endif
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#assignModal{{ $c->id }}">
                        <i class="bi bi-person-plus-fill me-1"></i>{{ $primaryAssign ? 'Update Team' : 'Assign Volunteers' }}
                    </button>
                </div>

                {{-- Assign Modal for Case --}}
                <div class="modal fade" id="assignModal{{ $c->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('organization.cases.assign', $c) }}" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Assign Volunteers — {{ $c->case_no }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="p-2 rounded mb-3" style="background:#f8fafc;font-size:0.82rem;">
                                    <strong>Applicant:</strong> {{ optional($b)->primary_person_name }}<br>
                                    <strong>Location:</strong> {{ collect([optional($b?->geoArea)->name_en, $b?->upazila, $b?->district])->filter()->implode(', ') ?: 'N/A' }}
                                </div>

                                @if($orgVolunteers->isEmpty())
                                    <div class="alert alert-warning mb-0">No active volunteers under your organization yet.</div>
                                @else
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Primary Volunteer (Main Responsibility) *</label>
                                        <select name="primary_volunteer_id" class="form-select" required>
                                            <option value="">-- Select Primary Volunteer --</option>
                                            @foreach($suggested as $item)
                                            <option value="{{ $item->volunteer->id }}" @selected($primaryAssign && (int) $primaryAssign->volunteer_id === (int) $item->volunteer->id)>
                                                {{ $item->volunteer->name_en }} — [{{ $item->matchLabel }}]
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label fw-semibold">Secondary Volunteers (Optional Supporting Reports)</label>
                                        <div class="border rounded p-2" style="max-height:190px;overflow-y:auto;">
                                            @php $secIds = $secAssigns->pluck('volunteer_id')->all(); @endphp
                                            @foreach($suggested as $item)
                                            <div class="form-check mb-1">
                                                <input class="form-check-input" type="checkbox"
                                                       name="secondary_volunteer_ids[]"
                                                       value="{{ $item->volunteer->id }}"
                                                       id="sec_{{ $c->id }}_{{ $item->volunteer->id }}"
                                                       @checked(in_array($item->volunteer->id, $secIds))>
                                                <label class="form-check-label small" for="sec_{{ $c->id }}_{{ $item->volunteer->id }}">
                                                    <strong>{{ $item->volunteer->name_en }}</strong>
                                                    <span class="badge {{ $item->tier === 1 ? 'bg-success' : ($item->tier <= 3 ? 'bg-info text-dark' : 'bg-light text-muted border') }} ms-1" style="font-size:0.68rem;">
                                                        {{ $item->matchLabel }}
                                                    </span>
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                        <div class="form-text">All assigned volunteers can submit independent reports; final decision remains with you.</div>
                                    </div>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                @if($orgVolunteers->isNotEmpty())
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Assignment</button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <div class="vf-empty"><p class="mb-0">No active applications in queue.</p></div>
            @endforelse
            @if($assignableCases->hasPages())
                <div class="p-3 border-top">
                    {{ $assignableCases->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

        {{-- 2. Awaiting Final Review --}}
        <div class="vf-card">
            <div class="hd"><div><i class="bi bi-hourglass-split me-2" style="color:#7c3aed;"></i>Submitted Reports Awaiting Final Review ({{ $pending->count() }})</div></div>
            @forelse($pending as $v)
            @php
                $assignRole = optional(optional($v->caseRecord)->assignments->firstWhere('volunteer_id', $v->volunteer_id))->role;
            @endphp
            <div class="vf-row">
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:700;color:#111827;">{{ optional($v->beneficiary)->primary_person_name }}
                        <span style="font-weight:500;color:#9ca3af;font-size:0.8rem;">· {{ optional($v->caseRecord)->case_no }}</span>
                        @if($assignRole)
                            <span class="badge {{ $assignRole === 'primary' ? 'bg-success' : 'bg-secondary' }} ms-1" style="font-size:0.68rem;">{{ ucfirst($assignRole) }}</span>
                        @endif
                    </div>
                    <div style="font-size:0.8rem;color:#6b7280;margin-top:2px;">
                        Volunteer: {{ optional($v->volunteer)->name_en ?? '-' }}
                        · Rec: <b class="text-capitalize">{{ str_replace('_',' ',$v->recommendation) }}</b>
                        @if($v->recommended_amount) · ৳{{ number_format($v->recommended_amount) }} @endif
                        · {{ optional($v->verifiedArea)->name_en }}
                    </div>
                </div>
                <a href="{{ route('organization.verifications.show', $v) }}" class="btn btn-sm" style="background:#7c3aed;color:#fff;font-weight:600;border:none;flex-shrink:0;">Review &amp; Finalize</a>
            </div>
            @empty
            <div class="vf-empty"><div style="font-size:2.2rem;">✅</div><p style="font-size:0.85rem;margin-top:6px;">No volunteer reports awaiting final review.</p></div>
            @endforelse
        </div>

        {{-- 3. Recently Finalized --}}
        <div class="vf-card">
            <div class="hd"><div><i class="bi bi-archive me-2" style="color:#059669;"></i>Recently Finalized</div></div>
            @forelse($history as $v)
            <div class="vf-row">
                <div style="flex:1;">
                    <div style="font-weight:700;color:#111827;">{{ optional($v->beneficiary)->primary_person_name }}</div>
                    <div style="font-size:0.78rem;color:#9ca3af;">by {{ optional($v->reviewer)->name ?? '-' }} · {{ optional($v->reviewed_at)->diffForHumans() }}</div>
                </div>
                <span class="vf-badge" style="background:{{ $v->status==='approved' ? '#f0fdf4' : '#fef2f2' }};color:{{ $v->status==='approved' ? '#059669' : '#dc2626' }};">{{ strtoupper($v->status) }}</span>
            </div>
            @empty
            <div class="vf-empty" style="padding:24px;"><p style="font-size:0.85rem;">Nothing finalized yet.</p></div>
            @endforelse
        </div>
    </div>
</div>
@endsection
