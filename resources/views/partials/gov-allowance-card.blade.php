@php
    $govData = $beneficiary?->gov_allowances_json;
    $allowances = $govData['allowances'] ?? [];
    $govDriver = $govData['driver'] ?? config('gov_allowance.driver', 'mock');
    $checkedAt = $beneficiary?->gov_allowance_checked_at;
@endphp

<div class="vf-card glass-card mb-3" style="border-left: 4px solid #0ea5e9;">
    <div class="card-body p-0">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2" style="border-bottom:2px solid #f3f4f6;">
            <h5 class="mb-0 pb-0 border-0" style="font-size:1rem;font-weight:700;">
                <i class="bi bi-bank2 me-2" style="color:#0284c7;"></i>BD Gov Allowances (সমাজসেবা / সরকারি ভাতা)
            </h5>
            <span class="badge {{ $govDriver === 'api' ? 'bg-success' : 'bg-info text-dark' }}" style="font-size:0.7rem;">
                {{ $govDriver === 'api' ? 'Live Gov API' : 'Demo Simulator (API-Ready)' }}
            </span>
        </div>

        <div class="small text-muted mb-2">
            <strong>Applicant NID:</strong> <code>{{ $beneficiary?->nid ?: 'Not Provided' }}</code>
            @if($checkedAt)
                · Checked {{ $checkedAt->diffForHumans() }}
            @endif
        </div>

        @if(!$govData)
            <div class="alert alert-light border small mb-3">
                Not checked yet. Click below to query NID against the Social Safety Net registry.
            </div>
        @elseif(($govData['status'] ?? '') === 'no_nid')
            <div class="alert alert-warning small mb-3">
                No NID number provided by this applicant, so government allowance lookup could not run.
            </div>
        @elseif(count($allowances) > 0)
            <div class="alert alert-warning small mb-2 py-2">
                <i class="bi bi-info-circle-fill me-1"></i>
                This applicant currently receives <strong>{{ count($allowances) }}</strong> BD Government allowance(s) totaling
                <strong>৳{{ number_format($govData['total_bdt'] ?? 0) }}/month</strong>.
            </div>
            @foreach($allowances as $al)
            <div class="p-2 mb-2 rounded border" style="background:#f8fafc;font-size:0.83rem;">
                <div class="d-flex justify-content-between align-items-center">
                    <strong style="color:#0f172a;">{{ $al['program_bn'] ?? $al['program_en'] ?? 'Gov Allowance' }}</strong>
                    <span class="badge bg-success">৳{{ number_format($al['monthly_amount_bdt'] ?? 0) }}/mo</span>
                </div>
                <div class="text-muted" style="font-size:0.76rem;">
                    {{ $al['program_en'] ?? '' }} · {{ $al['ministry'] ?? 'DSS' }} · {{ $al['payment_cycle'] ?? 'G2P' }}
                </div>
            </div>
            @endforeach
        @else
            <div class="alert alert-success small mb-3 py-2">
                <i class="bi bi-check-circle-fill me-1"></i>
                No active BD Government allowances (বয়স্ক/বিধবা/প্রতিবন্ধী ভাতা) found for this NID.
            </div>
        @endif

        @if(!empty($checkRoute))
        <form method="POST" action="{{ $checkRoute }}" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-info fw-semibold">
                <i class="bi bi-arrow-clockwise me-1"></i>{{ $govData ? 'Re-check Gov Allowance (NID)' : 'Check Gov Allowance (NID)' }}
            </button>
        </form>
        @endif
    </div>
</div>
