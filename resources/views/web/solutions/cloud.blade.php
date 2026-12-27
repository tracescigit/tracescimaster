@extends('web.layouts.app')
@section('content')
<style>
    .help-content-area {
        padding: 60px 0;
    }

    .help-accordion {
        margin-bottom: 30px;
    }

    .panel {
        margin-bottom: 10px;
    }

    .industries-text {
        display: inline-block;
        padding: 10px 30px;
        font-size: 14px;
        line-height: 1.4em;
        text-transform: capitalize;
        color: #fff !important;
        background-color: #343434;
        border: 1px solid #343434;
        border-radius: 0.375rem;
        margin: 0;
        position: relative;
        z-index: 15;
        font-weight: 500;
    }

    .panel-body {
        font-size: 14px;
        line-height: 1.7;
    }

    .help-slider-text {
        display: flex;
        align-items: start;
        justify-content: start;
        height: 100%;
    }

    .help-img {
        max-width: 100%;
        height: auto;
        position: absolute;
        right: -220px !important;
    }

    .product_demo {
        background: #f5f5f5;
        padding: 10px 0px 20px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        min-height: 60vh;
    }

    .product_demo::before {
        content: "";
        position: absolute;
        width: 700px;
        height: 700px;
        border-radius: 50%;
        background: radial-gradient(rgba(255, 255, 255, 0.08), transparent 70%);
        top: -320px;
        left: -180px;
        animation: floatGlow 10s ease-in-out infinite;
    }

    .product_demo::after {
        content: "";
        position: absolute;
        width: 500px;
        height: 500px;
        border-radius: 50%;
        background: radial-gradient(rgba(255, 255, 255, 0.05), transparent 70%);
        bottom: -220px;
        right: -140px;
        animation: floatGlow 12s ease-in-out infinite;
    }

    .product_demo .container {
        position: relative;
        z-index: 2;
    }

    .demo-badge {
        display: inline-block;
        background: #fff;
        border: 1px solid #000000;
        color: #000000;
        padding: 10px 22px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 30px;
        backdrop-filter: blur(8px);
        animation: fadeUp 0.8s ease;
    }

    .product_demo h2 {
        color: #000000;
        font-weight: 800;
        font-size: 28px;
        line-height: 1.15;
        margin-bottom: 24px;
        position: relative;
        animation: fadeUp 1s ease;
        letter-spacing: -1px;
    }

    .product_demo p {
        color: #000000;
        font-size: 15px;
        line-height: 1.9;
        max-width: 760px;
        margin: 0 auto 45px;
        animation: fadeUp 1.2s ease;
    }

    .demo-actions {
        animation: fadeUp 1.4s ease;
    }

    .product_demo .enterprise-btn {
        background: #fff;
        color: #7a0d7d !important;
        font-weight: 700;
        font-size: 16px;
        padding: 18px 42px;
        border-radius: var(--radius);
        display: inline-flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        transition: all 0.35s ease;
        position: relative;
        overflow: hidden;
        z-index: 1;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
    }

    .product_demo .enterprise-btn::before {
        content: "";
        position: absolute;
        width: 0%;
        height: 100%;
        left: 0;
        top: 0;
        background: #7a0d7d;
        transition: width 0.4s ease;
        z-index: -1;
    }

    .product_demo .enterprise-btn:hover::before {
        width: 100%;
    }

    .product_demo .enterprise-btn:hover {
        color: #fff !important;
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0 22px 45px rgba(0, 0, 0, 0.35);
    }

    .product_demo .enterprise-btn i {
        transition: 0.35s ease;
    }

    .product_demo .enterprise-btn:hover i {
        transform: translateX(7px);
    }

    .pricing-row {
        display: flex;
        flex-wrap: wrap;
    }

    .pricing-col {
        display: flex;
        margin-bottom: 30px;
    }

    .pricing-card {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
    }

    .pricing-card .pricing-table-inner-content {
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .pricing-card .pricing-table-list {
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .pricing-card .plan-description {
        flex: 1;
    }

    .pricing-card .plan-description ul {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 5;
        min-height: 120px;
    }

    .pricing-card .pricinig-bottom-btn {
        margin-top: auto;
    }

    @media (min-width: 1200px) {
        .pricing-card {
            min-height: 500px;
        }
    }

    @media (max-width: 991px) {
        .pricing-card {
            min-height: 650px;
        }

        .pricing-card .plan-description ul {
            min-height: 100px;
        }
    }

    @media (max-width: 767px) {
        .pricing-card {
            min-height: auto;
        }

        .pricing-card .plan-description ul {
            min-height: auto;
            -webkit-line-clamp: 4;
        }

        .pricing-card .pricinig-bottom-btn {
            margin-top: 20px;
        }
    }

    @media (max-width: 480px) {
        .pricing-card {
            padding: 15px;
        }
    }

    @media (max-width: 991px) {
        .help-content-area .row {
            display: block;
        }

        .help-content-area .col-md-6 {
            width: 100%;
            margin-bottom: 30px;
        }

        .help-slider-text {
            margin-top: 20px;
        }
    }

    @media (max-width: 576px) {
        .panel-title a {
            font-size: 14px;
            line-height: 1.4;
            display: block;
        }

        .panel-body {
            font-size: 13px;
        }

        .help-question {
            text-align: center;
        }

        .help-question a {
            display: inline-block;
            margin-top: 10px;
        }
    }

    .container {
        padding-left: 15px;
        padding-right: 15px;
        box-sizing: border-box;
    }

    @media (max-width: 767px) {
        .rev_slider_wrapper {
            min-height: 300px;
        }

        .heading-rp-small {
            font-size: 26px !important;
            line-height: 1.3 !important;
            letter-spacing: 0 !important;
        }

        .tp-caption span {
            font-size: 13px !important;
        }
    }

    @media (max-width: 991px) {
        .welcome-single-content {
            margin-bottom: 30px;
        }

        .welcome-content .col-sm-3 {
            width: 50%;
            float: left;
        }
    }

    @media (max-width: 575px) {
        .welcome-content .col-sm-3 {
            width: 100%;
            float: none;
        }
    }

    #application .wp-post-image {
        max-width: 100%;
        width: auto !important;
        height: 150px;
        object-fit: contain;
    }

    @media (max-width: 480px) {
        #application .wp-post-image {
            height: 100px;
        }
    }

    @media (max-width: 767px) {
        .software-screen-section .row.align-items-center {
            display: flex;
            flex-direction: column;
        }

        .software-screen-section .col-md-6 {
            width: 100%;
            padding-left: 15px !important;
            padding-right: 15px !important;
            margin-bottom: 25px;
        }

        .software-screen-section .col-md-6 img {
            width: 100% !important;
            height: auto !important;
        }

        .software-screen-section .row.align-items-center .col-md-6:first-child img {
            margin-bottom: 0;
        }
    }

    @media (max-width: 767px) {
        .software-screen-section .col-md-4 {
            width: 100%;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 767px) {
        .solution-content .col-sm-6 {
            width: 100%;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 767px) {

        #pricing_table .col-sm-6,
        #pricing_table .col-md-4 {
            width: 100%;
            margin-bottom: 25px;
        }

        .pricing-table-self {
            display: none;
        }
    }

    @media (max-width: 991px) and (min-width: 768px) {
        #pricing_table .col-sm-6 {
            width: 50%;
        }
    }

    @media (max-width: 767px) {
        .product_demo {
            min-height: auto;
            padding: 40px 15px;
        }

        .product_demo h2 {
            font-size: 22px !important;
            letter-spacing: 0;
        }

        .product_demo p {
            font-size: 14px;
        }

        .product_demo .enterprise-btn {
            font-size: 14px;
            padding: 14px 24px;
        }
    }

    @media (max-width: 767px) {
        .video-home .bg {
            background-size: 30% !important;
            min-height: 360px !important;
            padding: 0 15px;
        }

        .video-home .riven-heading h2 {
            font-size: 20px !important;
        }

        .video-home .wpb_text_column p {
            font-size: 14px !important;
        }
    }

    @media (max-width: 991px) {
        .help-img {
            position: relative !important;
            right: auto !important;
            display: block;
            margin: 20px auto 0;
            max-width: 90%;
        }
    }

    @media (max-width: 767px) {
        .software-screen-section .col-md-6[style="padding-right"] {
            padding-right: 15px !important;
        }
    }

    @media (max-width: 575px) {
        .main-title h2 {
            font-size: 22px !important;
        }

        .main-title h3 {
            font-size: 15px !important;
        }

        .riven-heading h2 {
            font-size: 20px !important;
        }
    }

    @media (max-width: 1199px) {
        .heading-rp-small {
            font-size: 36px !important;
            line-height: 1.3 !important;
        }
    }

    @media (max-width: 991px) {
        .rev_slider_wrapper {
            min-height: 400px;
        }

        .heading-rp-small {
            font-size: 28px !important;
            line-height: 1.3 !important;
        }

        .tp-caption span {
            font-size: 24px !important;
        }

        .tp-caption div {
            font-size: 24px !important;
            line-height: 1.5 !important;
        }
    }

    @media (max-width: 767px) {
        .rev_slider_wrapper {
            min-height: 320px;
        }

        .heading-rp-small {
            font-size: 50px !important;
            line-height: 1.2 !important;
            letter-spacing: 0 !important;
        }

        .tp-caption span {
            font-size: 12px !important;
            line-height: 1.4 !important;
        }

        .tp-caption div {
            font-size: 12px !important;
            line-height: 1.4 !important;
        }

        .tp-caption {
            width: 90vw !important;
            left: 5vw !important;
            white-space: normal !important;
            text-align: center !important;
        }

        .tp-caption br {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .rev_slider_wrapper {
            min-height: 260px;
        }

        .heading-rp-small {
            font-size: 16px !important;
            line-height: 1.2 !important;
        }

        .tp-caption span,
        .tp-caption div {
            font-size: 11px !important;
        }
    }

    .software-screen-section img,
    .solution-area img,
    .welcome-area img:not(.wp-post-image):not(.rev-slidebg),
    .video-home img,
    .product_demo img {
        max-width: 100%;
        height: auto;
    }

    .container,
    .row,
    [class="col-"] {
        box-sizing: border-box;
    }
    /* =====================================================================
       CLOUD HERO: same look as the Industries page banner
       ===================================================================== */
    #ind26-hero {
        position: relative;
        width: 100%;
        /* BANNER HEIGHT: 95% of the screen height (change 95vh to adjust).
           It only grows taller if the card would not fit. */
        min-height: 95vh;
        display: flex;
        overflow: hidden;
        background: #000;
        /* clips the fixed image to this section, so it only shows here and
           the next section slides over it while scrolling down */
        -webkit-clip-path: inset(0);
        clip-path: inset(0);
    }

    /* FIXED IMAGE: stays still while the card scrolls up over it */
    #ind26-hero .ind26-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        height: 100lvh; /* phones: full screen even when the address bar hides */
        z-index: 0;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        pointer-events: none;
    }

    /* BANNER IMAGES: the two file names are set in the HTML below (--bg = computers and tablets, --bg-phone = phones) */
    #ind26-hero .ind26-bg { background-image: var(--bg); }
    @media (max-width: 767px) {
        #ind26-hero .ind26-bg { background-image: var(--bg-phone); }
    }

    /* BLACK FILM over the image: .1 = 10% (raise to darken) */
    #ind26-hero .ind26-veil {
        position: absolute;
        inset: 0;
        z-index: 1;
        background: rgba(0, 0, 0, .1);
        pointer-events: none;
    }

    #ind26-hero .ind26-inner {
        position: relative;
        z-index: 2;
        flex: 1;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 110px 15px 30px; /* top space keeps the card clear of the menu */
    }

    #ind26-hero .ind26-card {
        position: relative;
        width: 100%;
        max-width: 1130px;
        padding: 20px;
        text-align: center;
    }

    /* soft white see-through card behind the text and buttons */
    #ind26-hero .ind26-textbox {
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

    #ind26-hero .ind26-eyebrow {
        font-family: "Raleway", sans-serif;
        font-size: 17px;
        color: #343434;
        margin: 0 0 22px;
    }

    #ind26-hero .ind26-title {
        font-family: "Raleway", sans-serif;
        font-size: 38px;
        line-height: 52px;
        font-weight: 800;
        text-transform: none;
        letter-spacing: 0;
        color: #14130f;
        margin: 0 0 26px;
        padding: 0;
    }

    #ind26-hero .ind26-title span {
        color: #7a0d7d;
    }

    #ind26-hero .ind26-text {
        font-family: "Raleway", sans-serif;
        font-size: 16px;
        line-height: 30px;
        color: #343434;
        max-width: 900px;
        margin: 0 auto;
    }

    /* industry quick links, in the banner's pill style */
    #ind26-hero .ind26-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
        margin: 26px 0 28px;
    }

    #ind26-hero .ind26-pills a {
        background: rgba(255, 255, 255, .7);
        border: 0;
        border-radius: var(--radius);
        box-shadow: 0 3px 12px rgba(0, 0, 0, .16);
        padding: 7px 20px;
        font-family: "Raleway", sans-serif;
        font-size: 13px;
        font-weight: 700;
        color: #7a0d7d;
        white-space: nowrap;
        text-decoration: none;
        -webkit-backdrop-filter: blur(4px);
        backdrop-filter: blur(4px);
        transition: all .2s ease;
    }

    #ind26-hero .ind26-pills a:hover {
        background: #7a0d7d;
        border-color: #7a0d7d;
        color: #fff;
    }

    #ind26-hero .ind26-btns {
        display: flex;
        gap: 16px;
        justify-content: center;
    }

    #ind26-hero .ind26-btn {
        display: block;
        height: 52px;
        line-height: 48px;
        padding: 0 40px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        text-decoration: none;
        border: 2px solid #7a0d7d;
        border-radius: var(--radius);
        transition: all .2s ease;
    }

    #ind26-hero .ind26-btn-dark {
        background: #7a0d7d;
        border-color: #7a0d7d;
        color: #fff;
    }

    #ind26-hero .ind26-btn-light {
        background: transparent;
        color: #7a0d7d;
    }

    #ind26-hero .ind26-btn:hover {
        background: #14130f;
        border-color: #14130f;
        color: #fff;
    }

    #ind26-hero .ind26-in {
        animation: ind26Rise .8s ease both;
    }

    @keyframes ind26Rise {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        #ind26-hero .ind26-in {
            animation: none;
        }
    }

    @media (max-width: 991px) {
        #ind26-hero .ind26-textbox {
            padding: 28px 30px 26px;
        }

        #ind26-hero .ind26-title {
            font-size: 30px;
            line-height: 42px;
        }
    }

    @media (max-width: 767px) {

        #ind26-hero .ind26-card {
            padding: 10px 0;
        }

        #ind26-hero .ind26-textbox {
            padding: 22px 18px 22px;
        }

        #ind26-hero .ind26-eyebrow {
            font-size: 14px;
            margin-bottom: 14px;
        }

        #ind26-hero .ind26-title {
            font-size: 22px;
            line-height: 32px;
            margin-bottom: 18px;
        }

        #ind26-hero .ind26-text {
            font-size: 14px;
            line-height: 24px;
        }

        #ind26-hero .ind26-text br {
            display: none;
        }

        #ind26-hero .ind26-pills {
            gap: 8px;
            margin: 20px 0 22px;
        }

        #ind26-hero .ind26-btns {
            flex-direction: column;
            gap: 12px;
        }

        #ind26-hero .ind26-btn {
            padding: 0 24px;
        }
    }
    /* Real-Time Tracking: equal-size image cards */
    .rt-cards {
        display: flex;
        flex-wrap: wrap;
    }

    .rt-cards > [class*="col-"] {
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
    }

    .rt-cards .rt-img {
        width: 100%;
        aspect-ratio: 4 / 3;   /* same frame for every card: change to 16 / 9 for wider cards */
        object-fit: cover;     /* crops to fill the frame instead of stretching */
        object-position: center;
        border-radius: 8px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        display: block;
    }

    .rt-cards .rt-caption {
        text-align: center;
        margin-top: 12px;
        color: #000;
        font-weight: 600;
    }

    /* the section after the banner slides over the fixed image */
    #overview {
        position: relative;
        z-index: 3;
    }

