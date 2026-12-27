@extends('web.layouts.app')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    /* Change these values to restyle the whole page */
    #ent {
        --space: 110px;  /* SECTION SPACING: top and bottom space of every section */
        --radius: 8px;   /* CORNERS: cards, images and buttons */
        --head: #14130f;
        --body: #5c5a52;
        --accent: #7a0d7d;
        --h1: 44px;
        --h2: 28px;      /* SECTION HEADING SIZE (same on tablets and phones) */
        --subhead: #343434;
        --h3: 20px;      /* card titles */
        --text: 15px;
        --small: 13px;
    }

    /* ===== FONT SYSTEM: only 4 text styles on this page =====
       1. Heading     h1, h2
       2. Subheading  h3, .subhead
       3. Text        p, li
       4. Small       .num, pills, chips, buttons                       */
    body:not(#_) #ent *:not(i) {
        font-family: 'Raleway', sans-serif !important;
        font-style: normal !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        font-variant-numeric: lining-nums;
    }
    body:not(#_) #ent :is(h1, h2) {
        font-size: var(--h2) !important;
        font-weight: 700 !important;
        line-height: 1.25 !important;
        color: var(--head) !important;
        margin: 0 0 16px !important;
    }
    body:not(#_) #ent h1 { font-size: var(--h1) !important; font-weight: 800 !important; } /* banner title: same style, bigger */
    body:not(#_) #ent :is(h1, h2) span { color: var(--accent) !important; }
    body:not(#_) #ent :is(h3, .subhead) {
        font-size: var(--h3) !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
        color: var(--subhead) !important;
        margin: 0 0 14px !important;
    }
    body:not(#_) #ent :is(p:not(.subhead), li) {
        font-size: var(--text) !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        color: var(--body) !important;
    }
    /* SUBHEADINGS: the lines and text under each section heading */
    body:not(#_):not(#__) #ent :is(.subhead, .sec-head p, .split p, .cta p) {
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        color: #616161 !important;
    }
    body:not(#_):not(#__) #ent .subhead { margin: 0 0 8px !important; }
    body:not(#_) #ent :is(.num, .app-chips span, .btn-ts) {
        font-size: var(--small) !important;
        font-weight: 700 !important;
        line-height: 1.5 !important;
    }
    body:not(#_) #ent .num { color: var(--accent) !important; }
    /* buttons */
    body:not(#_) #ent .btn-ts {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 13px 28px;
        border: 2px solid var(--accent);
        border-radius: var(--radius);
        background: var(--accent);
        color: #fff !important;
        text-decoration: none;
        transition: all .25s ease;
    }
    body:not(#_) #ent .btn-ts:hover {
        background: #fff;
        color: var(--accent) !important;
    }

    /* ===== HERO: centre card styled like the home banner ===== */
    #ent .hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 95vh; /* BANNER HEIGHT: 95% of the screen; grows only if the content needs more room */
        padding: 110px 15px 30px; /* top space keeps the card clear of the menu */
        overflow: hidden;
        background: #000;
        -webkit-clip-path: inset(0);
        clip-path: inset(0);
    }
    #ent .hero-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        height: 100lvh;
        background: center / cover no-repeat;
        pointer-events: none;
    }
    /* BANNER IMAGES: the two file names are set in the HTML below (--bg = computers and tablets, --bg-phone = phones) */
    #ent .hero-bg { background-image: var(--bg); }
    @media (max-width: 767px) {
        #ent .hero-bg { background-image: var(--bg-phone); }
    }
    #ent .hero-veil {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, .1); /* BLACK FILM over the image: raise .1 to darken */
    }
    #ent .hero-card {
        position: relative;
        width: 100%;
        max-width: 1130px;
        padding: 20px;
        text-align: center;
    }
    #ent .hero-box {
        width: fit-content;
        max-width: 100%;
        margin: 0 auto;
        padding: 34px 44px 36px;
        border-radius: var(--radius);
        background: rgba(255, 255, 255, .62); /* CARD COLOUR: lower .62 = more see-through, higher = whiter */
        border: 0;
        box-shadow: 0 16px 40px rgba(0, 0, 0, .25);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
    }
    body:not(#_) #ent .hero .hero-eyebrow {
        font-size: 13px !important;
        font-weight: 700 !important;
        letter-spacing: .16em !important;
        text-transform: uppercase !important;
        color: var(--subhead) !important;
        margin: 0 0 22px !important;
    }
    body:not(#_) #ent .hero h1 {
        margin: 0 0 26px !important;
    }
    body:not(#_) #ent .hero .hero-text {
        max-width: 760px;
        margin: 0 auto !important;
        font-size: 17px !important;
        line-height: 1.7 !important;
        color: var(--subhead) !important;
    }
    #ent .hero-btns {
        display: flex;
        justify-content: center;
        gap: 16px;
        margin-top: 28px;
    }
    body:not(#_) #ent .hero .hero-btn {
        display: block;
        height: 52px;
        line-height: 48px !important;
        padding: 0 40px;
        font-size: 12px !important;
        font-weight: 800 !important;
        letter-spacing: .06em !important;
        text-transform: uppercase !important;
        text-decoration: none;
        color: var(--accent);
        border: 2px solid var(--accent);
        border-radius: var(--radius);
        transition: all .2s ease;
    }
    body:not(#_) #ent .hero .hero-btn-dark {
        background: var(--accent);
        color: #fff;
    }
    body:not(#_) #ent .hero .hero-btn:hover {
        background: var(--head);
        border-color: var(--head);
        color: #fff;
    }
    #ent .hero-in { animation: entRise .8s ease both; }
    @keyframes entRise {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: none; }
    }

    /* ===== SECTIONS ===== */
    #ent .sec {
        padding: var(--space) 0;
        background: #fff;
        scroll-margin-top: 90px;
    }
    #ent .sec.grey { background: #f5f5f5; }
    #ent .sec-head { text-align: center; margin-bottom: 30px; }
    /* last item of a block: no extra space below it */
    body:not(#_):not(#__) #ent :is(.sec-head, .split > div, .card-ts, .tile) > :last-child { margin-bottom: 0 !important; }

    /* overview cards */
    #ent .cards,
    #ent .tiles {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }
    #ent .card-ts {
        padding: 32px 24px;
        text-align: center;
        background: #fff;
        border: 0;
        border-radius: var(--radius);
        transition: transform .3s ease, box-shadow .3s ease;
    }
    #ent .card-ts:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 34px rgba(122, 13, 125, 0.15);
    }

    /* CORE CAPABILITIES: grey section, white boxes, purple on hover */
    #ent .dark { background: #c9c9c9; } /* SECTION BACKGROUND */
    body:not(#_):not(#__) #ent .dark .subhead { color: #343434 !important; } /* darker text on the darker grey */
    #ent .tiles {
        grid-template-columns: repeat(3, 1fr);
        gap: 1px;
        background: #bdbdbd; /* thin lines between the boxes */
        border: 0;
        border-radius: var(--radius);
        overflow: hidden;
    }
    #ent .tile {
        background: #fff; /* BOX BACKGROUND */
        padding: 28px 24px 30px;
        transition: background .3s ease;
    }
    #ent .tile:hover { background: var(--accent); }
    #ent .num {
        display: block;
        margin-bottom: 14px;
    }
    body:not(#_) #ent .tile:hover :is(h3, p, .num) { color: #fff !important; }

    /* image + text rows */
    #ent .split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }
    #ent .industry-img {
        display: block;
        width: 100%;
        height: auto;
        border-radius: var(--radius);
        box-shadow: 0 10px 40px rgba(122, 13, 125, 0.15);
        cursor: zoom-in;
        transition: transform .3s ease;
    }
    #ent .industry-img:hover { transform: scale(1.02); }
    /* IMAGE HEIGHT = TEXT HEIGHT on computers. "center" is the part of the picture that stays visible */
    @media (min-width: 1200px) {
        #ent .split { align-items: stretch; }
        #ent .split > div { position: relative; }
        #ent .split .industry-img {
            position: absolute;
            inset: 0;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
    }
    #ent .sub-list { padding-left: 22px; margin: 0 0 22px; }
    #ent .sub-list li { list-style: disc; }
    #ent .app-chips { display: flex; flex-wrap: wrap; gap: 12px 10px; margin: 18px 0 0; }
    #ent .app-chips span {
        display: inline-block;
        border: 0;
        border-radius: var(--radius);
        color: #000;
        background: #fff;
        padding: 8px 16px;
        margin: 0;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .16);
    }
    body:not(#_):not(#__) #ent .app-chips span { font-weight: 600 !important; }

    /* moving industries bar */
    #ent .marquee {
        overflow: hidden;
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
        mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
    }
    #ent .marquee-track { display: flex; width: max-content; animation: entMove 30s linear infinite; }
    #ent .marquee:hover .marquee-track { animation-play-state: paused; }
    #ent .marquee-item { width: 220px; margin: 0 14px; text-align: center; }
    #ent .marquee-item img { width: 100%; height: 150px; object-fit: cover; border-radius: var(--radius); }
    body:not(#_):not(#__) #ent .marquee-item h3 { margin: 14px 0 0 !important; }
    @keyframes entMove { to { transform: translateX(-50%); } }

    #ent .cta { text-align: center; }
    #ent .cta p { max-width: 760px; margin: 0 auto 32px; }

    /* bottom demo button: white, purple fill slides in on hover */
    body:not(#_) #ent .enterprise-btn {
        position: relative;
        z-index: 1;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        gap: 14px;
        padding: 18px 42px;
        background: #fff;
        color: var(--accent) !important;
        border-radius: var(--radius);
        font-size: 12px !important;
        font-weight: 800 !important;
        letter-spacing: .06em !important;
        text-transform: uppercase !important;
        text-decoration: none;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
        transition: all .35s ease;
    }
    #ent .enterprise-btn::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 0;
        height: 100%;
        background: var(--accent);
        z-index: -1;
        transition: width .4s ease;
    }
    #ent .enterprise-btn:hover::before { width: 100%; }
    body:not(#_) #ent .enterprise-btn:hover {
        color: #fff !important;
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0 22px 45px rgba(0, 0, 0, 0.35);
    }
    #ent .enterprise-btn i { transition: .35s ease; }
    #ent .enterprise-btn:hover i { transform: translateX(7px); }

    /* image popup */
    .img-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background: rgba(10, 10, 10, .88);
    }
    .img-modal.open { display: flex; }
    .img-modal img { max-width: 92vw; max-height: 85vh; border-radius: 8px; background: #fff; }
    .img-modal button {
        position: absolute;
        top: 18px;
        right: 22px;
        width: 44px;
        height: 44px;
        border: 0;
        border-radius: 50%;
        background: #fff;
        color: #000;
        font-size: 30px;
        line-height: 44px;
        cursor: pointer;
    }
    body.img-modal-open { overflow: hidden; }

    @media (max-width: 991px) {
        #ent { --h1: 36px; }
        #ent .split { grid-template-columns: 1fr; gap: 30px; }
        #ent :is(#analytics, #pricing) .split > div:last-child { order: -1; } /* ANALYTICS DASHBOARD and ENTERPRISE PRICING: image first, then the text */
        #ent .cards, #ent .tiles { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 767px) {
        #ent { --h1: 30px; --h3: 18px; }
        #ent { --side-space: 24px; } /* SIDE SPACE ON PHONES: left and right, for the banner card and every section */
        body:not(#_) #ent .container { padding-left: var(--side-space) !important; padding-right: var(--side-space) !important; }
        #ent .cards, #ent .tiles { grid-template-columns: 1fr; }
        /* PHONE POSITION: center = middle of the screen; flex-end = near the bottom */
        #ent .hero { align-items: center; padding: 84px var(--side-space) calc(84px - 5vh); } /* top space keeps the card clear of the menu */
        #ent .hero-card { padding: 10px 0; }
        #ent .hero-box { padding: 20px 16px; }
        body:not(#_) #ent .hero .hero-eyebrow { margin-bottom: 12px !important; }
        body:not(#_) #ent .hero h1 { margin-bottom: 14px !important; }
        body:not(#_) #ent .hero .hero-text { font-size: 16px !important; }
        #ent .hero-btns { flex-direction: column; gap: 10px; margin-top: 20px; }
        body:not(#_) #ent .hero .hero-btn { padding: 0 16px; }
        #ent .sub-list { padding-left: 18px; } /* bullets start level with the text above them */
        body:not(#_) #ent .split .btn-ts { display: flex; width: fit-content; max-width: 100%; margin-left: auto; margin-right: auto; } /* purple button in the centre */
    }
    @media (max-width: 480px) {
        #ent { --h1: 26px; --text: 14px; }
    }
    @media (prefers-reduced-motion: reduce) {
        #ent .marquee-track, #ent .hero-in { animation: none; }
    }
</style>

<div id="ent">

    {{-- HERO --}}
    <section class="hero">
        <div class="hero-bg" style="--bg:url('{{ asset('dist/images/enterprise_banner5.webp') }}'); --bg-phone:url('{{ asset('dist/images/enterprise_banner_mobile.webp') }}');"></div>
        <div class="hero-veil"></div>
        <div class="hero-card">
            <div class="hero-box hero-in" style="animation-delay:.2s">
                <p class="hero-eyebrow">Full Control. Every Stakeholder. Zero Counterfeits.</p>
                <h1>Secure Enterprise <span>Traceability</span></h1>
                <p class="hero-text">A fully customized, large-scale serialization and authentication platform for governments, large brands and enterprises — hosted, on-premise or dedicated portal.</p>
                <div class="hero-btns hero-in" style="animation-delay:.6s">
                    <a class="hero-btn hero-btn-dark" href="#overview">Explore Our Solution &rarr;</a>
                    <a class="hero-btn" href="{{ route('demo-schedule-create') }}">Schedule Enterprise Demo</a>
                </div>
            </div>
        </div>
    </section>

    {{-- OVERVIEW --}}
    <section id="overview" class="sec">
        <div class="container">
            <div class="sec-head wow zoomIn">
                <h2>Enterprise Solution — <span>Tracesci</span></h2>
                <p class="subhead">Fully Customized, Large-Scale Track &amp; Trace Infrastructure</p>
                <p>Tracesci Enterprise Solution provides a fully customizable Track & Trace platform with secure integrations, role-based access, and blockchain-backed traceability. Designed for governments, brands, and manufacturers, it delivers real-time visibility across the entire supply chain.</p>
            </div>
            <div class="cards">
                <div class="card-ts wow fadeInUp">
                    <span class="num">01. Tailored</span>
                    <h3>Customized Platform</h3>
                    <p>Every deployment is tailored to your business needs with flexible workflows and customized solutions.</p>
                </div>
                <div class="card-ts wow fadeInUp">
                    <span class="num">02. Integrated</span>
                    <h3>Multi-Stakeholder</h3>
                    <p>Integrated enterprise modules with centralized monitoring and secure role-based access.</p>
                </div>
                <div class="card-ts wow fadeInUp">
                    <span class="num">03. On Your Terms</span>
                    <h3>Deployment Flexibility</h3>
                    <p>Flexible deployment options with complete control over your data, infrastructure, and operations.</p>
                </div>
                <div class="card-ts wow fadeInUp">
                    <span class="num">04. Adaptive</span>
                    <h3>Scalable at Volume</h3>
                    <p>Built for large-scale traceability with support for unlimited brands, SKUs, and product volumes.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="analytics" class="sec grey">
        <div class="container">
            <div class="split">
            <div class="wow fadeInLeft">
                <h2>Centralized <span>Analytics Dashboard</span></h2>
                <p class="subhead">Real-Time Visibility</p>
                <p>Get a real-time, bird's-eye view of your entire enterprise product ecosystem from one centralized command center. Monitor live serialization status, track active shipments, generate enforcement reports, visualise geo-location heat maps and receive instant fraud alerts — accessible by manufacturers, brand owners, inspectors and government authorities from any device.</p>
                <div class="app-chips">
                    <span>Live Serialization Status</span><span>Shipment Tracking</span><span>Enforcement Reports</span><span>Geo-Location Heat Maps</span><span>Fraud Alerts</span>
                </div>
            </div>
            <div class="wow fadeInRight">
                <img src="{{ asset('dist/images/analytics2.png') }}" alt="Tracesci Enterprise Dashboard" class="industry-img">
            </div>
            </div>
        </div>
    </section>

    {{-- CAPABILITIES --}}
    <section id="capabilities" class="sec dark">
        <div class="container">
            <div class="sec-head wow zoomIn">
                <h2>Core <span>Capabilities</span></h2>
                <p class="subhead">Everything You Need to Secure Your Supply Chain at Scale</p>
            </div>
            <div class="tiles">
                <div class="tile">
                    <span class="num">01</span>
                    <h3>Full Track &amp; Trace System</h3>
                    <p>End-to-end product traceability from raw material intake through manufacturing, packaging, distribution and last-mile delivery. Every checkpoint is immutably recorded and accessible to all authorised stakeholders in real time.</p>
                </div>
                <div class="tile">
                    <span class="num">02</span>
                    <h3>Product Authentication at All Levels</h3>
                    <p>Every product unit is assigned a cryptographically unique QR or barcode label. Authentication is available to consumers, inspectors, government authorities and brand teams — across the entire supply chain hierarchy.</p>
                </div>
                <div class="tile">
                    <span class="num">03</span>
                    <h3>Multi-Stakeholder Integration</h3>
                    <p>Dedicated modules for manufacturers, brand owners, government authorities and printers — each with role-based access, custom workflows and a unified view of the entire product ecosystem.</p>
                </div>
                <div class="tile">
                    <span class="num">04</span>
                    <h3>Custom Mobile Applications</h3>
                    <p>Bespoke Android and iOS apps built specifically for your enterprise workflows — supporting inspectors, auditors and consumers. Works online and offline. Consumers can report counterfeit products directly through the app.</p>
                </div>
                <div class="tile">
                    <span class="num">05</span>
                    <h3>Real-Time Alerts &amp; Fraud Detection</h3>
                    <p>Behavior-based alert engine flags abnormal scan patterns, geo-location anomalies and suspected diversion the moment they occur — enabling instant enforcement action by inspectors and brand teams.</p>
                </div>
                <div class="tile">
                    <span class="num">06</span>
                    <h3>High-Level Security &amp; Data Control</h3>
                    <p>Secure, role-based access for every stakeholder. Hosted, on-premise or dedicated portal deployment options. Scalable for large product volumes — with full data sovereignty and compliance-ready audit trails.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="serialization" class="sec">
        <div class="container">
            <div class="split">
            <div class="wow fadeInLeft">
                <img src="{{ asset('dist/images/serial3.webp') }}" alt="Enterprise Serialization" class="industry-img">
            </div>
            <div class="wow fadeInRight">
                <h2>Serialization <span>at Enterprise Scale</span></h2>
                <p class="subhead">Unit-Level Identity</p>
                <p>Assign a tamper-evident digital identity to every unit you produce — from a single carton to millions of SKUs across multiple brands and markets. The serialization module integrates directly with your label supplier and printing hardware, generates codes on demand and activates them in real time as products roll off the line. Unlimited capacity, zero production disruption.</p>
                <div class="app-chips">
                    <span>Tamper-Evident Identity</span><span>On-Demand Codes</span><span>Real-Time Activation</span><span>Unlimited Capacity</span>
                </div>
            </div>
            </div>
        </div>
    </section>

    <section id="pricing" class="sec grey">
        <div class="container">
            <div class="split">
            <div class="wow fadeInLeft">
                <h2>Enterprise <span>Pricing</span></h2>
                <p class="subhead">Scoped to Your Scale</p>
                <p>Enterprise pricing is tailored to your organisation's scale, infrastructure requirements and deployment model. There is no one-size-fits-all — every quote is scoped specifically around your volume, customisation needs and support tier, ensuring you only pay for exactly what you need.</p>
                <ul class="sub-list">
                    <li>Custom pricing based on your production volume &amp; SKU count</li>
                    <li>Flexible deployment options — cloud, on-premise or hybrid</li>
                    <li>Dedicated support plans with guaranteed SLA response times</li>
                    <li>No hidden fees — transparent, contract-based billing</li>
                </ul>
                <p>Reach out to our team directly for pricing details, volume discounts and deployment options.</p>
                <a href="mailto:wecare@tracesci.in" class="btn-ts"><i class="fa fa-envelope"></i> wecare@tracesci.in</a>
            </div>
            <div class="wow fadeInRight">
                <img src="{{ asset('dist/images/pricing.webp') }}" alt="Tracesci Enterprise Pricing" class="industry-img">
            </div>
            </div>
        </div>
    </section>

    <section id="infrastructure" class="sec">
        <div class="container">
            <div class="split">
            <div class="wow fadeInLeft">
                <img src="{{ asset('dist/images/infra.webp') }}" alt="Tracesci Enterprise Infrastructure" class="industry-img">
            </div>
            <div class="wow fadeInRight">
                <h2>Your Infrastructure. <span>Your Control.</span></h2>
                <p class="subhead">Dedicated Deployment</p>
                <p>Tracesci Enterprise is deployed exclusively on your own servers and database — fully isolated from shared infrastructure. Your data never leaves your environment. Every module is configured, branded and optimised specifically for your organisation's workflows, compliance requirements and scale — with zero compromise on performance or security.</p>
                <ul class="sub-list">
                    <li>Dedicated server &amp; database — your environment, your rules</li>
                    <li>Full source-level customisation for your business logic</li>
                    <li>Custom branding, domain and white-label configuration</li>
                    <li>Seamless integration with your existing ERP, WMS or CRM</li>
                    <li>Dedicated post-deployment support &amp; SLA-backed maintenance</li>
                    <li>On-site or remote onboarding training for your team</li>
                </ul>
            </div>
            </div>
        </div>
    </section>

    {{-- INDUSTRIES (moving bar: the list is repeated so it loops without a gap) --}}
    <section class="sec grey">
        <div class="container">
            <div class="sec-head">
                <h2>Industries <span>We Serve</span></h2>
            </div>
        </div>
        <div class="marquee">
            <div class="marquee-track">
                @foreach (range(1, 4) as $copy)
                    @foreach (['Apparel' => 'apparel3.webp', 'Food' => 'food_product.webp', 'Automobile' => 'automobile3.webp', 'Tobacco' => 'tobbaco2.webp', 'Pharma' => 'pharma_bullet.webp', 'Beverages' => 'drink2.webp'] as $name => $image)
                        <div class="marquee-item">
                            <img src="{{ asset('/dist/images/'.$image) }}" alt="{{ $name }}">
                            <h3>{{ $name }}</h3>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="sec cta">
        <div class="container">
            <h2>Blockchain-Powered Product <span>Traceability &amp; Authentication</span></h2>
            <p>Tracesci Enterprise Solution enables secure product serialization, anti-counterfeit verification, mobile authentication, and end-to-end supply chain traceability through a scalable blockchain-powered platform built for modern manufacturers, regulators, and global distribution networks.</p>
            <a href="{{ route('demo-schedule-create') }}" class="enterprise-btn">Schedule Enterprise Demo <i class="fa fa-long-arrow-right"></i></a>
        </div>
    </section>
</div>

<div class="img-modal" id="imgModal" role="dialog" aria-modal="true" aria-label="Image preview">
    <button type="button" aria-label="Close image preview">&times;</button>
    <img src="" alt="">
</div>

@endsection


@section('script')
<script>
    // Click an image to see it full size; click outside, the X or Esc to close
    (function() {
        var modal = document.getElementById('imgModal');
        var big = modal.querySelector('img');

        function close() {
            modal.classList.remove('open');
            document.body.classList.remove('img-modal-open');
        }

        document.querySelectorAll('#ent .industry-img').forEach(function(img) {
            img.addEventListener('click', function() {
                big.src = img.src;
                big.alt = img.alt;
                modal.classList.add('open');
                document.body.classList.add('img-modal-open');
            });
        });

        modal.addEventListener('click', function(e) {
            if (e.target !== big) close();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') close();
        });
    })();
</script>
@endsection