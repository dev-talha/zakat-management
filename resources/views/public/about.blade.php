@extends('layouts.public')

@section('title', 'About Us | আমাদের সম্পর্কে — CZM Bangladesh')
@section('meta_description', 'Learn about the Central Zakat Management platform — our mission, Shariah Advisory Board, and impact across Bangladesh.')

@push('styles')
<style>
    /* ── Hero ── */
    .about-hero {
        background: linear-gradient(135deg, #0a4f2e 0%, #065f46 50%, #0d6e3f 100%);
        padding: 100px 0 80px;
        position: relative;
        overflow: hidden;
        color: white;
    }
    .about-hero::before {
        content: '';
        position: absolute;
        top: -120px; right: -120px;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        pointer-events: none;
    }
    .about-hero::after {
        content: '';
        position: absolute;
        bottom: -80px; left: -80px;
        width: 350px; height: 350px;
        background: radial-gradient(circle, rgba(240,165,0,0.08) 0%, transparent 70%);
        pointer-events: none;
    }
    .about-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.25);
        color: rgba(255,255,255,0.9);
        font-size: 0.82rem; font-weight: 600;
        padding: 6px 18px; border-radius: 100px;
        margin-bottom: 24px;
        backdrop-filter: blur(10px);
    }
    .about-hero h1 {
        font-size: clamp(2.2rem, 5vw, 3.6rem);
        font-weight: 900; line-height: 1.15;
        margin-bottom: 20px; color: white;
    }
    .about-hero h1 span {
        background: linear-gradient(90deg, #fbbf24, #f0a500);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .about-hero p { color: rgba(255,255,255,0.75); font-size: 1.05rem; max-width: 560px; line-height: 1.75; }
    .hero-stat-pill {
        display: inline-flex; align-items: center; gap: 10px;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 50px; padding: 10px 20px;
        color: white;
    }
    .hero-stat-pill strong { font-size: 1.4rem; font-weight: 800; color: #fbbf24; }
    .hero-stat-pill span { font-size: 0.82rem; opacity: 0.8; }

    /* ── Mission ── */
    .mission-section { padding: 96px 0; background: #f8faf9; }
    .mission-card {
        background: white; border-radius: 20px; padding: 40px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        height: 100%;
        transition: all 0.3s ease;
        position: relative; overflow: hidden;
    }
    .mission-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 4px;
        border-radius: 20px 20px 0 0;
    }
    .mission-card:hover { transform: translateY(-4px); box-shadow: 0 12px 48px rgba(0,0,0,0.1); }
    .mission-icon {
        width: 64px; height: 64px; border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.7rem; margin-bottom: 20px;
    }
    .mission-card h3 { font-size: 1.2rem; font-weight: 800; color: #111827; margin-bottom: 12px; }
    .mission-card p { font-size: 0.9rem; color: #6b7280; line-height: 1.75; margin: 0; }
    .card-green::before { background: linear-gradient(90deg, #10b981, #059669); }
    .card-blue::before  { background: linear-gradient(90deg, #3b82f6, #1d4ed8); }
    .card-amber::before { background: linear-gradient(90deg, #f59e0b, #d97706); }

    /* ── Values ── */
    .values-section { padding: 96px 0; background: white; }
    .value-item {
        display: flex; gap: 20px; align-items: flex-start;
        padding: 28px; border-radius: 16px; border: 1px solid #f3f4f6;
        transition: all 0.3s ease; background: white;
    }
    .value-item:hover { background: #f8faf9; border-color: #e5e7eb; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    .value-icon {
        width: 52px; height: 52px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem; flex-shrink: 0;
    }
    .value-item h5 { font-size: 1rem; font-weight: 700; color: #111827; margin-bottom: 6px; }
    .value-item p  { font-size: 0.875rem; color: #6b7280; line-height: 1.65; margin: 0; }

    /* ── Timeline ── */
    .timeline-section { padding: 96px 0; background: #f8faf9; }
    .timeline { position: relative; max-width: 760px; margin: 0 auto; }
    .timeline::before {
        content: '';
        position: absolute; left: 50%; top: 0; bottom: 0;
        width: 2px; background: linear-gradient(to bottom, #10b981, #059669);
        transform: translateX(-50%);
    }
    .timeline-item {
        display: flex; gap: 40px; margin-bottom: 48px; position: relative;
    }
    .timeline-item.right { flex-direction: row-reverse; }
    .timeline-content {
        flex: 1; background: white; border-radius: 16px; padding: 28px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    .timeline-content:hover { box-shadow: 0 8px 32px rgba(0,0,0,0.08); transform: translateY(-2px); }
    .timeline-dot {
        position: absolute; left: 50%; top: 28px;
        transform: translateX(-50%);
        width: 48px; height: 48px; border-radius: 50%;
        background: linear-gradient(135deg, #0d6e3f, #10b981);
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(13,110,63,0.25);
        display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 800; font-size: 0.9rem;
        z-index: 2;
    }
    .timeline-year { font-size: 0.78rem; font-weight: 700; color: #10b981; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 6px; }
    .timeline-content h5 { font-size: 1rem; font-weight: 700; color: #111827; margin-bottom: 6px; }
    .timeline-content p  { font-size: 0.875rem; color: #6b7280; line-height: 1.65; margin: 0; }
    .timeline-spacer { flex: 1; }

    /* ── Shariah Board ── */
    .board-section { padding: 96px 0; background: white; }
    .board-header {
        background: linear-gradient(135deg, #0d6e3f, #065f46);
        border-radius: 24px; padding: 60px 40px;
        color: white; text-align: center; position: relative; overflow: hidden; margin-bottom: 48px;
    }
    .board-header::before {
        content: '';
        position: absolute; top: -60px; right: -60px;
        width: 200px; height: 200px;
        background: rgba(255,255,255,0.04); border-radius: 50%;
    }
    .board-header h2 { font-size: clamp(1.6rem,3vw,2.4rem); font-weight: 800; margin-bottom: 12px; }
    .board-header p  { color: rgba(255,255,255,0.7); font-size: 1rem; max-width: 560px; margin: 0 auto; }
    .board-member {
        background: #f8faf9; border: 1px solid #e5e7eb;
        border-radius: 20px; padding: 28px 24px; text-align: center;
        transition: all 0.3s;
    }
    .board-member:hover { background: white; box-shadow: 0 8px 32px rgba(0,0,0,0.08); transform: translateY(-4px); }
    .board-avatar {
        width: 72px; height: 72px; border-radius: 50%;
        background: linear-gradient(135deg, #0d6e3f, #10b981);
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.5rem; font-weight: 700;
        margin: 0 auto 16px;
        box-shadow: 0 4px 16px rgba(13,110,63,0.2);
    }
    .board-member h5 { font-size: 1rem; font-weight: 700; color: #111827; margin-bottom: 4px; }
    .board-member .role { font-size: 0.8rem; color: #10b981; font-weight: 600; margin-bottom: 8px; }
    .board-member p   { font-size: 0.8rem; color: #6b7280; line-height: 1.65; margin: 0; }

    /* ── Partners ── */
    .partners-section { padding: 80px 0; background: #f8faf9; }
    .partner-logo {
        background: white; border: 1px solid #e5e7eb;
        border-radius: 16px; padding: 24px 32px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; color: #6b7280; font-size: 0.9rem;
        min-height: 80px; transition: all 0.3s;
        text-align: center;
    }
    .partner-logo:hover { border-color: #10b981; color: #0d6e3f; box-shadow: 0 4px 20px rgba(13,110,63,0.08); }

    /* ── CTA ── */
    .about-cta {
        background: linear-gradient(135deg, #1a1a2e 0%, #0d6e3f 100%);
        padding: 96px 0; text-align: center;
    }
    .about-cta h2 { color: white; font-size: clamp(1.8rem,3.5vw,2.8rem); font-weight: 800; margin-bottom: 16px; }
    .about-cta p  { color: rgba(255,255,255,0.7); font-size: 1rem; max-width: 480px; margin: 0 auto 36px; }

    /* ── Responsive ── */
    @media (max-width: 768px) {
        .timeline::before { left: 24px; }
        .timeline-item, .timeline-item.right { flex-direction: column; padding-left: 60px; }
        .timeline-dot { left: 24px; }
        .timeline-spacer { display: none; }
    }
</style>
@endpush

@section('content')

{{-- ── HERO ── --}}
<section class="about-hero">
    <div class="container" style="position:relative;z-index:2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="about-badge"><i class="bi bi-info-circle-fill"></i> <span data-en="About CZM Bangladesh" data-bn="CZM Bangladesh সম্পর্কে">About CZM Bangladesh</span></div>
                <h1 data-html-en="Transparent Zakat.<br><span>Transformative Impact.</span>" data-html-bn="স্বচ্ছ যাকাত।<br><span>টেকসই পরিবর্তন।</span>">Transparent Zakat.<br><span>Transformative Impact.</span></h1>
                <p data-en="We are Bangladesh's premier Shariah-compliant, technology-driven Zakat management platform — ensuring every Taka reaches its rightful recipient with complete accountability." data-bn="আমরা বাংলাদেশের অন্যতম শরীয়াহসম্মত ও প্রযুক্তিনির্ভর যাকাত ব্যবস্থাপনা প্ল্যাটফর্ম — যেখানে সম্পূর্ণ জবাবদিহিতার সাথে প্রতিটি টাকা প্রকৃত হকদারের কাছে পৌঁছে দেওয়া হয়।">We are Bangladesh's premier Shariah-compliant, technology-driven Zakat management platform — ensuring every Taka reaches its rightful recipient with complete accountability.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <div class="hero-stat-pill"><strong>2020</strong><span data-en="Founded" data-bn="প্রতিষ্ঠিত">Founded</span></div>
                    <div class="hero-stat-pill"><strong>64</strong><span data-en="Districts" data-bn="জেলা">Districts</span></div>
                    <div class="hero-stat-pill"><strong data-en="৳12 Crore+" data-bn="৳১২ কোটি+">৳12 Crore+</strong><span data-en="Distributed" data-bn="বিতরণকৃত">Distributed</span></div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div style="width:320px;height:320px;border-radius:50%;background:rgba(255,255,255,0.05);border:2px solid rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;position:relative;">
                    <img src="https://cdn-icons-png.flaticon.com/512/5690/5690021.png" alt="CZM Logo" style="height:140px; filter:brightness(0) invert(1);">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── MISSION / VISION / VALUES ── --}}
<section class="mission-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge"><i class="bi bi-bullseye"></i> <span data-en="Our Foundation" data-bn="আমাদের ভিত্তি">Our Foundation</span></div>
            <h2 class="section-title" data-en="What Drives Us" data-bn="আমাদের লক্ষ্য ও উদ্দেশ্য">What Drives Us</h2>
            <p class="section-subtitle mx-auto" data-en="Our platform is built on three uncompromising pillars that guide every decision we make." data-bn="আমাদের প্ল্যাটফর্ম তিনটি আপসহীন স্তম্ভের উপর প্রতিষ্ঠিত, যা আমাদের প্রতিটি সিদ্ধান্তকে পরিচালিত করে।">Our platform is built on three uncompromising pillars that guide every decision we make.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="mission-card card-green">
                    <div class="mission-icon" style="background:#f0fdf4;color:#10b981;">
                        <i class="bi bi-crosshair2"></i>
                    </div>
                    <h3 data-en="Our Mission" data-bn="আমাদের মিশন">Our Mission</h3>
                    <p data-en="To create a seamless, transparent, and Shariah-compliant bridge between Zakat givers and the deserving poor across all 64 districts of Bangladesh — eliminating inefficiency, fraud, and intermediary leakage." data-bn="বাংলাদেশের ৬৪টি জেলায় যাকাতদাতা ও প্রকৃত অভাবীদের মধ্যে একটি সহজ, স্বচ্ছ ও শরীয়াহসম্মত সেতুবন্ধন তৈরি করা — যাতে কোনো অপচয় বা মধ্যস্বত্বভোগী না থাকে।">To create a seamless, transparent, and Shariah-compliant bridge between Zakat givers and the deserving poor across all 64 districts of Bangladesh — eliminating inefficiency, fraud, and intermediary leakage.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mission-card card-blue">
                    <div class="mission-icon" style="background:#eff6ff;color:#3b82f6;">
                        <i class="bi bi-eye-fill"></i>
                    </div>
                    <h3 data-en="Our Vision" data-bn="আমাদের ভিশন">Our Vision</h3>
                    <p data-en="A Bangladesh where no eligible Muslim remains deprived of Zakat, where the institution of Zakat is fully digitized, and where every donor has complete visibility into the impact of their generosity." data-bn="এমন একটি বাংলাদেশ গড়া যেখানে কোনো হকদার মুসলিম যাকাত থেকে বঞ্চিত হবেন না এবং প্রতিটি দাতা তার অনুদানের পূর্ণ প্রভাব দেখতে পাবেন।">A Bangladesh where no eligible Muslim remains deprived of Zakat, where the institution of Zakat is fully digitized, and where every donor has complete visibility into the impact of their generosity.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mission-card card-amber">
                    <div class="mission-icon" style="background:#fffbeb;color:#f59e0b;">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                    <h3 data-en="Our Promise" data-bn="আমাদের অঙ্গীকার">Our Promise</h3>
                    <p data-en="100% of every Taka you donate reaches its intended beneficiary. Our administrative costs are covered by government grants and institutional funding — never from your Zakat contributions." data-bn="আপনার প্রদত্ত যাকাতের শতভাগ অর্থ প্রকৃত উপকারভোগীর কাছে পৌঁছায়। আমাদের প্রশাসনিক ব্যয় যাকাতের তহবিল থেকে নয়, আলাদা প্রাতিষ্ঠানিক অনুদান থেকে নির্বাহ করা হয়।">100% of every Taka you donate reaches its intended beneficiary. Our administrative costs are covered by government grants and institutional funding — never from your Zakat contributions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── CORE VALUES ── --}}
<section class="values-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-4">
                <div class="section-badge"><i class="bi bi-star-fill"></i> <span data-en="Core Values" data-bn="মূল্যবোধ">Core Values</span></div>
                <h2 class="section-title" data-en="Principles We Live By" data-bn="যে নীতিমালা আমরা অনুসরণ করি">Principles We Live By</h2>
                <p class="section-subtitle" data-en="Every feature of our platform is built to honour these six values." data-bn="আমাদের প্ল্যাটফর্মের প্রতিটি ফিচার এই ছয়টি মূল্যবোধ রক্ষার জন্য তৈরি।">Every feature of our platform is built to honour these six values.</p>
            </div>
            <div class="col-lg-8">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="value-item">
                            <div class="value-icon" style="background:#f0fdf4;color:#10b981;"><i class="bi bi-shield-fill-check"></i></div>
                            <div>
                                <h5 data-en="Shariah Compliance" data-bn="শরীয়াহ অনুশাসন">Shariah Compliance</h5>
                                <p data-en="Every process validated by our board of qualified Islamic scholars." data-bn="প্রতিটি প্রক্রিয়া যোগ্য ইসলামী স্কলারদের বোর্ড দ্বারা যাচাইকৃত।">Every process validated by our board of qualified Islamic scholars.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="value-item">
                            <div class="value-icon" style="background:#eff6ff;color:#3b82f6;"><i class="bi bi-eye-fill"></i></div>
                            <div>
                                <h5 data-en="Full Transparency" data-bn="পূর্ণ স্বচ্ছতা">Full Transparency</h5>
                                <p data-en="Every transaction is traceable and publicly auditable on our platform." data-bn="প্রতিটি লেনদেন ট্র্যাকযোগ্য এবং সর্বসাধারণের জন্য অডিটযোগ্য।">Every transaction is traceable and publicly auditable on our platform.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="value-item">
                            <div class="value-icon" style="background:#fffbeb;color:#f59e0b;"><i class="bi bi-robot"></i></div>
                            <div>
                                <h5 data-en="Tech-Driven" data-bn="প্রযুক্তিনির্ভর">Tech-Driven</h5>
                                <p data-en="AI-assisted beneficiary screening reduces fraud and speeds up aid delivery." data-bn="AI-সহায়তায় স্ক্রীনিং প্রতারণা কমায় এবং দ্রুত সহায়তা পৌঁছে দেয়।">AI-assisted beneficiary screening reduces fraud and speeds up aid delivery.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="value-item">
                            <div class="value-icon" style="background:#f5f3ff;color:#8b5cf6;"><i class="bi bi-people-fill"></i></div>
                            <div>
                                <h5 data-en="Community First" data-bn="সামাজিক অংশগ্রহণ">Community First</h5>
                                <p data-en="1,200+ volunteers across Bangladesh form our grassroots verification network." data-bn="সারা দেশে ১,২০০+ স্বেচ্ছাসেবক ও ইমাম মাঠপর্যায়ে যাচাইয়ে যুক্ত।">1,200+ volunteers across Bangladesh form our grassroots verification network.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="value-item">
                            <div class="value-icon" style="background:#fdf2f8;color:#ec4899;"><i class="bi bi-lock-fill"></i></div>
                            <div>
                                <h5 data-en="Privacy & Security" data-bn="গোপনীয়তা ও নিরাপত্তা">Privacy & Security</h5>
                                <p data-en="Bank-grade encryption protects all donor and beneficiary data." data-bn="উন্নত এনক্রিপশন দাতা ও উপকারভোগীদের সব তথ্য সুরক্ষিত রাখে।">Bank-grade encryption protects all donor and beneficiary data.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="value-item">
                            <div class="value-icon" style="background:#f0fdf4;color:#10b981;"><i class="bi bi-graph-up-arrow"></i></div>
                            <div>
                                <h5 data-en="Measurable Impact" data-bn="পরিমাপযোগ্য প্রভাব">Measurable Impact</h5>
                                <p data-en="Real-time dashboards show exactly how donations are making a difference." data-bn="রিয়েল-টাইম ড্যাশবোর্ডে অনুদানের প্রকৃত প্রভাব সরাসরি দেখা যায়।">Real-time dashboards show exactly how donations are making a difference.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── TIMELINE ── --}}
<section class="timeline-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge"><i class="bi bi-clock-history"></i> <span data-en="Our Journey" data-bn="আমাদের পথচলা">Our Journey</span></div>
            <h2 class="section-title" data-en="How We Grew" data-bn="আমাদের অগ্রযাত্রা">How We Grew</h2>
            <p class="section-subtitle mx-auto" data-en="From a pilot project in Dhaka to a nationwide platform serving all 64 districts." data-bn="ঢাকায় একটি পাইলট প্রকল্প থেকে শুরু করে দেশের ৬৪টি জেলায় বিস্তৃত প্ল্যাটফর্ম।">From a pilot project in Dhaka to a nationwide platform serving all 64 districts.</p>
        </div>
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">2020</div>
                    <h5 data-en="Platform Founded" data-bn="প্ল্যাটফর্মের যাত্রা শুরু">Platform Founded</h5>
                    <p data-en="CZM Bangladesh was established as a pilot in Dhaka with 5 partner mosques and 120 initial donors, collecting ৳18 lakh in Zakat in the first Ramadan season." data-bn="৫টি মসজিদ ও ১২০ জন দাতাকে নিয়ে ঢাকায় পাইলট হিসেবে যাত্রা শুরু এবং প্রথম রমজানে ১৮ লক্ষ টাকা যাকাত সংগ্রহ।">CZM Bangladesh was established as a pilot in Dhaka with 5 partner mosques and 120 initial donors, collecting ৳18 lakh in Zakat in the first Ramadan season.</p>
                </div>
                <div class="timeline-dot">20</div>
                <div class="timeline-spacer"></div>
            </div>
            <div class="timeline-item right">
                <div class="timeline-spacer"></div>
                <div class="timeline-dot">21</div>
                <div class="timeline-content">
                    <div class="timeline-year">2021</div>
                    <h5 data-en="Shariah Board Established" data-bn="শরীয়াহ বোর্ড গঠন">Shariah Board Established</h5>
                    <p data-en="A formal Shariah Advisory Board of 7 qualified scholars was constituted, issuing our first Fatwa certifying the platform's processes as fully compliant with Hanafi fiqh." data-bn="৭ জন বিজ্ঞ আলেম নিয়ে শরীয়াহ উপদেষ্টা বোর্ড গঠন এবং হানাফি ফিকহ অনুযায়ী পূর্ণ শরীয়াহ সনদ প্রদান।">A formal Shariah Advisory Board of 7 qualified scholars was constituted, issuing our first Fatwa certifying the platform's processes as fully compliant with Hanafi fiqh.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">2022</div>
                    <h5 data-en="National Expansion" data-bn="দেশব্যাপী সম্প্রসারণ">National Expansion</h5>
                    <p data-en="Expanded to all 8 divisions, onboarding 340 partner organizations and launching the volunteer program with 800 field workers covering rural beneficiary verification." data-bn="৮টি বিভাগে কার্যক্রম বিস্তার, ৩৪০টি পার্টনার প্রতিষ্ঠান এবং ৮০০ স্বেচ্ছাসেবক যুক্ত হয়।">Expanded to all 8 divisions, onboarding 340 partner organizations and launching the volunteer program with 800 field workers covering rural beneficiary verification.</p>
                </div>
                <div class="timeline-dot">22</div>
                <div class="timeline-spacer"></div>
            </div>
            <div class="timeline-item right">
                <div class="timeline-spacer"></div>
                <div class="timeline-dot">23</div>
                <div class="timeline-content">
                    <div class="timeline-year">2023</div>
                    <h5 data-en="AI Screening Launched" data-bn="AI স্ক্রীনিং চালু">AI Screening Launched</h5>
                    <p data-en="Deployed machine-learning models for beneficiary eligibility scoring, reducing fraudulent applications by 94% and cutting average verification time from 7 days to 24 hours." data-bn="দারিদ্র্য অগ্রাধিকার স্কোরিংয়ের জন্য মেশিন লার্নিং মডেল চালু, যা যাচাইয়ের সময় ৭ দিন থেকে ২৪ ঘণ্টায় কমিয়ে আনে।">Deployed machine-learning models for beneficiary eligibility scoring, reducing fraudulent applications by 94% and cutting average verification time from 7 days to 24 hours.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">2024</div>
                    <h5 data-en="৳12 Crore Milestone" data-bn="৳১২ কোটি বিতরণের মাইলফলক">৳12 Crore Milestone</h5>
                    <p data-en="Surpassed ৳12 crore in cumulative Zakat distributed, serving 185,000+ beneficiaries and registering 24,000+ active donors — a 400% growth from launch." data-bn="১২ কোটি টাকার বেশি যাকাত বিতরণ, ১,৮৫,০০০+ উপকারভোগী ও ২৪,০০০+ সক্রিয় দাতা যুক্ত হন।">Surpassed ৳12 crore in cumulative Zakat distributed, serving 185,000+ beneficiaries and registering 24,000+ active donors — a 400% growth from launch.</p>
                </div>
                <div class="timeline-dot">24</div>
                <div class="timeline-spacer"></div>
            </div>
            <div class="timeline-item right">
                <div class="timeline-spacer"></div>
                <div class="timeline-dot">25</div>
                <div class="timeline-content">
                    <div class="timeline-year" data-en="2025 – Present" data-bn="২০২৫ – বর্তমান">2025 – Present</div>
                    <h5 data-en="Blockchain Anchoring" data-bn="ব্লকচেইন অ্যাঙ্করিং">Blockchain Anchoring</h5>
                    <p data-en="All disbursement records are now cryptographically anchored to an immutable ledger, providing the highest standard of audit trail for donors and regulators alike." data-bn="সব বিতরণের রেকর্ড ক্রিপ্টোগ্রাফিক হ্যাশের মাধ্যমে অপরিবর্তনীয় লেজারে সংরক্ষণ শুরু হয়েছে।">All disbursement records are now cryptographically anchored to an immutable ledger, providing the highest standard of audit trail for donors and regulators alike.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── SHARIAH ADVISORY BOARD ── --}}
<section class="board-section">
    <div class="container">
        <div class="board-header">
            <div style="font-size:3rem;margin-bottom:16px;">☪️</div>
            <h2 data-en="Our Shariah Advisory Board" data-bn="আমাদের শরীয়াহ উপদেষ্টা বোর্ড">Our Shariah Advisory Board</h2>
            <p data-en="A panel of distinguished Islamic scholars who certify our processes, review every disbursement policy, and ensure CZM Bangladesh operates in full accordance with classical Islamic jurisprudence." data-bn="দেশের বরেণ্য ইসলামী স্কলারদের সমন্বয়ে গঠিত প্যানেল, যাঁরা প্রতিটি নীতিমালা পর্যালোচনা করে পূর্ণ শরীয়াহসম্মত কার্যক্রম নিশ্চিত করেন।">A panel of distinguished Islamic scholars who certify our processes, review every disbursement policy, and ensure CZM Bangladesh operates in full accordance with classical Islamic jurisprudence.</p>
        </div>
        <div class="row g-4">
            <div class="col-sm-6 col-lg-3">
                <div class="board-member">
                    <div class="board-avatar">MA</div>
                    <h5 data-en="Mufti Abdullah Al-Hasan" data-bn="মুফতি আব্দুল্লাহ আল-হাসান">Mufti Abdullah Al-Hasan</h5>
                    <div class="role" data-en="Chairman, Shariah Board" data-bn="চেয়ারম্যান, শরীয়াহ বোর্ড">Chairman, Shariah Board</div>
                    <p data-en="PhD in Islamic Jurisprudence, Al-Azhar University. 30+ years in Fiqh al-Zakat research." data-bn="আল-আজহার বিশ্ববিদ্যালয় থেকে ইসলামী আইনশাস্ত্রে পিএইচডি। যাকাত গবেষণায় ৩০+ বছরের অভিজ্ঞতা।">PhD in Islamic Jurisprudence, Al-Azhar University. 30+ years in Fiqh al-Zakat research.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="board-member">
                    <div class="board-avatar" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);">MR</div>
                    <h5 data-en="Sheikh Mohammad Rashid" data-bn="শায়খ মোহাম্মদ রশিদ">Sheikh Mohammad Rashid</h5>
                    <div class="role" data-en="Hanafi Fiqh Specialist" data-bn="হানাফি ফিকহ বিশেষজ্ঞ">Hanafi Fiqh Specialist</div>
                    <p data-en="Principal, Jamia Islamia Dhaka. Expert in contemporary Zakat computation methodologies." data-bn="প্রিন্সিপাল, জামিয়া ইসলামিয়া ঢাকা। সমসাময়িক যাকাত হিসাব পদ্ধতি বিশেষজ্ঞ।">Principal, Jamia Islamia Dhaka. Expert in contemporary Zakat computation methodologies.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="board-member">
                    <div class="board-avatar" style="background:linear-gradient(135deg,#f59e0b,#d97706);">FI</div>
                    <h5 data-en="Dr. Farida Islam" data-bn="ড. ফরিদা ইসলাম">Dr. Farida Islam</h5>
                    <div class="role" data-en="Women's Zakat Rights" data-bn="নারী ও পারিবারিক যাকাত বিশেষজ্ঞ">Women's Zakat Rights</div>
                    <p data-en="Associate Professor, Islamic Studies, Dhaka University. Expert in female-headed household Zakat eligibility." data-bn="সহযোগী অধ্যাপক, ইসলামিক স্টাডিজ, ঢাকা বিশ্ববিদ্যালয়।">Associate Professor, Islamic Studies, Dhaka University. Expert in female-headed household Zakat eligibility.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="board-member">
                    <div class="board-avatar" style="background:linear-gradient(135deg,#8b5cf6,#6d28d9);">SK</div>
                    <h5 data-en="Mawlana Sulaiman Khan" data-bn="মাওলানা সুলাইমান খান">Mawlana Sulaiman Khan</h5>
                    <div class="role" data-en="Digital Finance Halal Audit" data-bn="ডিজিটাল ফাইন্যান্স হালাল অডিট">Digital Finance Halal Audit</div>
                    <p data-en="Certified Islamic Finance Advisor. Specialist in halal digital payment systems and blockchain Zakat distribution." data-bn="সার্টিফায়েড ইসলামিক ফাইন্যান্স অ্যাডভাইজার ও ডিজিটাল পেমেন্ট অডিট বিশেষজ্ঞ।">Certified Islamic Finance Advisor. Specialist in halal digital payment systems and blockchain Zakat distribution.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── PARTNERS ── --}}
<section class="partners-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge"><i class="bi bi-building-fill"></i> <span data-en="Partners & Affiliations" data-bn="পার্টনার ও সহযোগী প্রতিষ্ঠান">Partners & Affiliations</span></div>
            <h2 class="section-title" data-en="Who We Work With" data-bn="যাঁদের সাথে আমরা কাজ করি">Who We Work With</h2>
        </div>
        <div class="row g-4">
            @foreach([
                'Islamic Foundation Bangladesh',
                'Bangladesh Bank — Payment Division',
                'BRAC Microfinance Division',
                'Islami Bank Bangladesh Limited',
                'Ministry of Religious Affairs',
                'Bangladesh NGO Bureau',
                'Grameen Bank Social Enterprise',
                'Al-Arafah Islami Bank'
            ] as $partner)
            <div class="col-6 col-md-3">
                <div class="partner-logo">{{ $partner }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── CTA ── --}}
<section class="about-cta">
    <div class="container" style="position:relative;z-index:2;">
        <div class="section-badge" style="background:rgba(255,255,255,0.1);color:rgba(255,255,255,0.85);margin-bottom:24px;">
            <i class="bi bi-stars"></i> <span data-en="Join the Movement" data-bn="আমাদের সাথে যুক্ত হোন">Join the Movement</span>
        </div>
        <h2 data-en="Be Part of Something Greater" data-bn="একটি মহৎ উদ্যোগের অংশ হোন">Be Part of Something Greater</h2>
        <p data-en="Whether you're a donor, beneficiary, volunteer, or organization — there's a place for you in our mission." data-bn="আপনি দাতা, উপকারভোগী, স্বেচ্ছাসেবক কিংবা প্রতিষ্ঠান — আমাদের এই কল্যাণমূলক মিশনে সবার জন্যই সুযোগ রয়েছে।">Whether you're a donor, beneficiary, volunteer, or organization — there's a place for you in our mission.</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="{{ url('/pay') }}" class="btn-pub-primary" style="padding:14px 32px;font-size:1rem;">
                <i class="bi bi-heart-fill"></i> <span data-en="Pay Zakat Now" data-bn="এখনই যাকাত দিন">Pay Zakat Now</span>
            </a>
            <a href="{{ route('public.how') }}" class="btn-pub-outline" style="padding:14px 28px;font-size:1rem;background:transparent;color:white;border-color:rgba(255,255,255,0.4);">
                <i class="bi bi-play-circle-fill"></i> <span data-en="How It Works" data-bn="কীভাবে কাজ করে">How It Works</span>
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function applyPageTranslations(lang) {
        document.querySelectorAll('[data-en][data-bn]').forEach(el => {
            el.textContent = lang === 'bn' ? el.getAttribute('data-bn') : el.getAttribute('data-en');
        });
        document.querySelectorAll('[data-html-en][data-html-bn]').forEach(el => {
            el.innerHTML = lang === 'bn' ? el.getAttribute('data-html-bn') : el.getAttribute('data-html-en');
        });
    }
</script>
@endpush