</style>
<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    /* =====================================================================
       FONT SYSTEM: one style per text type, for the whole page
       1. Heading     h1, h2
       2. Subheading  h3, .subhead
       3. Text        p, li
       4. Small       card numbers, buttons
       ===================================================================== */
    .cl {
        --head: #14130f;
        --subhead: #343434;
        --body: #5c5a52;
        --accent: #7a0d7d;
        --h1: 44px;
        --h2: 28px;            /* SECTION HEADING SIZE (same on tablets and phones) */
        --h3: 20px;            /* card titles */
        --text: 15px;
        --small: 13px;
        --section-space: 110px; /* SECTION SPACING: top and bottom space of every section */
        --radius: 8px;          /* CORNERS: cards, images and buttons */
        --side-space: 15px;
    }
    /* icons are left alone */
    body:not(#_) .cl *:not(i) {
        font-family: 'Raleway', sans-serif !important;
        font-style: normal !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        font-variant-numeric: lining-nums;
    }
    body:not(#_) .cl :is(h1, h2) {
        font-size: var(--h2) !important;
        font-weight: 700 !important;
        line-height: 1.25 !important;
        color: var(--head) !important;
        margin: 0 0 16px !important;
    }
    body:not(#_) .cl h1 { font-size: var(--h1) !important; font-weight: 800 !important; }
    body:not(#_) .cl :is(h1, h2) span {
        font: inherit !important;
        color: var(--accent) !important;
    }
    body:not(#_) .cl :is(h3, .subhead) {
        font-size: var(--h3) !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
        color: var(--subhead) !important;
        margin: 0 0 14px !important;
    }
    body:not(#_) .cl :is(p:not(.subhead), li, li *, .pricing-table-title, .pricing-table-title strong) {
        font-size: var(--text) !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        color: var(--body) !important;
    }
    body:not(#_) .cl .num {
        display: block;
        margin-bottom: 14px;
        font-size: var(--small) !important;
        font-weight: 700 !important;
        color: var(--accent) !important;
    }
    /* pricing card head: the theme keeps its own colours, so text stays readable */
    body:not(#_) .cl .pricing-head-top span {
        font-size: var(--h3) !important;
        font-weight: 700 !important;
    }
    body:not(#_) .cl .pricing-head-content > span {
        font-size: var(--h2) !important;
        font-weight: 700 !important;
        line-height: 1.3 !important;
    }
    body:not(#_) .cl .pricing-head-content > span span {
        font-size: var(--small) !important;
        font-weight: 700 !important;
    }

    /* all buttons */
    body:not(#_) .cl :is(.ind26-btn, .enterprise-btn, .pricinig-bottom-btn a, .btn-play) {
        font-size: 12px !important;
        font-weight: 800 !important;
        letter-spacing: .06em !important;
        text-transform: uppercase !important;
    }
    body:not(#_) .cl .pricinig-bottom-btn a {
        display: inline-block;
        padding: 14px 28px;
        border: 2px solid var(--accent);
        border-radius: var(--radius);
        background: var(--accent);
        color: #fff !important;
        text-decoration: none;
    }
    body:not(#_) .cl .pricinig-bottom-btn a:hover {
        background: #fff;
        color: var(--accent) !important;
    }

    /* banner: dark text and #7a0d7d on the soft white card */
    body:not(#_) .cl #ind26-hero .ind26-eyebrow {
        font-size: var(--small) !important;
        font-weight: 700 !important;
        letter-spacing: .16em !important;
        text-transform: uppercase !important;
        color: var(--subhead) !important;
    }
    body:not(#_) .cl #ind26-hero h1 {
        margin-bottom: 26px !important;
    }
    body:not(#_) .cl #ind26-hero .ind26-text {
        font-size: 17px !important;
        line-height: 1.7 !important;
        color: var(--subhead) !important;
    }

    /* Verify / Trace / Observe / Unify cards */
    .cl .cl-cards { display: flex; flex-wrap: wrap; }
    .cl .cl-cards::before, .cl .cl-cards::after { display: none; }
    .cl .cl-cards > [class*="col-"] { display: flex; margin-bottom: 30px; }
    body:not(#_) .cl .cl-card {
        position: relative;
        overflow: hidden;
        width: 100%;
        margin: 0;
        padding: 32px 22px 24px;
        background: #fff;
        border: 0;
        border-radius: var(--radius);
        transition: transform .35s ease, box-shadow .35s ease;
    }
    /* purple line that grows across the top on hover */
    .cl .cl-card::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: var(--accent);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .35s ease;
    }
    body:not(#_) .cl .cl-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 18px 36px rgba(0, 0, 0, .18);
    }
    .cl .cl-card:hover::after { transform: scaleX(1); }
    .cl .cl-card .num { transition: transform .35s ease; }
    .cl .cl-card:hover .num { transform: scale(1.25); }
    @media (prefers-reduced-motion: reduce) {
        .cl .cl-card, .cl .cl-card::after, .cl .cl-card .num { transition: none; }
    }

    @media (max-width: 991px) {
        .cl { --h1: 36px; }
    }
    @media (max-width: 767px) {
        .cl { --h1: 30px; --h3: 18px; }
        .cl { --side-space: 24px; } /* SIDE SPACE ON PHONES: left and right, for the banner card and every section */

        /* PHONE POSITION: center = middle of the screen; flex-end = near the bottom */
        .cl #ind26-hero .ind26-inner { align-items: center; padding: 84px var(--side-space) calc(84px - 5vh); } /* top space keeps the card clear of the menu */
        .cl #ind26-hero .ind26-textbox { padding: 20px 16px; }
        body:not(#_) .cl #ind26-hero .ind26-eyebrow { margin-bottom: 12px !important; }
        body:not(#_) .cl #ind26-hero h1 { margin-bottom: 14px !important; }
        body:not(#_) .cl #ind26-hero .ind26-text { font-size: 16px !important; }
        .cl #ind26-hero .ind26-btns { gap: 10px; }
    }
    @media (max-width: 480px) {
        .cl { --h1: 26px; --text: 14px; }
    }

    /* SUBHEADINGS: the line or text under each section heading */
    body:not(#_):not(#__) .cl :is(.main-title > h3, .main-title > p, .text-desc p, .riven-container .wpb_text_column p,
        .software-screen-section .col-md-12 > p, .product_demo .container p) {
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        color: #616161 !important;
    }

    /* =====================================================================
       SECTION SPACING: every section gets --section-space above and below.
       The theme's own spacing is cleared first, so the gaps are all equal.
       ===================================================================== */
    body:not(#_) .cl :is(#application, .software-screen-section, .solution-area, .video-home, #pricing_table, .product_demo) {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-top: var(--section-space) !important;
        padding-bottom: var(--section-space) !important;
    }
    body:not(#_) .cl #overview {
        margin: 0 !important;
        padding-top: var(--section-space) !important;
        padding-bottom: 0 !important;
    }
    body:not(#_) .cl .welcome-content {
        margin: 0 !important;
        padding: 0 0 var(--section-space) !important;
    }
    body:not(#_) .cl .product_demo { min-height: 0; }

    body:not(#_) .cl :is(.solution-content, .pricing-section, .video-container, .title-block, .riven-heading, .refresh-phone-content) {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }
    body:not(#_) .cl .main-title {
        margin: 0 0 30px !important; /* GAP between a heading and the cards below it */
        padding: 0 !important;
    }
    body:not(#_) .cl .align-items-center .main-title { margin-bottom: 0 !important; }
    body:not(#_):not(#__) .cl :is(.main-title > h3, .main-title > p, .software-screen-section .col-md-12 > p) { margin-bottom: 0 !important; }
    body:not(#_):not(#__) .cl .riven-container .wpb_text_column:last-child p { margin-bottom: 0 !important; }

    /* last item of a section: no extra space below it */
    .cl #application > .spacer-100:last-child { display: none; }
    body:not(#_):not(#__) .cl :is(.rt-caption, #application .desc h3) { margin-bottom: 0 !important; }
    body:not(#_):not(#__) .cl .rt-caption { margin-top: 14px !important; }
    .cl .cl-cards { margin-bottom: -30px; }
    .cl .rt-cards { margin-bottom: -20px; }
    .cl .pricing-row { margin-bottom: -30px; }

    /* image and text centred against each other */
    body:not(#_) .cl .software-screen-section .align-items-center img { display: block; height: auto !important; }
    @media (min-width: 992px) {
        .cl .software-screen-section .align-items-center { display: flex; align-items: center; }
        .cl .software-screen-section .align-items-center::before,
        .cl .software-screen-section .align-items-center::after { display: none; }
        .cl .software-screen-section .align-items-center > [class*="col-"] { float: none; }
    }
    @media (max-width: 991px) {
        .cl .software-screen-section .align-items-center > [class*="col-"] { margin-bottom: 0; }
        .cl .software-screen-section .align-items-center > [class*="col-"] + [class*="col-"] { margin-top: 25px; }
    }

    /* PHONES AND TABLETS: same style as the Industries page */
    @media (max-width: 991px) {
        /* the same left and right margin for every section below the banner */
        body:not(#_) .cl .product_demo {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        body:not(#_) .cl .container {
            padding-left: var(--side-space) !important;
            padding-right: var(--side-space) !important;
        }

        body:not(#_) .cl .container > .row {
            margin-left: -15px !important;
            margin-right: -15px !important;
        }

        body:not(#_) .cl .container > .row > [class*="col-"] {
            padding-left: 15px !important;
            padding-right: 15px !important;
        }

        body:not(#_) .cl .main-title {
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        /* picture first, then the heading and text (Analytics Dashboard, Anti-Counterfeit Intelligence) */
        .cl .software-screen-section .align-items-center {
            display: flex;
            flex-direction: column;
        }

        body:not(#_) .cl .software-screen-section .align-items-center > .img-first {
            order: -1;
            margin-top: 0;
            margin-bottom: 25px;
        }
    }

    /* phones: pricing cards fill the width, one below the other */
    @media (max-width: 767px) {
        body:not(#_) .cl .pricing-row > .pricing-col { width: 100%; }
    }

    /* "PLATFORM FEATURES" ON PHONES: icon and heading on one line, text below (same as Complete Solutions on the home page) */
    @media (max-width: 767px) {
        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-single-content {
            display: grid !important;
            grid-template-columns: 32px minmax(0, 1fr);
            column-gap: 12px; /* SPACE BETWEEN ICON AND HEADING */
            row-gap: 10px; /* SPACE BETWEEN HEADING AND TEXT */
            align-items: center;
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            margin: 0 0 32px !important; /* SPACE BETWEEN THE SIX ITEMS */
            padding: 0 !important;
            border: 0 !important;
            text-align: left !important;
        }

        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-single-content::before,
        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-single-content::after,
        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-single-content > a { display: none !important; } /* the links are empty */

        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-single-content > :is(span, h3, p) {
            position: static !important;
            float: none !important;
            transform: none !important;
            width: auto !important;
            height: auto !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            text-align: left !important;
        }

        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-single-content > span { grid-area: 1 / 1; display: block !important; line-height: 1 !important; }
        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-single-content > h3 { grid-area: 1 / 2; }
        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-single-content > p { grid-area: 2 / 1 / auto / -1; }

        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-single-content > span i {
            position: static !important;
            display: block !important;
            width: auto !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            font-size: 30px !important; /* ICON SIZE */
            line-height: 1 !important;
        }

        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-content .row > div { margin-bottom: 0 !important; }
        body:not(#_):not(#__):not(#___) .cl .solution-area .solution-content .row > div:last-child .solution-single-content { margin-bottom: 0 !important; }
    }

    /* PRODUCT SERIALIZATION + ANTI-COUNTERFEIT INTELLIGENCE IMAGES:
       always the same size as the Interactive Dashboard image */
    .cl .same-size { position: relative; }
    body:not(#_):not(#__) .cl .same-size .same-size-guide {
        width: 100% !important;
        height: auto !important;
        visibility: hidden;
    }
    body:not(#_):not(#__) .cl .same-size .same-size-photo {
        position: absolute;
        top: 0;
        left: 0;
        width: 100% !important;
        height: 100% !important;
        object-fit: cover;
        object-position: center; /* PART SHOWN: center, top or bottom */
    }

    /* IMAGE ZOOM: click a picture to open it full size (same as the Industries page) */
    .cl .zoomable {
        cursor: zoom-in;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .cl .zoomable:hover {
        transform: scale(1.02);
        box-shadow: 0 16px 48px rgba(122, 13, 125, 0.28) !important;
    }

    .img-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background: rgba(10, 10, 10, 0.88);
        opacity: 0;
        visibility: hidden;
        transition: opacity .3s ease, visibility .3s ease;
    }

    .img-modal.open {
        opacity: 1;
        visibility: visible;
    }

    .img-modal-figure {
        margin: 0;
        max-width: 100%;
        max-height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        transform: scale(.94);
        transition: transform .3s ease;
    }

    .img-modal.open .img-modal-figure {
        transform: scale(1);
    }

    .img-modal-figure img {
        display: block;
        max-width: 92vw;
        max-height: 82vh;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 24px 70px rgba(0, 0, 0, 0.6);
    }

    .img-modal-caption {
        font-family: 'Raleway', sans-serif;
        margin-top: 14px;
        color: #e8e8e8;
        font-size: 14px;
        text-align: center;
        max-width: 760px;
    }

    .img-modal-close {
        position: absolute;
        top: 18px;
        right: 22px;
        width: 44px;
        height: 44px;
        border: 0;
        border-radius: 50%;
        background: #fff;
        color: #000000;
        font-size: 35px;
        line-height: 44px;
        text-align: center;
        cursor: pointer;

    }

    .img-modal-close:hover {
        background: #f9f9f9;

    }

    body.img-modal-open {
        overflow: hidden;
    }

    @media (prefers-reduced-motion: reduce) {

        .img-modal,
        .img-modal-figure,
        .cl .zoomable {
            transition: none;
        }
    }

    /* CORNERS */
    body:not(#_) .cl :is(.software-screen-section img, .rt-img, #application .wp-post-image, .pricing-table-content) {
        border-radius: var(--radius) !important;
    }
    body:not(#_) .cl .pricing-table-head,
    body:not(#_) .cl .pricing-head-top { border-radius: var(--radius) var(--radius) 0 0 !important; }
    body:not(#_) .cl .pricing-table-inner-content { border-radius: 0 0 var(--radius) var(--radius) !important; }
</style>

<div class="cl">

{{-- HERO (same style as the Industries page banner) --}}
<section class="ind26-hero" id="ind26-hero">
    <div class="ind26-bg" style="--bg:url('{{ asset('dist/images/cloud_dashboard3.webp') }}'); --bg-phone:url('{{ asset('dist/images/cloud_banner_small.webp') }}');"></div>
    <div class="ind26-veil"></div>

    <div class="ind26-inner">
        <div class="ind26-card">

            {{-- Card: text and buttons sit inside the soft white card --}}
            <div class="ind26-textbox ind26-in" style="animation-delay:.2s">
                <p class="ind26-eyebrow ind26-in" style="animation-delay:.2s">One Platform. Every Stakeholder. Zero Counterfeits.</p>

                <h1 class="ind26-title ind26-in" style="animation-delay:.4s">
                    Cloud-Based <span>Product Tracking</span>
                </h1>

                <p class="ind26-text ind26-in" style="animation-delay:.6s">
                    Serialize every product unit with a unique QR code. Track its complete journey<br>
                    from manufacturer to end consumer &mdash; accessible by brands, inspectors, and governments.
                </p>

                {{-- Buttons --}}
                <div class="ind26-btns ind26-in" style="animation-delay:.8s; margin-top:28px;">
                    <a class="ind26-btn ind26-btn-dark" href="#overview" id="hero-explore">Explore More &darr;</a>
                    <a class="ind26-btn ind26-btn-light" href="{{ route('demo-schedule-create') }}">Schedule Cloud Demo</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- the content -->
<div id="overview" class="welcome-area" style="background-color:#fff">
    <!-- MAIN TITLE AREA -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="main-title wow zoomIn">
                    <h2>Cloud-Powered <span>Traceability Platform</span></h2>
                    <h3>Cloud-Based Product Serialization, Authentication & Supply Chain Traceability</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="welcome-content">
        <div class="container">
            <div class="row cl-cards">
                <!-- ITEM 1 -->
                <div class="col-sm-3 col-md-3 wow fadeInLeft">
                    <div class="welcome-single-content cl-card text-center">
                        <span class="num">01. Verify</span>
                        <h3>Anti-Counterfeiting</h3>
                        <p>
                            Detect suspicious scans and diversion risks with advanced analytics for faster enforcement response and stronger supply chain protection.
                        </p>
                    </div>
                </div>
                <!-- ITEM 2 -->
                <div class="col-sm-3 col-md-3 wow fadeInDown">
                    <div class="welcome-single-content cl-card text-center">
                        <span class="num">02. Trace</span>
                        <h3>Supply Chain Visibility</h3>
                        <p>
                            Track legitimate products with real-time supply chain transparency on one unified platform for governments, brands, and distributors.
                        </p>
                    </div>
                </div>
                <!-- ITEM 3 -->
                <div class="col-sm-3 col-md-3 wow fadeInUp">
                    <div class="welcome-single-content cl-card text-center">
                        <span class="num">03. Observe</span>
                        <h3>Real-Time Fraud Alerts</h3>
                        <p>
                            Flag abnormal scans, geo-location anomalies, and product diversion risks with instant intelligence for brands and enforcement agencies.
                        </p>
                    </div>
                </div>
                <!-- ITEM 4 -->
                <div class="col-sm-3 col-md-3 wow fadeInRight">
                    <div class="welcome-single-content cl-card text-center">
                        <span class="num">04. Unify</span>
                        <h3>GS1 Compliant</h3>
                        <p>
                            Enable governments to prevent illicit trade, secure tax revenues, and help brands protect markets while driving innovation and economic growth.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Industries Section -->
    <div id="application" class="refresh-phone padding-content">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="title-block">
                        <div class="riven-heading text-center" data-sr="enter top wait 0.3s">
                            <h2>
                                Unified Blockchain Platform for <span>Complete Supply Chain Visibility</span>
                            </h2>
                        </div>
                    </div>
                    <div class="refresh-phone-content">
                        <div class="text-desc">
                            <p class="text-center">
                                Tracesci's cloud-based Track & Trace platform provides end-to-end product authentication, real-time visibility, and blockchain-backed traceability. Unique QR codes enable instant verification and secure monitoring throughout the supply chain.
                            </p>
                        </div>
                        <p class="subhead text-center">Industries We Serve</p>
                    </div>
                    <div class="spacer-100"></div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 0.3s">
                    <div class="thumbnail-game text-center">
                        <img height="150" src="{{asset('web/images/fmcg.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="Apparel" />
                    </div>
                    <div class="desc text-center">
                        <h3>FMCG</h3>
                    </div>
                </div>
                <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 0.6s">
                    <div class="thumbnail-game text-center">
                        <img height="150" src="{{asset('web/images/dairy.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="Food" />
                    </div>
                    <div class="desc text-center">
                        <h3>Dairy</h3>
                    </div>
                </div>
                <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 0.9s">
                    <div class="thumbnail-game text-center">
                        <img height="150" src="{{asset('web/images/chemicals.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="Automobile" />
                    </div>
                    <div class="desc text-center">
                        <h3>Chemicals</h3>
                    </div>
                </div>
                <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 1.2s">
                    <div class="thumbnail-game text-center">
                        <img height="150" src="{{asset('web/images/textiles.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="Tobacco" />
                    </div>
                    <div class="desc text-center">
                        <h3>Textiles</h3>
                    </div>
                </div>
                <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 0.9s">
                    <div class="thumbnail-game text-center">
                        <img height="150" src="{{asset('web/images/packaging.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="Pharma" />
                    </div>
                    <div class="desc text-center">
                        <h3>Packaging</h3>
                    </div>
                </div>
                <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 1.2s">
                    <div class="thumbnail-game text-center">
                        <img height="150" src="{{asset('web/images/warehousing.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="Beverages" />
                    </div>
                    <div class="desc text-center">
                        <h3>Warehousing</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="spacer-100"></div>
    </div>
</div>

<!-- Dashboard Screenshot Section -->
<div class="software-screen-section" style="padding: 60px 0; background: #fff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="main-title wow fadeInLeft">
                    <h2>Interactive <span>Analytics Dashboard</span></h2>
                    <p>
                        Get a real-time, bird's-eye view of your entire product ecosystem from one centralized dashboard.
                        Monitor live serialization status, track active shipments, generate enforcement reports,
                        visualise geo-location data and receive instant fraud alerts — all accessible by
                        manufacturers, brand owners, inspectors and government authorities from any device.
                    </p>
                </div>
            </div>
            <div class="col-md-6 wow fadeInRight img-first">
                <img src="{{ asset('dist/images/analytics.webp') }}" alt="Tracesci Dashboard Screenshot" class="zoomable" style="width:100%; height:80%; border-radius:8px; box-shadow: 0 10px 40px rgba(122,13,125,0.15);">
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="solution-area" style="background-color: #f5f5f5;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="main-title wow zoomIn">
                    <h2>Platform <span>Features</span></h2>
                    <h3>Cloud, Mobile & Software — Everything to Secure Your Supply Chain</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="solution-content">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content solution-single-content-no-border wow fadeInLeft">
                        <h3>Encrypted QR Authentication</h3>
                        <p>Every product unit is assigned a cryptographically unique QR or barcode label at the point of manufacture. Codes are activated in real time on the production line and registered on an immutable blockchain record...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-Antenna2"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content wow fadeInUp">
                        <h3>Advanced Brand Protection</h3>
                        <p>Non-additive digital authentication secures your packaging without modifying your existing production line. Eliminate revenue loss from counterfeits and build lasting consumer trust in your brand...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-Shield"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content wow fadeInRight">
                        <h3>Stakeholder Mobile Applications</h3>
                        <p>Dedicated Android and iOS apps for consumers to verify authenticity, and for inspectors to perform quick field audits. Works online and offline. Consumers can also report counterfeit products directly through the app...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-MessageLeft"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content solution-single-content-no-border wow fadeInLeft">
                        <h3>Complete Supply Traceability</h3>
                        <p>Track every product from raw material intake through manufacturing, packaging, distribution and last-mile delivery. Each checkpoint is immutably recorded — accessible to all authorised stakeholders in real time...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-Chart"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content wow fadeInUp">
                        <h3>Regulatory Compliance Management</h3>
                        <p>Stay ahead of government traceability mandates. Our GS1-compliant platform supports compliance requirements across pharma, food, tobacco and more — with quick report generation built for enforcement agencies...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-Tools"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content wow fadeInRight">
                        <h3>Integrated Hardware Connectivity</h3>
                        <p>Plug directly into your existing printing, labelling and conveyor systems. Compatible with vision inspection cameras, high-speed production lines and all major barcode formats — no production disruption...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-Puzzle"></i></span>
                    </div>
                </div>
            </div>
            <!-- Serialization Feature Highlight -->

        </div>
    </div>
</div>
<div class="software-screen-section" style="padding: 60px 0; background-color:#fff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 wow fadeInLeft">
                {{-- same size as the Interactive Analytics Dashboard image: the hidden copy of that image sets the size --}}
                <div class="same-size">
                    <img class="same-size-guide" src="{{ asset('dist/images/analytics.webp') }}" alt="" aria-hidden="true">
                    <img class="same-size-photo zoomable" src="{{ asset('dist/images/serial2.webp') }}" alt="Product Serialization Screenshot" style="border-radius:8px; box-shadow: 0 10px 40px rgba(122,13,125,0.15);">
                </div>
            </div>
            <div class="col-md-6 wow fadeInRight" style="padding-left:40px;">
                <div class="main-title text-left">
                    <h2>Product <span>Serialization at Scale</span></h2>
                    <p>
                        Assign a tamper-evident digital identity to every unit you produce — from a single carton
                        to millions of SKUs. The serialization module integrates directly with your label supplier
                        and printing hardware, generates codes on demand, and activates them in real time as
                        products roll off the line. Scalable infrastructure handles large SKU volumes with ease.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Video Section -->
<div class="video-home" style="width: auto;">
    <div class="riven-container container video-container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="wpb_text_column wpb_content_element">
                    <div class="wpb_wrapper">
                        <p>
                            <a class="fancybox btn-play" title="Watch Tracesci in action" href="{{asset('web/videos/tracesci_storyboard.mp4')}}" data-type="iframe">
                                Watch Now
                            </a>
                        </p>
                    </div>
                </div>
                <div class="title-block">
                    <div class="riven-heading text-center">
                        <h2>Make Every Consumer <span>a Brand Protector</span></h2>
                    </div>
                </div>
                <div class="wpb_text_column wpb_content_element">
                    <div class="wpb_wrapper">
                        <p>
                            Counterfeiting costs global businesses over $4 trillion a year. With Tracesci, every consumer who scans
                            a QR code becomes an active participant in brand protection — verifying authenticity, reporting fakes
                            and connecting with the brands they trust. Affordable for manufacturers of every size, from startups to enterprises.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Real-Time Tracking Screenshots -->
<div class="software-screen-section" style="padding: 60px 0; background-color:#fff">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center wow zoomIn" style="margin-bottom:40px;">
                <h2>Real-Time <span>Supply Chain Visibility</span></h2>
                <p>
                    Know exactly where every product is at every moment. From the instant a QR code is
                    activated on the production line to the moment a consumer or inspector scans it for
                    verification — every event is geo-tagged, timestamped and tamper-proof on the blockchain.
                    Accessible by all authorised stakeholders in real time.
                </p>
            </div>
        </div>
        <div class="row rt-cards">
            <div class="col-md-4 wow fadeInLeft">
                <img src="{{ asset('dist/images/location-tracking.webp') }}" alt="Live GPS Tracking" class="rt-img zoomable">
                <p class="subhead rt-caption">Point to Point Tracking</p>
            </div>
            <div class="col-md-4 wow fadeInUp">
                <img src="{{ asset('dist/images/scan_history4.webp') }}" alt="Scan History Timeline" class="rt-img zoomable">
                <p class="subhead rt-caption">Full Scan History Timeline</p>
            </div>
            <div class="col-md-4 wow fadeInRight">
                <img src="{{ asset('dist/images/bbchain3.webp') }}" alt="Blockchain Verification Ledger" class="rt-img zoomable">
                <p class="subhead rt-caption">Immutable Blockchain Ledger</p>
            </div>
        </div>
    </div>
</div>

<!-- Pricing Section -->

<!-- Pricing Section -->
<section id="pricing_table" class="pricing-table-section grey-bg">
    <!-- MAIN TITLE AREA -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="main-title wow zoomIn">
                    <h2>Flexible <span>Pricing Plans</span></h2>
                    <h3>Explore Plans Designed to Deliver Maximum Value and Convenience for Your Business</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="container pricing-section">
        <div class="row pricing-row">
            @foreach(getPlan() as $plan)
            <div class="col-lg-4 col-md-6 col-sm-12 d-flex pricing-col">
                <div class="pricing-table-content pricing-card text-center wow fadeInLeft w-100">
                    <div class="pricing-table-head">
                        <div class="pricing-head-top">
                            <span>{{ $plan->title }}</span>
                        </div>
                        <div class="pricing-head-content">
                            <span>
                                @if ($country == 'India')
                                &#8377; {{ $plan->price_inr }}/-
                                @else
                                $ {{ $plan->price_usd }}
                                @endif
                                <br>
                                <span>Monthly</span>
                            </span>
                        </div>
                    </div>
                    <div class="pricing-table-inner-content">
                        <div class="pricing-table-title">
                            <strong>Credits:</strong> {{ $plan->credits }}
                        </div>
                        <div class="pricing-table-list">
                            <div class="plan-description">
                                <ul>
                                    {!! $plan->description !!}
                                </ul>
                            </div>
                            <div class="all-link pricinig-bottom-btn text-center mt-auto">
                                <a href="{{ route('register-view') }}">
                                    Sign Up Now <i class="fa fa-long-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="pricing-table-self">
        <img src="{{asset('dist/images/pricing-table-self.png')}}">
    </div>
</section>
<!-- Analytics & Reporting Section -->
<div class="software-screen-section" style="padding: 60px 0; background-color:#fff">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 wow fadeInLeft" style="padding-right:40px;">
                <div class="main-title text-left">
                    <h2>Analytics & <span>Anti-Counterfeit Intelligence</span></h2>
                    <p>
                        Data is your most powerful weapon against counterfeiting. Tracesci's analytics engine
                        surfaces geo-location heat maps, consumer scanning behaviour and behavior-based fraud
                        signals — revealing exactly where fakes are entering your supply chain and which markets
                        are most at risk, so brands, inspectors and governments can act fast.
                    </p>
                </div>
            </div>
            <div class="col-md-6 wow fadeInRight img-first">
                {{-- same size as the Interactive Analytics Dashboard image --}}
                <div class="same-size">
                    <img class="same-size-guide" src="{{ asset('dist/images/analytics.webp') }}" alt="" aria-hidden="true">
                    <img class="same-size-photo zoomable" src="{{ asset('dist/images/analytics_2.webp') }}" alt="Tracesci Analytics Dashboard" style="border-radius:8px; box-shadow: 0 10px 40px rgba(122,13,125,0.15);">
                </div>
            </div>
        </div>
    </div>
    <x-notification></x-notification>
    <!-- </div> -->
</div>
<div class="product_demo">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!-- <div class="demo-badge">
Elite4 High-Speed Inkjet System
</div> -->
                <h2>
                    Blockchain-Powered Product <span>Traceability & Authentication</span>
                </h2>
                <p>
                    Tracesci Cloud Solution enables secure product serialization, anti-counterfeit
                    verification, mobile authentication, and end-to-end supply chain traceability
                    through a scalable blockchain-powered platform built for modern manufacturers,
                    regulators, and global distribution networks.
                </p>
                <div class="demo-actions">
                    <a href="{{route('demo-schedule-create')}}" class="enterprise-btn">
                        Schedule Cloud Demo
                        <i class="fa fa-long-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</div><!-- /.cl -->

{{-- IMAGE LIGHTBOX MODAL --}}
<div class="img-modal" id="imgModal" role="dialog" aria-modal="true" aria-label="Image preview" aria-hidden="true">
    <button type="button" class="img-modal-close" id="imgModalClose" aria-label="Close image preview">&times;</button>
    <figure class="img-modal-figure">
        <img src="" alt="" id="imgModalImg">
        <figcaption class="img-modal-caption" id="imgModalCaption"></figcaption>
    </figure>
</div>
@endsection

@section('script')
<script type="text/javascript">
    cash(function() {
        async function contact() {
            cash('.contact__input').removeClass('border-theme-6')
            cash('.contact__input-error').html('')
            cash('#contactError').addClass('hidden')
            let name = cash('#name').val()
            let email = cash('#email').val()
            let mobile = cash('#mobile').val()
            let message = cash('#message').val()
            cash('#contactwait').removeClass('hidden')
            axios.post('{{ url("send_inquiry") }}', {
                name: name,
                email: email,
                mobile: mobile,
                message: message
            }).then(res => {
                cash('#contactSuccess').removeClass('hidden')
                cash('#contactError').addClass('hidden')
                cash('#contactwait').addClass('hidden')
                setTimeout(() => {
                    window.location.reload()
                }, 3000)
            }).catch(err => {
                cash('#contactError').removeClass('hidden')
                cash('#contactSuccess').addClass('hidden')
                cash('#contactwait').addClass('hidden')
                cash('#btn-contact').html('Submit')
                if (err.response.data.errors) {
                    for (const [key, val] of Object.entries(err.response.data.errors)) {
                        cash(`#${key}`).addClass('border-theme-6')
                        cash(`#error-${key}`).html(val)
                    }
                }
            })
        }
        cash('#contact_form').on('keyup', function(e) {
            if (e.keyCode === 13) {
                contact()
            }
        })
        cash('#btn-contact').on('click', function() {
            contact()
        })
    })
</script>
<script>
    // "Explore More": smooth scroll to the first section
    (function() {
        var btn = document.getElementById('hero-explore');
        var target = document.getElementById('overview');
        if (!btn || !target) return;
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        });
    })();
</script>
<script>
    // Image lightbox: click a picture to view it full size
    (function() {
        var modal = document.getElementById('imgModal');
        var modalImg = document.getElementById('imgModalImg');
        var caption = document.getElementById('imgModalCaption');
        var closeBtn = document.getElementById('imgModalClose');
        var lastFocus = null;

        function openModal(img) {
            lastFocus = document.activeElement;
            modalImg.src = img.currentSrc || img.src;
            modalImg.alt = img.alt || '';
            caption.textContent = img.alt || '';
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('img-modal-open');
            closeBtn.focus();
        }

        function closeModal() {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('img-modal-open');
            if (lastFocus && lastFocus.focus) lastFocus.focus();
        }

        document.querySelectorAll('.cl .zoomable').forEach(function(img) {
            img.setAttribute('tabindex', '0');
            img.setAttribute('role', 'button');
            img.addEventListener('click', function() {
                openModal(img);
            });
            img.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openModal(img);
                }
            });
        });

        closeBtn.addEventListener('click', closeModal);

        // Click on the dark backdrop (not the image) closes it
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
        });
    })();
</script>
@endsection