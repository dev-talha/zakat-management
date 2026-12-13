@extends('layouts.app')
@use('App\Models\Setting')

@section('title', 'সিস্টেম সেটিংস')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 mb-1"><i class="bi bi-gear-fill me-2 text-primary"></i>সিস্টেম সেটিংস (System Settings)</h2>
            <p class="text-muted mb-0">প্ল্যাটফর্মের মডিউল এবং শরীয়াহ নীতিমালা কনফিগার করুন।</p>
        </div>
    </div>

    <!-- Settings Card -->
    <div class="glass-card shadow">
        <div class="card-header p-0">
            <!-- Nav Tabs -->
            <ul class="nav nav-tabs card-header-tabs border-bottom-0 mx-0 px-3" id="settingsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active py-3 px-4 border-0" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab"><i class="bi bi-sliders me-2"></i>সাধারণ সেটিংস</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 px-4 border-0" id="zakat-tab" data-bs-toggle="tab" data-bs-target="#zakat" type="button" role="tab"><i class="bi bi-calculator-fill me-2"></i>যাকাত ও নিসাব</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 px-4 border-0" id="ai-tab" data-bs-toggle="tab" data-bs-target="#ai" type="button" role="tab"><i class="bi bi-cpu-fill me-2"></i>এআই অ্যাসিস্ট্যান্ট</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 px-4 border-0" id="blockchain-tab" data-bs-toggle="tab" data-bs-target="#blockchain" type="button" role="tab"><i class="bi bi-shield-fill-check me-2"></i>ব্লকচেইন ইন্টিগ্রিটি</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 px-4 border-0" id="communication-tab" data-bs-toggle="tab" data-bs-target="#communication" type="button" role="tab"><i class="bi bi-envelope-fill me-2"></i>কমিউনিকেশন (ইমেইল/এসএমএস)</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 px-4 border-0" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment" type="button" role="tab"><i class="bi bi-credit-card-fill me-2"></i>পেমেন্ট গেটওয়ে</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 px-4 border-0" id="public-tab" data-bs-toggle="tab" data-bs-target="#public" type="button" role="tab"><i class="bi bi-globe me-2"></i>পাবলিক ওয়েবসাইট</button>
                </li>
            </ul>
        </div>

        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            <div class="card-body p-4">
                <div class="tab-content" id="settingsTabsContent">
                    
                    <!-- General Settings Tab -->
                    <div class="tab-pane fade show active" id="general" role="tabpanel">
                        <h5 class="text-primary mb-4"><i class="bi bi-info-circle-fill me-2"></i>সাধারণ পরিচিতি ও ভাষা</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">পোর্টালের নাম (বাংলা)</label>
                                <input type="text" name="general__site_name_bn" class="form-control" value="{{ Setting::getValue('general', 'site_name_bn', 'কেন্দ্রীয় যাকাত ব্যবস্থাপনা প্ল্যাটফর্ম') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">পোর্টালের নাম (ইংরেজি)</label>
                                <input type="text" name="general__site_name" class="form-control" value="{{ Setting::getValue('general', 'site_name', 'Central Zakat Management Platform') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ডিফল্ট ভাষা</label>
                                <select name="general__default_locale" class="form-select">
                                    <option value="bn" {{ Setting::getValue('general', 'default_locale', 'bn') == 'bn' ? 'selected' : '' }}>বাংলা</option>
                                    <option value="en" {{ Setting::getValue('general', 'default_locale') == 'en' ? 'selected' : '' }}>English</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ডিফল্ট কারেন্সি</label>
                                <input type="text" name="general__default_currency" class="form-control" value="{{ Setting::getValue('general', 'default_currency', 'BDT') }}" required>
                            </div>
                            <div class="col-md-12">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="general__show_quick_test_accounts" value="0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="show_quick_test_accounts" name="general__show_quick_test_accounts" value="1" {{ Setting::getValue('general', 'show_quick_test_accounts', '1') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="show_quick_test_accounts">লগইন পেজে "Quick-Test Accounts" অপশন দেখান</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Zakat & Nisab Tab -->
                    <div class="tab-pane fade" id="zakat" role="tabpanel">
                        <h5 class="text-primary mb-4"><i class="bi bi-bank2 me-2"></i>শরীয়াহ নিসাব, থ্রেশহোল্ড ও যোগ্যতা নীতি</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">নিসাব — হিসাবযোগ্য সম্পদের সীমা (BDT)</label>
                                <input type="number" step="0.01" min="0" name="zakat__nisab_asset_threshold_bdt" class="form-control" value="{{ Setting::getValue('zakat', 'nisab_asset_threshold_bdt', '650000') }}" required>
                                <div class="form-text text-muted">হিসাবযোগ্য নিট সম্পদ এর চেয়ে কম হলে ফকির/মিসকিন খাতে বিবেচিত হবে।</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ফকির কভারেজ অনুপাত (Fakir Coverage Ratio)</label>
                                <input type="number" step="0.01" min="0" max="2" name="zakat__fakir_coverage_ratio" class="form-control" value="{{ Setting::getValue('zakat', 'fakir_coverage_ratio', '0.50') }}" required>
                                <div class="form-text text-muted">প্রকৃত আয় ÷ প্রয়োজন এর চেয়ে কম হলে ফকির। (ডিফল্ট: ০.৫০)</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">মিসকিন কভারেজ অনুপাত (Miskin Coverage Ratio)</label>
                                <input type="number" step="0.01" min="0" max="2" name="zakat__miskin_coverage_ratio" class="form-control" value="{{ Setting::getValue('zakat', 'miskin_coverage_ratio', '1.00') }}" required>
                                <div class="form-text text-muted">প্রকৃত আয় ÷ প্রয়োজন এর চেয়ে কম হলে মিসকিন। (ডিফল্ট: ১.০০)</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">অমুসলিম গ্রহীতা নীতি (Muslim-Only Policy)</label>
                                <select name="zakat__muslim_only_policy" class="form-select">
                                    <option value="1" {{ Setting::getValue('zakat', 'muslim_only_policy', '1') == '1' ? 'selected' : '' }}>সক্রিয় (শুধুমাত্র মুসলিম আবেদনকারী)</option>
                                    <option value="0" {{ Setting::getValue('zakat', 'muslim_only_policy') == '0' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">সাইয়্যিদ / হাশেমী পরিবার নীতি</label>
                                <select name="zakat__exclude_syed_family" class="form-select">
                                    <option value="0" {{ Setting::getValue('zakat', 'exclude_syed_family', '0') == '0' ? 'selected' : '' }}>স্বাভাবিক অটো-মূল্যায়ন</option>
                                    <option value="1" {{ Setting::getValue('zakat', 'exclude_syed_family') == '1' ? 'selected' : '' }}>বিশেষ শরীয়াহ পর্যালোচনা প্রয়োজন</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">খাতপ্রতি ন্যূনতম স্বাধীন Expert Review সংখ্যা</label>
                                <input type="number" min="1" max="10" name="zakat__minimum_expert_reviews" class="form-control" value="{{ Setting::getValue('zakat', 'minimum_expert_reviews', '3') }}" required>
                                <div class="form-text text-muted">এমএল মডেল ট্রেইনিং ডেটাসেট এক্সপোর্টের জন্য ন্যূনতম রিভিউ সংখ্যা।</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Reviewer Disagreement Range (ডিফারেঞ্চ সীমা)</label>
                                <input type="number" min="1" max="100" name="zakat__review_disagreement_range" class="form-control" value="{{ Setting::getValue('zakat', 'review_disagreement_range', '20') }}" required>
                                <div class="form-text text-muted">রিভিউয়ারদের সর্বোচ্চ ও সর্বনিম্ন স্কোরের পার্থক্য এর বেশি হলে ডেটাসেট থেকে বাদ যাবে।</div>
                            </div>

                            <div class="col-12"><hr class="my-2"></div>

                            <div class="col-md-6">
                                <label class="form-label">স্বর্ণের নিসাব (গ্রাম)</label>
                                <input type="number" step="0.01" name="zakat__nisab_gold_grams" class="form-control" value="{{ Setting::getValue('zakat', 'nisab_gold_grams', 87.48) }}" required>
                                <div class="form-text text-muted">সাধারণত ৮৭.৪৮ গ্রাম (৭.৫ ভরি) স্বর্ণ।</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">রৌপ্যের নিসাব (গ্রাম)</label>
                                <input type="number" step="0.01" name="zakat__nisab_silver_grams" class="form-control" value="{{ Setting::getValue('zakat', 'nisab_silver_grams', 612.36) }}" required>
                                <div class="form-text text-muted">সাধারণত ৬১২.৩৬ গ্রাম (৫২.৫ ভরি) রৌপ্য।</div>
                            </div>
                        </div>
                    </div>

                    <!-- AI Assistant Tab -->
                    <div class="tab-pane fade" id="ai" role="tabpanel">
                        <h5 class="text-primary mb-4"><i class="bi bi-robot me-2"></i>এআই অ্যাসিস্ট্যান্ট কনফিগারেশন</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">এআই প্রোভাইডার (Provider)</label>
                                <select name="ai__default_provider" class="form-select">
                                    <option value="ollama" {{ Setting::getValue('ai', 'default_provider', 'ollama') == 'ollama' ? 'selected' : '' }}>Ollama (অফলাইন/লোকাল)</option>
                                    <option value="gemini" {{ Setting::getValue('ai', 'default_provider') == 'gemini' ? 'selected' : '' }}>Google Gemini</option>
                                    <option value="openai" {{ Setting::getValue('ai', 'default_provider') == 'openai' ? 'selected' : '' }}>OpenAI GPT</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ollama এন্ডপয়েন্ট (Endpoint)</label>
                                <input type="url" name="ai__ollama_endpoint" class="form-control" value="{{ Setting::getValue('ai', 'ollama_endpoint', 'http://localhost:11434') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">OpenAI / Gemini API Key</label>
                                <input type="password" name="ai__api_key" class="form-control" value="{{ Setting::getValue('ai', 'api_key', '') }}" placeholder="Enter API Key">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">এআই ভ্যালিডেশন থ্রেশহোল্ড (AI Validation Threshold)</label>
                                <input type="number" step="0.01" max="1" min="0" name="ai__confidence_threshold" class="form-control" value="{{ Setting::getValue('ai', 'confidence_threshold', '0.85') }}">
                                <div class="form-text text-muted">0.0 to 1.0. Minimum confidence required for AI auto-approval.</div>
                            </div>

                            <div class="col-12 mt-4">
                                <h6 class="border-bottom pb-2 text-info"><i class="bi bi-bank2 me-2"></i>BD Gov Social Safety Net / ভাতা API (NID-Based Lookup)</h6>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Allowance Lookup Driver</label>
                                <select name="gov_allowance__driver" class="form-select">
                                    <option value="mock" {{ Setting::getValue('gov_allowance', 'driver', config('gov_allowance.driver', 'mock')) === 'mock' ? 'selected' : '' }}>Mock / Demo Simulator (Academic)</option>
                                    <option value="api" {{ Setting::getValue('gov_allowance', 'driver', config('gov_allowance.driver', 'mock')) === 'api' ? 'selected' : '' }}>Live BD Gov / DSS REST API</option>
                                </select>
                                <div class="form-text text-muted">Switch to Live API when DSS / Gov endpoint is available.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Gov Allowance API Endpoint URL</label>
                                <input type="url" name="gov_allowance__api_url" class="form-control" value="{{ Setting::getValue('gov_allowance', 'api_url', config('gov_allowance.api_url')) }}" placeholder="https://api.dss.gov.bd/v1/allowances/lookup">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Gov API Bearer Key</label>
                                <input type="password" name="gov_allowance__api_key" class="form-control" value="{{ Setting::getValue('gov_allowance', 'api_key', config('gov_allowance.api_key')) }}" placeholder="Optional API token">
                            </div>

                            <div class="col-12 mt-4">
                                <h6 class="border-bottom pb-2 text-primary"><i class="bi bi-person-vcard me-2"></i>Porichoy.gov.bd NID Verification API (Optional)</h6>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label d-block">Enable Porichoy NID API</label>
                                <div class="form-check form-switch pt-2">
                                    <input type="hidden" name="porichoy__enabled" value="0">
                                    <input class="form-check-input" type="checkbox" name="porichoy__enabled" value="1" id="porichoyEnabledSwitch" {{ Setting::getValue('porichoy', 'enabled', config('porichoy.enabled', false)) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="porichoyEnabledSwitch">Optional NID Check</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label d-block">Sandbox Mode</label>
                                <div class="form-check form-switch pt-2">
                                    <input type="hidden" name="porichoy__sandbox" value="0">
                                    <input class="form-check-input" type="checkbox" name="porichoy__sandbox" value="1" id="porichoySandboxSwitch" {{ Setting::getValue('porichoy', 'sandbox', config('porichoy.sandbox', true)) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="porichoySandboxSwitch">Test / Sandbox</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Porichoy API URL</label>
                                <input type="url" name="porichoy__api_url" class="form-control" value="{{ Setting::getValue('porichoy', 'api_url', config('porichoy.api_url')) }}" placeholder="https://api.porichoygov.com/...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Porichoy x-api-key</label>
                                <input type="password" name="porichoy__api_key" class="form-control" value="{{ Setting::getValue('porichoy', 'api_key', config('porichoy.api_key')) }}" placeholder="Optional API Key">
                            </div>
                        </div>
                    </div>

                    <!-- Blockchain Tab -->
                    <div class="tab-pane fade" id="blockchain" role="tabpanel">
                        <h5 class="text-primary mb-4"><i class="bi bi-shuffle me-2"></i>ব্লকচেইন পাবলিক লেজার অ্যাংকরিং (Ethereum)</h5>

                        {{-- Flash results from a test broadcast --}}
                        @if(session('bc_success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill me-1"></i> {{ session('bc_success') }}
                            @if(session('bc_tx'))
                            <div class="mt-2 small"><strong>Tx:</strong> <code>{{ session('bc_tx') }}</code></div>
                            <a href="{{ session('bc_explorer') }}" target="_blank" class="btn btn-sm btn-success mt-2"><i class="bi bi-box-arrow-up-right me-1"></i>View on Etherscan</a>
                            @endif
                        </div>
                        @endif
                        @if(session('bc_error'))
                        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('bc_error') }}</div>
                        @endif

                        {{-- Live network status --}}
                        <div class="card border-0 mb-4" style="background:rgba(var(--czm-primary-rgb),0.04);">
                            <div class="card-body">
                                <h6 class="mb-3"><i class="bi bi-broadcast me-2 text-primary"></i>Live Network Status</h6>
                                @if(($blockchainStatus['ok'] ?? false))
                                <div class="row g-3 small">
                                    <div class="col-6 col-md-3"><div class="text-muted">Chain</div><div class="fw-bold">{{ $blockchainStatus['chain_id'] }} {{ $blockchainStatus['is_sepolia'] ? '(Sepolia ✓)' : '' }}</div></div>
                                    <div class="col-6 col-md-3"><div class="text-muted">Latest Block</div><div class="fw-bold">{{ number_format($blockchainStatus['block']) }}</div></div>
                                    <div class="col-6 col-md-3"><div class="text-muted">Balance</div><div class="fw-bold">{{ $blockchainStatus['balance_eth'] }} ETH</div></div>
                                    <div class="col-6 col-md-3"><div class="text-muted">Tx Nonce</div><div class="fw-bold">{{ $blockchainStatus['nonce'] }}</div></div>
                                    <div class="col-12"><div class="text-muted">Sending</div>
                                        <span class="badge bg-{{ $blockchainStatus['can_send'] ? 'success' : 'secondary' }}">{{ $blockchainStatus['can_send'] ? 'Private key set — ready to broadcast' : 'No private key — read-only' }}</span>
                                        <span class="badge bg-{{ $blockchainStatus['enabled'] ? 'success' : 'warning text-dark' }}">{{ $blockchainStatus['enabled'] ? 'Anchoring ON' : 'Anchoring OFF' }}</span>
                                    </div>
                                </div>
                                @else
                                <div class="text-danger small"><i class="bi bi-x-circle me-1"></i>Cannot reach network: {{ $blockchainStatus['error'] ?? 'unknown error' }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label d-block">ব্লকচেইন ইন্টিগ্রেশন অবস্থা</label>
                                <div class="form-check form-switch pt-2">
                                    <input type="hidden" name="blockchain__enabled" value="0">
                                    <input class="form-check-input bg-secondary border-0" type="checkbox" name="blockchain__enabled" value="1" id="blockchainSwitch" {{ Setting::getValue('blockchain', 'enabled', false) ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="blockchainSwitch">পাবলিক অ্যাংকরিং চালু করুন (donations/disbursements auto-anchor)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ethereum নেটওয়ার্ক</label>
                                <select name="blockchain__network" class="form-select">
                                    <option value="sepolia" {{ Setting::getValue('blockchain', 'network', 'sepolia') == 'sepolia' ? 'selected' : '' }}>Sepolia Testnet</option>
                                    <option value="mainnet" {{ Setting::getValue('blockchain', 'network') == 'mainnet' ? 'selected' : '' }}>Mainnet</option>
                                    <option value="polygon" {{ Setting::getValue('blockchain', 'network') == 'polygon' ? 'selected' : '' }}>Polygon (PoS)</option>
                                    <option value="private" {{ Setting::getValue('blockchain', 'network') == 'private' ? 'selected' : '' }}>Private Hybrid Network</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">অ্যাকাউন্ট অ্যাড্রেস (Public Address)</label>
                                <input type="text" name="blockchain__account" class="form-control font-monospace" value="{{ Setting::getValue('blockchain', 'account', config('blockchain.account')) }}" placeholder="0x...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">প্রাইভেট কী (Private Key) <span class="text-danger">🔒</span></label>
                                <input type="password" name="blockchain__private_key" class="form-control" autocomplete="new-password"
                                    placeholder="{{ Setting::getValue('blockchain', 'private_key') ? '•••••••• (set — leave blank to keep)' : 'Enter Sepolia test private key' }}">
                                <div class="form-text text-muted">MetaMask → Account details → Show private key. Testnet key only. Never shared/committed.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">RPC URL</label>
                                <input type="url" name="blockchain__rpc_url" class="form-control" value="{{ Setting::getValue('blockchain', 'rpc_url', config('blockchain.rpc_url')) }}" placeholder="https://ethereum-sepolia-rpc.publicnode.com">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Chain ID</label>
                                <input type="number" name="blockchain__chain_id" class="form-control" value="{{ Setting::getValue('blockchain', 'chain_id', config('blockchain.chain_id')) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Gas Limit</label>
                                <input type="number" name="blockchain__gas_limit" class="form-control" value="{{ Setting::getValue('blockchain', 'gas_limit', config('blockchain.gas_limit')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Explorer URL</label>
                                <input type="url" name="blockchain__explorer" class="form-control" value="{{ Setting::getValue('blockchain', 'explorer', config('blockchain.explorer')) }}" placeholder="https://sepolia.etherscan.io">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">স্মার্ট কন্ট্রাক্ট অ্যাড্রেস (optional)</label>
                                <input type="text" name="blockchain__contract_address" class="form-control" value="{{ Setting::getValue('blockchain', 'contract_address', '') }}" placeholder="0x...">
                            </div>
                            <div class="col-12">
                                @php $contract = Setting::getValue('blockchain','contract_address', config('blockchain.contract_address')); @endphp
                                @if($contract)
                                <div class="alert alert-success small mb-2"><i class="bi bi-file-earmark-code me-1"></i>ZakatLedger contract deployed: <code>{{ $contract }}</code> — transactions use <code>recordTransaction()</code> (amount, currency, id decodable on Etherscan).</div>
                                @else
                                <div class="alert alert-warning small mb-2"><i class="bi bi-exclamation-triangle me-1"></i>No smart contract deployed yet — transactions will anchor only the record hash. Deploy the contract to record amount/currency/id decodably.</div>
                                @endif
                                <div class="alert alert-light border small mb-2"><i class="bi bi-info-circle me-1"></i>Save settings first (to store the key), then deploy the contract and/or send a test transaction.</div>
                                <button type="submit" class="btn btn-outline-dark me-2" formaction="{{ route('settings.blockchain.deploy') }}" formmethod="POST">
                                    <i class="bi bi-rocket-takeoff me-1"></i>Deploy Contract
                                </button>
                                <button type="submit" class="btn btn-outline-primary" formaction="{{ route('settings.blockchain.test') }}" formmethod="POST">
                                    <i class="bi bi-send-check me-1"></i>Send Test Transaction
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Communication Tab -->
                    <div class="tab-pane fade" id="communication" role="tabpanel">
                        <h5 class="text-primary mb-4"><i class="bi bi-envelope-fill me-2"></i>ইমেইল ও এসএমএস কনফিগারেশন</h5>
                        <div class="row g-4">
                            <div class="col-12"><h6 class="border-bottom pb-2">SMTP ইমেইল সেটিংস</h6></div>
                            <div class="col-md-6">
                                <label class="form-label">SMTP Host</label>
                                <input type="text" name="mail__host" class="form-control" value="{{ Setting::getValue('mail', 'host', 'smtp.mailtrap.io') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SMTP Port</label>
                                <input type="text" name="mail__port" class="form-control" value="{{ Setting::getValue('mail', 'port', '2525') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SMTP Username</label>
                                <input type="text" name="mail__username" class="form-control" value="{{ Setting::getValue('mail', 'username', '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SMTP Password</label>
                                <input type="password" name="mail__password" class="form-control" value="{{ Setting::getValue('mail', 'password', '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Encryption (tls/ssl)</label>
                                <input type="text" name="mail__encryption" class="form-control" value="{{ Setting::getValue('mail', 'encryption', 'tls') }}">
                            </div>
                            
                            <div class="col-12 mt-5"><h6 class="border-bottom pb-2">এসএমএস গেটওয়ে সেটিংস</h6></div>
                            <div class="col-md-6">
                                <label class="form-label">SMS Provider</label>
                                <select name="sms__provider" class="form-select">
                                    <option value="none" {{ Setting::getValue('sms', 'provider', 'none') == 'none' ? 'selected' : '' }}>None (Disabled)</option>
                                    <option value="twilio" {{ Setting::getValue('sms', 'provider') == 'twilio' ? 'selected' : '' }}>Twilio</option>
                                    <option value="sslwireless" {{ Setting::getValue('sms', 'provider') == 'sslwireless' ? 'selected' : '' }}>SSL Wireless (BD)</option>
                                    <option value="bulkbd" {{ Setting::getValue('sms', 'provider') == 'bulkbd' ? 'selected' : '' }}>Bulk SMS BD</option>
                                    <option value="smsbd" {{ Setting::getValue('sms', 'provider') == 'smsbd' ? 'selected' : '' }}>sms.bd Gateway</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">API Key / Auth Token</label>
                                <input type="password" name="sms__api_key" class="form-control" value="{{ Setting::getValue('sms', 'api_key', '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sender ID / From Number</label>
                                <input type="text" name="sms__sender_id" class="form-control" value="{{ Setting::getValue('sms', 'sender_id', '') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Payment Gateways Tab -->
                    <div class="tab-pane fade" id="payment" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5 class="text-primary mb-1"><i class="bi bi-credit-card-fill me-2"></i>পেমেন্ট গেটওয়ে সেটিংস (Payment Gateway Settings)</h5>
                                <p class="text-muted small mb-0">bKash এবং SSLCommerz গেটওয়ের স্যান্ডবক্স ও লাইভ ক্রেডেনশিয়াল সুপার অ্যাডমিন প্যানেল থেকে কনফিগার করুন।</p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-secondary">Global Switch:</span>
                                <div class="form-check form-switch pt-1">
                                    <input type="hidden" name="payment__sandbox_mode" value="0">
                                    <input class="form-check-input bg-warning border-0" type="checkbox" name="payment__sandbox_mode" value="1" id="sandboxSwitch" {{ Setting::getValue('payment', 'sandbox_mode', true) ? 'checked' : '' }}>
                                    <label class="form-check-label text-warning fw-bold small" for="sandboxSwitch"><i class="bi bi-bug me-1"></i> Global Sandbox</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4">
                            <!-- SSLCommerz Gateway Card -->
                            <div class="col-12">
                                <div class="p-3 border rounded-3 bg-light shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-primary px-3 py-2 fs-6">SSLCOMMERZ</span>
                                            <strong class="text-dark">SSLCommerz Hosted Checkout (Cards, MFS, NetBanking)</strong>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input type="hidden" name="payment__ssl_sandbox_mode" value="0">
                                            <input class="form-check-input" type="checkbox" name="payment__ssl_sandbox_mode" value="1" id="sslSandboxSwitch" {{ Setting::getValue('payment', 'ssl_sandbox_mode', Setting::getValue('payment', 'sandbox_mode', true)) ? 'checked' : '' }}>
                                            <label class="form-check-label small fw-semibold text-primary" for="sslSandboxSwitch">Sandbox (Test Mode)</label>
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Store ID <span class="text-danger">*</span></label>
                                            <input type="text" name="payment__ssl_store_id" class="form-control font-monospace" value="{{ Setting::getValue('payment', 'ssl_store_id', 'testbox') }}" placeholder="testbox বা আপনার স্যান্ডবক্স/লাইভ Store ID" required>
                                            <div class="form-text small">স্যান্ডবক্স ডিফল্ট: <code>testbox</code>। আপনার নিজস্ব অ্যাকাউন্ট থাকলে সেই Store ID বসান।</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Store Password <span class="text-danger">*</span></label>
                                            <input type="text" name="payment__ssl_store_password" class="form-control font-monospace" value="{{ Setting::getValue('payment', 'ssl_store_password', 'qwerty') }}" placeholder="qwerty বা আপনার Store Password" required>
                                            <div class="form-text small">স্যান্ডবক্স ডিফল্ট: <code>qwerty</code>।</div>
                                        </div>
                                        <div class="col-12">
                                            <div class="alert alert-info py-2 px-3 small mb-0 d-flex align-items-center justify-content-between">
                                                <span><i class="bi bi-info-circle-fill me-1"></i> নিজের ফ্রি স্যান্ডবক্স অ্যাডমিন ড্যাশবোর্ড ও ট্রানজ্যাকশন হিস্ট্রি পাওয়ার জন্য SSLCommerz-এ রেজিস্ট্রেশন করুন।</span>
                                                <a href="https://developer.sslcommerz.com/registration/" target="_blank" class="btn btn-sm btn-outline-primary fw-bold text-nowrap ms-2"><i class="bi bi-box-arrow-up-right me-1"></i>Get Free Sandbox Account</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- bKash Gateway Card -->
                            <div class="col-12">
                                <div class="p-3 border rounded-3 bg-light shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-danger px-3 py-2 fs-6">bKash</span>
                                            <strong class="text-dark">bKash Direct Tokenized Checkout</strong>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input type="hidden" name="payment__bkash_sandbox_mode" value="0">
                                            <input class="form-check-input" type="checkbox" name="payment__bkash_sandbox_mode" value="1" id="bkashSandboxSwitch" {{ Setting::getValue('payment', 'bkash_sandbox_mode', Setting::getValue('payment', 'sandbox_mode', true)) ? 'checked' : '' }}>
                                            <label class="form-check-label small fw-semibold text-danger" for="bkashSandboxSwitch">Sandbox (Test Mode)</label>
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Username</label>
                                            <input type="text" name="payment__bkash_username" class="form-control font-monospace" value="{{ Setting::getValue('payment', 'bkash_username', config('bkash.username', '01770618567')) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Password</label>
                                            <input type="text" name="payment__bkash_password" class="form-control font-monospace" value="{{ Setting::getValue('payment', 'bkash_password', config('bkash.password', '')) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">App Key</label>
                                            <input type="text" name="payment__bkash_app_key" class="form-control font-monospace" value="{{ Setting::getValue('payment', 'bkash_app_key', config('bkash.app_key', '')) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">App Secret</label>
                                            <input type="text" name="payment__bkash_app_secret" class="form-control font-monospace" value="{{ Setting::getValue('payment', 'bkash_app_secret', config('bkash.app_secret', '')) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Public Portal Tab -->
                    <div class="tab-pane fade" id="public" role="tabpanel">
                        <h5 class="text-primary mb-4"><i class="bi bi-globe me-2"></i>পাবলিক ওয়েবসাইট কাস্টমাইজেশন</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">ওয়েবসাইটের শিরোনাম (বাংলা)</label>
                                <input type="text" name="public__site_title_bn" class="form-control" value="{{ Setting::getValue('public', 'site_title_bn', 'কেন্দ্রীয় যাকাত ব্যবস্থাপনা প্ল্যাটফর্ম') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ওয়েবসাইটের শিরোনাম (ইংরেজি)</label>
                                <input type="text" name="public__site_title" class="form-control" value="{{ Setting::getValue('public', 'site_title', 'Central Zakat Management Platform') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">হিরো শিরোনাম (বাংলা)</label>
                                <input type="text" name="public__hero_title_bn" class="form-control" value="{{ Setting::getValue('public', 'hero_title_bn', 'কেন্দ্রীয় যাকাত ব্যবস্থাপনা প্ল্যাটফর্ম') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">হিরো শিরোনাম (ইংরেজি)</label>
                                <input type="text" name="public__hero_title" class="form-control" value="{{ Setting::getValue('public', 'hero_title', 'Central Zakat Management Platform') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">হিরো উপ-শিরোনাম (বাংলা)</label>
                                <textarea name="public__hero_subtitle_bn" rows="2" class="form-control" required>{{ Setting::getValue('public', 'hero_subtitle_bn', 'ডিজিটাল শরীয়াহ্ পালন, এআই যাচাইকরণ ও ব্লকচেইন স্বচ্ছতার সাথে যাকাত সংগ্রহ ও বিতরণ।') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">হিরো উপ-শিরোনাম (ইংরেজি)</label>
                                <textarea name="public__hero_subtitle" rows="2" class="form-control" required>{{ Setting::getValue('public', 'hero_subtitle', 'Digital Shariah compliance, automated AI screening, and blockchain immutability for transparent Zakat collection and distribution.') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">আমাদের সম্পর্কে বর্ণনা (বাংলা)</label>
                                <textarea name="public__about_zakat_bn" rows="4" class="form-control" required>{{ Setting::getValue('public', 'about_zakat_bn', 'কেন্দ্রীয় যাকাত ব্যবস্থাপনা প্ল্যাটফর্ম বাংলাদেশের প্রতিটি ধর্মপ্রাণ মুসলমানকে শরীয়াহ্ সম্মত উপায়ে যাকাত হিসাব, প্রদান ও বিতরণ করার নিরাপত্তা নিশ্চিত করে। আমরা যাকাতদাতাদের এবং প্রকৃত হকদারদের মধ্যে একটি স্বচ্ছ, নিরাপদ ও সুরক্ষিত প্রযুক্তিগত সেতু গঠন করি।') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">আমাদের সম্পর্কে বর্ণনা (ইংরেজি)</label>
                                <textarea name="public__about_zakat" rows="4" class="form-control" required>{{ Setting::getValue('public', 'about_zakat', 'The Central Zakat Management Platform guarantees secure, transparent, and Shariah-compliant Zakat calculation, collection, and payout processing for citizens. We form an immutable cryptographic bridge between generous donors and deserving beneficiaries.') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">শরীয়াহ্ বোর্ড নোটিশ (বাংলা)</label>
                                <textarea name="public__shariah_fatwa_bn" rows="3" class="form-control" required>{{ Setting::getValue('public', 'shariah_fatwa_bn', 'যাকাত ইসলামের একটি রুকন। যাকাত সঠিক খাতে পৌঁছানো ও বন্টন প্রক্রিয়া স্বচ্ছ রাখা যাকাতদাতার অন্যতম দায়িত্ব। এই ডিজিটাল প্ল্যাটফর্মের সকল মডিউল আমাদের সম্মানিত শরীয়াহ্ উপদেষ্টা প্যানেল দ্বারা পরীক্ষিত ও অনুমোদিত।') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">শরীয়াহ্ বোর্ড নোটিশ (ইংরেজি)</label>
                                <textarea name="public__shariah_fatwa" rows="3" class="form-control" required>{{ Setting::getValue('public', 'shariah_fatwa', 'Zakat is an obligatory pillar of Islam. Ensuring it reaches valid categories transparently is a core duty of every Zakat donor. All platform components and ledgers are fully verified and approved by our advisory panel.') }}</textarea>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
            <!-- Submit Button Footer -->
            <div class="card-footer d-flex justify-content-end py-3 px-4 border-top">
                <button type="submit" class="btn btn-czm-primary px-4 py-2"><i class="bi bi-save me-2"></i>সেটিংস সংরক্ষণ করুন</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    #settingsTabs .nav-link {
        border-radius: 0;
        background-color: transparent !important;
        transition: all 0.2s ease-in-out;
        color: var(--czm-text-secondary);
    }
    #settingsTabs .nav-link.active {
        border-bottom: 3px solid var(--czm-primary) !important;
        font-weight: 600;
        color: var(--czm-primary) !important;
        background-color: rgba(var(--czm-primary-rgb), 0.05) !important;
    }
    #settingsTabs .nav-link:hover:not(.active) {
        background-color: rgba(var(--czm-primary-rgb), 0.02) !important;
        color: var(--czm-text-primary);
    }
</style>
@endpush
