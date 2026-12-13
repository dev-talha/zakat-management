@extends('layouts.public')

@section('title', 'Zakat Tax Certificate & Receipts | CZM Bangladesh')

@push('styles')
<style>
    .cert-sheet {
        background: #fff;
        border: 2px solid #d1fae5;
        border-radius: 20px;
        padding: 40px;
        max-width: 860px;
        margin: 0 auto;
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
    }
    @media print {
        #pubNavbar, #pubFooter, .no-print { display: none !important; }
        .pub-page { padding-top: 0 !important; }
        body { background: #fff !important; }
        .cert-sheet { box-shadow: none; border: 1px solid #ccc; margin: 0; max-width: 100%; }
    }
</style>
@endpush

@section('content')
<div style="background:#f8faf9;padding:48px 0;min-height:70vh;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print" style="max-width:860px;margin:0 auto;">
            <a href="{{ route('donor.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to Donor Dashboard
            </a>
            <button type="button" class="btn btn-success btn-sm px-3" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i>Print / Save as PDF
            </button>
        </div>

        <div class="cert-sheet">
            <div class="d-flex flex-wrap justify-content-between align-items-start pb-4 mb-4" style="border-bottom:2px solid #f3f4f6;">
                <div>
                    <div class="fw-bold text-success" style="font-size:0.82rem;letter-spacing:0.08em;text-transform:uppercase;">Central Zakat Management Platform</div>
                    <h2 class="fw-bold mb-1" style="color:#111827;">Official Zakat Contribution Certificate</h2>
                    <div class="text-muted small">যাকাত প্রদান ও কর রেয়াত প্রত্যয়নপত্র</div>
                </div>
                <div class="text-md-end mt-2 mt-md-0">
                    <div class="small text-muted">Issued Date</div>
                    <div class="fw-bold">{{ now()->format('d M Y') }}</div>
                </div>
            </div>

            <div class="row g-3 mb-4 p-3 rounded" style="background:#f8faf9;">
                <div class="col-sm-4">
                    <div class="small text-muted">Donor Name</div>
                    <div class="fw-bold">{{ $donor?->legal_name ?: $user->name }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="small text-muted">Email / Mobile</div>
                    <div class="fw-bold">{{ $user->email }} <br> <span class="fw-normal text-muted small">{{ $user->mobile }}</span></div>
                </div>
                <div class="col-sm-4">
                    <div class="small text-muted">TIN / Tax ID</div>
                    <div class="fw-bold">{{ $donor?->tax_id ?: 'Not Provided' }}</div>
                </div>
            </div>

            <p class="mb-4" style="font-size:0.92rem;color:#374151;line-height:1.7;">
                This is to certify that the above-named donor has contributed a total of
                <strong class="text-success">৳{{ number_format($totalDonated) }}</strong>
                across <strong>{{ $paidCollections->count() }}</strong> verified Zakat payment(s) through CZM Bangladesh.
            </p>

            @if($paidCollections->count() > 0)
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle mb-0" style="font-size:0.86rem;">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Receipt No</th>
                            <th>Gateway</th>
                            <th class="text-end">Amount (BDT)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paidCollections as $idx => $col)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $col->created_at->format('d M Y') }}</td>
                            <td class="fw-semibold">{{ $col->receipt_no }}</td>
                            <td>{{ strtoupper($col->payment_gateway ?? 'N/A') }}</td>
                            <td class="text-end fw-bold">৳{{ number_format($col->amount) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-success">
                            <th colspan="4" class="text-end">Total Verified Zakat Paid</th>
                            <th class="text-end">৳{{ number_format($totalDonated) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @else
            <div class="alert alert-light border text-center py-4">
                No verified paid Zakat transactions found yet.
            </div>
            @endif

            <div class="d-flex justify-content-between align-items-end pt-4 mt-4" style="border-top:1px dashed #d1d5db;font-size:0.78rem;color:#6b7280;">
                <div>
                    <strong>Shariah &amp; Audit Compliance</strong><br>
                    Verified digitally by CZM Bangladesh Automated Ledger.
                </div>
                <div class="text-end">
                    <strong>Authorized Digital Seal</strong><br>
                    CZM-CERT-{{ str_pad((string) ($donor?->id ?? $user->id), 5, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
