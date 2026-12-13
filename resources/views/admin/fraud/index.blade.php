@extends('layouts.app')
@section('title', 'Fraud Guard Dashboard')
@section('breadcrumb')<li class="breadcrumb-item active">Fraud Guard</li>@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Fraud Guard Audit Dashboard</h2>
        <p class="page-subtitle">স্বয়ংক্রিয় জালিয়াতি শনাক্তকরণ ও নিরাপত্তা নিরীক্ষা প্যানেল</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Official CZM Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card card-blue">
            <div class="stat-icon blue"><i class="bi bi-shield-check"></i></div>
            <div class="stat-value">{{ number_format($totalScanned) }}</div>
            <div class="stat-label">Scanned Applications</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card card-red">
            <div class="stat-icon red"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-value">{{ number_format($highRiskCount) }}</div>
            <div class="stat-label">High Risk Flags (&ge; 60)</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card card-gold">
            <div class="stat-icon gold"><i class="bi bi-bell"></i></div>
            <div class="stat-value">{{ number_format($unresolvedAlertsCount) }}</div>
            <div class="stat-label">Pending Alerts</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card card-purple">
            <div class="stat-icon purple"><i class="bi bi-slash-circle"></i></div>
            <div class="stat-value">{{ number_format($blacklistCount) }}</div>
            <div class="stat-label">Blacklisted Entries</div>
        </div>
    </div>
</div>

<!-- Section 1: Fraud Risk Alerts -->
<div class="glass-card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 text-white fw-semibold"><i class="bi bi-shield-exclamation me-2 opacity-75"></i>Fraud Risk Alerts</h6>
        <span class="badge bg-secondary font-monospace">{{ $alerts->total() }} Records</span>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="czm-table">
                <thead>
                    <tr>
                        <th style="width:140px;">Date</th>
                        <th style="width:170px;">Alert Code</th>
                        <th style="width:90px;">Severity</th>
                        <th style="width:180px;">Applicant</th>
                        <th>Details</th>
                        <th style="width:90px;">Status</th>
                        <th style="width:140px; text-align:right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alerts as $alert)
                    <tr>
                        <td>
                            <div class="text-white small">{{ $alert->created_at->format('d M Y, H:i') }}</div>
                            <small class="text-muted" style="font-size:0.75rem;">{{ $alert->created_at->diffForHumans() }}</small>
                        </td>
                        <td>
                            <span class="font-monospace text-muted small">{{ $alert->alert_code }}</span>
                        </td>
                        <td>
                            @if($alert->severity === 'critical')
                                <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25">Critical</span>
                            @else
                                <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25">Warning</span>
                            @endif
                        </td>
                        <td>
                            @if($alert->subject)
                                <div class="text-white small fw-semibold">{{ $alert->subject->primary_person_name }}</div>
                                <small class="text-muted" style="font-size:0.75rem;">App #: {{ $alert->subject->application_no }}</small>
                            @else
                                <span class="text-muted small">Subject #{{ $alert->subject_id }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-muted small" style="line-height:1.4;">{{ $alert->description_bn ?: $alert->description_en }}</div>
                        </td>
                        <td>
                            @if($alert->is_resolved)
                                <span class="badge bg-secondary bg-opacity-25 text-muted">Resolved</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger">Pending</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div class="d-flex justify-content-end gap-1">
                                @if(!$alert->is_resolved)
                                <form action="{{ route('admin.fraud.resolve', $alert->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-czm-outline py-0 px-2" style="font-size:0.8rem;">Resolve</button>
                                </form>
                                @endif
                                @if($alert->subject && $alert->subject instanceof \App\Models\Beneficiary && $alert->subject->status !== 'blacklisted')
                                <form action="{{ route('admin.fraud.blacklist', $alert->subject->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="reason" value="Blacklisted via Fraud Alert: {{ $alert->alert_code }}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size:0.8rem;" onclick="return confirm('Blacklist this applicant?')">Blacklist</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted small">
                            No fraud alerts logged.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Section 2: Evaluated Risk Scores -->
<div class="glass-card mb-4">
    <div class="card-header py-3">
        <h6 class="mb-0 text-white fw-semibold"><i class="bi bi-speedometer me-2 opacity-75"></i>Evaluated Risk Scores</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="czm-table">
                <thead>
                    <tr>
                        <th style="width:200px;">Applicant</th>
                        <th style="width:100px;">Risk Score</th>
                        <th style="width:90px;">Level</th>
                        <th>Risk Factors</th>
                        <th>Explanation</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($highRiskScores as $score)
                    <tr>
                        <td>
                            @if($score->subject)
                                <div class="text-white small fw-semibold">{{ $score->subject->primary_person_name }}</div>
                                <small class="text-muted" style="font-size:0.75rem;">App #: {{ $score->subject->application_no }}</small>
                            @else
                                <span class="text-muted small">Subject #{{ $score->subject_id }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold text-white small">
                                {{ $score->score }} / 100
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-25 text-white small">
                                {{ strtoupper($score->risk_level) }}
                            </span>
                        </td>
                        <td>
                            @if(!empty($score->factors))
                            <ul class="mb-0 ps-3 text-muted small" style="line-height:1.4;">
                                @foreach($score->factors as $factor)
                                <li>{{ $factor['detail_bn'] ?? $factor['factor'] ?? 'Risk factor' }}</li>
                                @endforeach
                            </ul>
                            @else
                            <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-muted small" style="line-height:1.4;">
                            {{ $score->explanation }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted small">
                            No risk scores recorded.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Section 3: National Blacklist Management -->
<div class="glass-card mb-4">
    <div class="card-header py-3">
        <h6 class="mb-0 text-white fw-semibold"><i class="bi bi-slash-circle me-2 opacity-75"></i>National Blacklist</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="czm-table">
                <thead>
                    <tr>
                        <th style="width:140px;">Date Added</th>
                        <th style="width:180px;">Name</th>
                        <th style="width:200px;">Identity Info</th>
                        <th>Reason</th>
                        <th style="width:90px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blacklists as $item)
                    <tr>
                        <td class="text-muted small">{{ $item->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-white small fw-semibold">{{ $item->name ?: 'N/A' }}</td>
                        <td>
                            <span class="font-monospace text-muted small">{{ strtoupper($item->identity_type ?: 'NID') }}: {{ $item->identity_no ?: '-' }}</span>
                            <small class="d-block text-muted" style="font-size:0.75rem;">Mobile: {{ $item->mobile ?: '-' }}</small>
                        </td>
                        <td class="text-muted small" style="line-height:1.4;">{{ $item->reason }}</td>
                        <td>
                            @if($item->is_active)
                                <span class="badge bg-danger bg-opacity-25 text-danger">Active</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-25 text-muted">Inactive</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted small">No blacklisted entities.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
