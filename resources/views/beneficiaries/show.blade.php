@extends('layouts.app')
@section('title', $beneficiary->application_no)
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('beneficiaries.index') }}">Beneficiaries</a></li><li class="breadcrumb-item active">{{ $beneficiary->application_no }}</li>@endsection
@section('content')
<div class="page-header">
    <div>
        <h2>{{ $beneficiary->primary_person_name }}</h2>
        <p class="page-subtitle">{{ $beneficiary->application_no }} &bull; Applied: {{ $beneficiary->created_at->format('d M Y') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('beneficiaries.edit', $beneficiary) }}" class="btn btn-czm-outline"><i class="bi bi-pencil me-1"></i>Edit</a>
        @if($beneficiary->status === 'pending' || $beneficiary->status === 'under_review')
        <form method="POST" action="{{ route('beneficiaries.update', $beneficiary) }}">@csrf @method('PUT')
            <input type="hidden" name="status" value="verified">
            <button class="btn btn-czm-primary"><i class="bi bi-check2-circle me-1"></i>Verify</button>
        </form>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        {{-- Profile Card --}}
        <div class="glass-card mb-3">
            <div class="card-body">
                <div class="text-center mb-3">
                    <div style="font-size:3.5rem;color:var(--czm-primary);"><i class="bi bi-person-circle"></i></div>
                    <h5>{{ $beneficiary->primary_person_name }}</h5>
                    <span class="badge-status {{ $beneficiary->status }}">{{ ucfirst(str_replace('_',' ',$beneficiary->status)) }}</span>
                </div>
                <hr style="border-color:var(--czm-border);">
                <div class="small">
                    <div class="mb-2"><strong class="text-muted">Gender:</strong> {{ ucfirst($beneficiary->gender ?? 'N/A') }}</div>
                    <div class="mb-2"><strong class="text-muted">Mobile:</strong> {{ $beneficiary->mobile ?? 'N/A' }}</div>
                    <div class="mb-2"><strong class="text-muted">ID:</strong> {{ $beneficiary->identity_no ?? 'N/A' }} ({{ $beneficiary->identity_type }})</div>
                    <div class="mb-2"><strong class="text-muted">Primary Category:</strong> <span class="badge bg-primary">{{ ucfirst($beneficiary->zakat_category) }}</span></div>
                    <div class="mb-2"><strong class="text-muted">Mobile Banking:</strong> {{ ucfirst($beneficiary->mobile_banking_provider) }} ({{ $beneficiary->mobile_banking_account }})</div>
                    <div class="mb-2"><strong class="text-muted">Shariah Status:</strong> Muslim: {{ ucfirst($beneficiary->is_muslim ?? 'unknown') }} &bull; Syed: {{ ucfirst($beneficiary->is_syed_family ?? 'no') }}</div>
                </div>
            </div>
        </div>

        {{-- ML Priority Score Card --}}
        <div class="glass-card mb-3" style="border-left: 4px solid #2563eb;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6><i class="bi bi-cpu-fill text-primary me-2"></i>ML Priority Score</h6>
                <span class="badge bg-secondary" style="font-size:0.7rem;">{{ $beneficiary->ml_model_version ?? 'v1.0-heuristic' }}</span>
            </div>
            <div class="card-body text-center">
                <div style="font-size:2.8rem;font-weight:800;color:{{ ($beneficiary->ml_priority_score ?? 50) >= 70 ? '#16a34a' : (($beneficiary->ml_priority_score ?? 50) >= 45 ? '#d97706' : '#dc2626') }};">
                    {{ number_format($beneficiary->ml_priority_score ?? 50, 1) }}<span style="font-size:1.2rem;color:#94a3b8;">/100</span>
                </div>
                <div style="font-size:0.8rem;color:#64748b;" class="mt-1">
                    Priority Rank: <strong>{{ ($beneficiary->ml_priority_score ?? 50) >= 70 ? 'High Need (উচ্চ)' : (($beneficiary->ml_priority_score ?? 50) >= 45 ? 'Medium Need (মধ্যম)' : 'Low Need (কম)') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        {{-- Calculated Ratios & Financial Metrics --}}
        @php
            $ratios = $beneficiary->calculated_ratios_json ?? [];
        @endphp
        <div class="glass-card mb-3">
            <div class="card-header"><h6><i class="bi bi-calculator-fill text-primary me-2"></i>Calculated Financial Ratios & Need Indicators</h6></div>
            <div class="card-body">
                <div class="row g-3 small">
                    <div class="col-md-4">
                        <div class="p-2 border rounded background-light">
                            <span class="text-muted d-block">Monthly Income</span>
                            <strong>৳{{ number_format($beneficiary->family_monthly_income_bdt ?? $beneficiary->monthly_income ?? 0) }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-2 border rounded background-light">
                            <span class="text-muted d-block">Essential Need</span>
                            <strong>৳{{ number_format($ratios['adjusted_monthly_need_bdt'] ?? $beneficiary->monthly_essential_need_bdt ?? 0) }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-2 border rounded background-light">
                            <span class="text-muted d-block">Monthly Deficit</span>
                            <strong class="text-danger">৳{{ number_format($ratios['monthly_deficit_bdt'] ?? 0) }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-2 border rounded background-light">
                            <span class="text-muted d-block">Income Coverage Ratio</span>
                            <strong>{{ isset($ratios['income_coverage_ratio']) ? number_format($ratios['income_coverage_ratio'] * 100, 1) . '%' : 'N/A' }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-2 border rounded background-light">
                            <span class="text-muted d-block">Per Capita Income</span>
                            <strong>৳{{ number_format($ratios['per_capita_income_bdt'] ?? 0) }}/person</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-2 border rounded background-light">
                            <span class="text-muted d-block">Dependency Ratio</span>
                            <strong>{{ number_format($ratios['dependency_ratio'] ?? 0, 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Applied Categories & Auto Eligibility Engine Reason Codes --}}
        <div class="glass-card mb-3">
            <div class="card-header"><h6><i class="bi bi-shield-shaded text-primary me-2"></i>Rule Engine & Applied Categories</h6></div>
            <div class="card-body">
                <div class="mb-3">
                    <strong class="text-muted small">Applied Categories:</strong>
                    <div class="mt-1">
                        @foreach($beneficiary->applied_categories_json ?? [$beneficiary->zakat_category] as $cKey)
                            <span class="badge bg-info text-dark me-1">{{ \App\Services\ZakatCategoriesRegistry::label($cKey) }}</span>
                        @endforeach
                    </div>
                </div>

                @if(!empty($beneficiary->auto_reason_codes_json))
                <div>
                    <strong class="text-muted small">Provisional Rule Engine Reason Codes:</strong>
                    <ul class="mt-1 mb-0 ps-3 small">
                        @foreach($beneficiary->auto_reason_codes_json as $cat => $codes)
                            <li><strong>{{ ucfirst($cat) }}:</strong> {{ is_array($codes) ? implode('; ', $codes) : $codes }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>

        {{-- Household & Location --}}
        @if($beneficiary->household)
        <div class="glass-card mb-3">
            <div class="card-header"><h6><i class="bi bi-house me-2"></i>Household & Location Details</h6></div>
            <div class="card-body">
                <div class="row small">
                    <div class="col-md-4"><strong class="text-muted">Division:</strong><br>{{ $beneficiary->household->division }}</div>
                    <div class="col-md-4"><strong class="text-muted">District:</strong><br>{{ $beneficiary->household->district }}</div>
                    <div class="col-md-4"><strong class="text-muted">Upazila / Union:</strong><br>{{ $beneficiary->household->upazila ?? 'N/A' }} / {{ $beneficiary->household->union_name ?? 'N/A' }}</div>
                    <div class="col-12 mt-2"><strong class="text-muted">Address:</strong><br>{{ $beneficiary->household->address ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
        @endif

        {{-- Cases --}}
        <div class="glass-card">
            <div class="card-header"><h6><i class="bi bi-folder2-open me-2"></i>Associated Cases</h6></div>
            <div class="card-body p-0">
                <table class="czm-table">
                    <thead><tr><th>Case #</th><th>Type</th><th>Priority</th><th>Stage</th><th>Requested</th></tr></thead>
                    <tbody>
                    @forelse($beneficiary->cases as $c)
                        <tr>
                            <td><a href="{{ route('cases.show', $c) }}">{{ $c->case_no }}</a></td>
                            <td>{{ ucfirst($c->case_type) }}</td>
                            <td><span class="badge bg-{{ $c->priority === 'high' ? 'danger' : ($c->priority === 'medium' ? 'warning' : 'secondary') }}">{{ ucfirst($c->priority) }}</span></td>
                            <td><span class="badge-status pending">{{ str_replace('_',' ',$c->stage) }}</span></td>
                            <td>৳{{ number_format($c->requested_amount) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No cases found</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
