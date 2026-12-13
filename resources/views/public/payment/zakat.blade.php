@extends('layouts.public')

@section('title', 'Pay Zakat | যাকাত প্রদান করুন')

@push('styles')
<style>
    .payment-hero { background: linear-gradient(135deg, #eff6ff 0%, #ffffff 60%); padding: 60px 0 40px; border-bottom: 1px solid #e5e7eb; }
    .payment-section { background: white; border: 1px solid #e5e7eb; border-radius: 20px; padding: 36px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); margin-bottom: 24px; }
    .gateway-card { border: 2px solid #e5e7eb; border-radius: 16px; padding: 18px 20px; cursor: pointer; text-align: center; transition: all 0.2s ease; position: relative; background: #fff; height: 100%; display: flex; flex-direction: column; justify-content: space-between; }
    .gateway-card:hover { border-color: #3b82f6; background: #f8fafc; transform: translateY(-2px); box-shadow: 0 6px 16px rgba(15,23,42,0.06); }
    .gateway-card.selected { border-color: #2563eb; background: #eff6ff; box-shadow: 0 0 0 3px rgba(37,99,235,0.14); }
    .gateway-card.selected-bkash { border-color: #e2136e; background: #fdf2f8; box-shadow: 0 0 0 3px rgba(226,19,110,0.14); }
    .gateway-card-header { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 14px; }
    .gateway-badge { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; padding: 4px 9px; border-radius: 999px; display: inline-block; }
    .gateway-card .check-icon { color: #cbd5e1; font-size: 1.25rem; transition: color 0.2s; }
    .gateway-card.selected .check-icon { color: #2563eb; }
    .gateway-card.selected-bkash .check-icon { color: #e2136e; }
    .gateway-logo-box { height: 54px; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; }
    .gateway-logo-box img { max-height: 48px; max-width: 190px; width: auto; object-fit: contain; }
    .gateway-title { display: block; font-weight: 700; font-size: 0.96rem; color: #111827; margin-bottom: 2px; }
    .amount-input-group { position: relative; }
    .amount-input-group span { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); font-size: 1.5rem; font-weight: 700; color: #111827; }
    .amount-input-group input { font-size: 2rem; font-weight: 800; padding-left: 50px; height: 80px; text-align: center; color: #0d6e3f; }
    .quick-amount { padding: 8px 16px; border: 1.5px solid #e5e7eb; border-radius: 20px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .quick-amount:hover { border-color: #0d6e3f; color: #0d6e3f; background: #f0fdf4; }
</style>
@endpush

@section('content')
<div class="payment-hero">
    <div class="container text-center">
        <h1 style="font-weight:800;color:#111827;margin-bottom:12px;">Pay Zakat Online</h1>
        <p style="color:#6b7280;font-size:1.1rem;max-width:600px;margin:0 auto;">Secure, Shariah-compliant Zakat distribution to those who need it most.</p>
        
        @if($refCode && $refName)
        <div style="display:inline-flex;align-items:center;gap:10px;background:#fef3c7;border:1px solid #fde68a;padding:12px 20px;border-radius:30px;margin-top:20px;color:#92400e;font-size:0.9rem;font-weight:600;">
            <i class="bi bi-link-45deg fs-5"></i> Referred by: {{ $refName }} 
            <span class="badge bg-warning text-dark ms-2">{{ strtoupper($refType) }}</span>
        </div>
        @endif
    </div>
</div>

<div style="background:#f8faf9;padding:60px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if($errors->any())
                <div class="pub-alert pub-alert-error mb-4">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div><strong>Please fix:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                </div>
                @endif

                <form method="POST" action="{{ route('payment.process') }}" id="payForm">
                    @csrf
                    <input type="hidden" name="referral_code" value="{{ $refCode }}">
                    <input type="hidden" name="referral_type" value="{{ $refType }}">

                    {{-- Amount --}}
                    <div class="payment-section">
                        <h4 style="font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:10px;"><i class="bi bi-wallet2 text-primary"></i> 1. Enter Amount</h4>
                        <div class="amount-input-group mb-4">
                            <span>৳</span>
                            <input type="number" name="amount" id="zakatAmount" class="form-control" value="{{ old('amount', $amount ?? '') }}" required min="100" placeholder="0">
                        </div>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @foreach([1000, 5000, 10000, 50000] as $amt)
                            <div class="quick-amount" onclick="document.getElementById('zakatAmount').value = {{ $amt }}">৳{{ number_format($amt) }}</div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Payment Method --}}
                    <div class="payment-section">
                        <h4 style="font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:10px;"><i class="bi bi-credit-card-2-front text-primary"></i> 2. Select Payment Gateway</h4>
                        <div class="row g-3">
                            {{-- SSLCommerz Gateway --}}
                            <div class="col-sm-6">
                                <div class="gateway-card selected" onclick="selectGateway('sslcommerz', this)">
                                    <div class="gateway-card-header">
                                        <span class="gateway-badge bg-primary text-white">Cards / MFS / NetBanking</span>
                                        <i class="bi bi-check-circle-fill check-icon"></i>
                                    </div>
                                    <div class="gateway-logo-box">
                                        <img src="{{ asset('sslcommerz-logo.png') }}" alt="SSLCommerz">
                                    </div>
                                    <div>
                                        <span class="gateway-title">SSLCommerz</span>
                                        <small class="text-muted d-block" style="font-size:0.76rem;">Visa, Mastercard, bKash, Nagad, DBBL Nexus</small>
                                    </div>
                                    <input type="radio" name="payment_gateway" value="sslcommerz" style="display:none;" checked>
                                </div>
                            </div>

                            {{-- bKash Direct Gateway --}}
                            <div class="col-sm-6">
                                <div class="gateway-card" onclick="selectGateway('bkash', this)">
                                    <div class="gateway-card-header">
                                        <span class="gateway-badge text-white" style="background:#e2136e;">bKash Direct</span>
                                        <i class="bi bi-check-circle-fill check-icon"></i>
                                    </div>
                                    <div class="gateway-logo-box">
                                        <img src="{{ asset('bkash-logo.svg') }}" alt="bKash">
                                    </div>
                                    <div>
                                        <span class="gateway-title">bKash Checkout</span>
                                        <small class="text-muted d-block" style="font-size:0.76rem;">Tokenized Instant Wallet Payment</small>
                                    </div>
                                    <input type="radio" name="payment_gateway" value="bkash" style="display:none;">
                                </div>
                            </div>
                        </div>

                        {{-- Hidden / Collapsible Sandbox Test Credentials (Only shown when selected gateway is in Sandbox mode) --}}
                        @if($sslSandbox || $bkashSandbox)
                        <div class="mt-3 pt-2" id="sandboxCredsWrapper" style="{{ $sslSandbox ? '' : 'display:none;' }}">
                            <button type="button"
                                    class="btn btn-sm btn-link text-decoration-none p-0 d-inline-flex align-items-center gap-1"
                                    style="font-size:0.8rem;color:#64748b;font-weight:600;"
                                    onclick="toggleTestCreds()"
                                    id="toggleCredsBtn">
                                <i class="bi bi-key"></i>
                                <span>Sandbox Test Credentials (For Academic Testing)</span>
                                <i class="bi bi-chevron-down ms-1" id="toggleCredsArrow"></i>
                            </button>

                            <div id="testCredsBox" style="display:none;margin-top:10px;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px;padding:14px 16px;">
                                @if($sslSandbox)
                                {{-- SSLCommerz Sandbox Creds --}}
                                <div id="sslCredsPanel">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span style="font-size:0.78rem;font-weight:700;color:#003B73;">
                                            <i class="bi bi-shield-check me-1"></i>SSLCommerz Sandbox Test Info
                                        </span>
                                        <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:0.68rem;">Sandbox Mode</span>
                                    </div>
                                    <div class="row g-2" style="font-size:0.8rem;">
                                        <div class="col-sm-6">
                                            <div class="d-flex align-items-center justify-content-between bg-white border rounded px-2 py-1">
                                                <span><strong class="text-muted">Visa Card:</strong> <code>4242424242424242</code></span>
                                                <button type="button" class="btn btn-sm btn-light py-0 px-2" style="font-size:0.72rem;" onclick="copyCred('4242424242424242', this)">Copy</button>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="d-flex align-items-center justify-content-between bg-white border rounded px-2 py-1">
                                                <span><strong class="text-muted">Mastercard:</strong> <code>5555555555554444</code></span>
                                                <button type="button" class="btn btn-sm btn-light py-0 px-2" style="font-size:0.72rem;" onclick="copyCred('5555555555554444', this)">Copy</button>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="d-flex align-items-center justify-content-between bg-white border rounded px-2 py-1">
                                                <span><strong class="text-muted">Expiry / CVV:</strong> <code>12/28</code> / <code>123</code></span>
                                                <button type="button" class="btn btn-sm btn-light py-0 px-2" style="font-size:0.72rem;" onclick="copyCred('12/28', this)">Copy</button>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="d-flex align-items-center justify-content-between bg-white border rounded px-2 py-1">
                                                <span><strong class="text-muted">MFS OTP:</strong> <code>123456</code></span>
                                                <button type="button" class="btn btn-sm btn-light py-0 px-2" style="font-size:0.72rem;" onclick="copyCred('123456', this)">Copy</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-muted mt-2" style="font-size:0.73rem;">
                                        On SSLCommerz sandbox checkout, you can also directly click <strong>Success</strong> under Mobile Banking / NetBanking.
                                    </div>
                                </div>
                                @endif

                                @if($bkashSandbox)
                                {{-- bKash Sandbox Creds --}}
                                <div id="bkashCredsPanel" style="display:none;">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span style="font-size:0.78rem;font-weight:700;color:#e2136e;">
                                            <i class="bi bi-wallet2 me-1"></i>bKash Sandbox Test Wallet
                                        </span>
                                        <span class="badge" style="background:rgba(226,19,110,0.1);color:#e2136e;font-size:0.68rem;">Sandbox Mode</span>
                                    </div>
                                    <div class="row g-2" style="font-size:0.8rem;">
                                        <div class="col-sm-4">
                                            <div class="d-flex align-items-center justify-content-between bg-white border rounded px-2 py-1">
                                                <span><strong class="text-muted">Wallet:</strong> <code>01770618575</code></span>
                                                <button type="button" class="btn btn-sm btn-light py-0 px-2" style="font-size:0.72rem;" onclick="copyCred('01770618575', this)">Copy</button>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="d-flex align-items-center justify-content-between bg-white border rounded px-2 py-1">
                                                <span><strong class="text-muted">OTP:</strong> <code>123456</code></span>
                                                <button type="button" class="btn btn-sm btn-light py-0 px-2" style="font-size:0.72rem;" onclick="copyCred('123456', this)">Copy</button>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="d-flex align-items-center justify-content-between bg-white border rounded px-2 py-1">
                                                <span><strong class="text-muted">PIN:</strong> <code>12121</code></span>
                                                <button type="button" class="btn btn-sm btn-light py-0 px-2" style="font-size:0.72rem;" onclick="copyCred('12121', this)">Copy</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- Payer Info --}}
                    <div class="payment-section">
                        <h4 style="font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:10px;"><i class="bi bi-person text-primary"></i> 3. Your Details</h4>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-bold">Full Name *</label>
                                <input type="text" name="payer_name" class="form-control form-control-lg" required value="{{ old('payer_name', auth()->user()->name ?? '') }}">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-bold">Mobile Number *</label>
                                <input type="tel" name="payer_mobile" class="form-control form-control-lg" required placeholder="01XXXXXXXXX" value="{{ old('payer_mobile', auth()->user()->mobile ?? '') }}">
                            </div>
                            <div class="col-12">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="anonymous" value="1" id="anonCheck">
                                    <label class="form-check-label" for="anonCheck">
                                        Make this donation anonymous (Hide name from public leaderboards/records)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="paySubmitBtn" style="background:linear-gradient(135deg,#0d6e3f,#065f46);color:white;border:none;width:100%;padding:20px;border-radius:16px;font-weight:800;font-size:1.2rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;box-shadow:0 8px 24px rgba(13,110,63,0.3);transition:opacity 0.2s;">
                        <i class="bi bi-shield-lock-fill"></i> Proceed to Secure Payment
                    </button>
                    <p class="text-center mt-3 text-muted small"><i class="bi bi-lock-fill"></i> 100% Secure, encrypted, and Shariah-compliant.</p>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const sandboxState = {
        sslcommerz: {{ $sslSandbox ? 'true' : 'false' }},
        bkash: {{ $bkashSandbox ? 'true' : 'false' }}
    };

    function selectGateway(value, el) {
        document.querySelectorAll('.gateway-card').forEach(c => c.classList.remove('selected', 'selected-bkash'));
        el.classList.add(value === 'bkash' ? 'selected-bkash' : 'selected');
        const radio = el.querySelector('input[type="radio"]');
        if(radio) radio.checked = true;

        const wrapper = document.getElementById('sandboxCredsWrapper');
        const sslPanel = document.getElementById('sslCredsPanel');
        const bkashPanel = document.getElementById('bkashCredsPanel');
        if (wrapper) {
            wrapper.style.display = sandboxState[value] ? 'block' : 'none';
        }
        if (sslPanel) sslPanel.style.display = (value === 'sslcommerz' && sandboxState.sslcommerz) ? 'block' : 'none';
        if (bkashPanel) bkashPanel.style.display = (value === 'bkash' && sandboxState.bkash) ? 'block' : 'none';
    }

    function toggleTestCreds() {
        const box = document.getElementById('testCredsBox');
        const arrow = document.getElementById('toggleCredsArrow');
        const isOpen = box.style.display !== 'none';
        box.style.display = isOpen ? 'none' : 'block';
        if (arrow) arrow.className = isOpen ? 'bi bi-chevron-down ms-1' : 'bi bi-chevron-up ms-1';
    }

    function copyCred(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.textContent;
            btn.textContent = 'Copied!';
            btn.classList.add('text-success', 'fw-bold');
            setTimeout(() => {
                btn.textContent = orig;
                btn.classList.remove('text-success', 'fw-bold');
            }, 1500);
        });
    }

    document.getElementById('payForm')?.addEventListener('submit', function () {
        const btn = document.getElementById('paySubmitBtn');
        if (btn) {
            btn.disabled = true;
            btn.style.opacity = '0.85';
            btn.style.cursor = 'wait';
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Connecting to Payment Gateway...';
        }
        const overlay = document.getElementById('payLoadingOverlay');
        if (overlay) overlay.style.display = 'flex';
    });
</script>
<div id="payLoadingOverlay" style="display:none;position:fixed;inset:0;z-index:2000;background:rgba(15,23,42,0.45);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:20px;padding:32px 36px;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,0.2);max-width:340px;width:90%;">
        <div class="spinner-border text-success mb-3" style="width:3rem;height:3rem;border-width:0.28em;" role="status"></div>
        <h6 class="fw-bold mb-1" style="color:#111827;">Connecting to Gateway…</h6>
        <p class="text-muted mb-0" style="font-size:0.84rem;">Please wait while we securely redirect you to the payment portal.</p>
    </div>
</div>
@endpush
