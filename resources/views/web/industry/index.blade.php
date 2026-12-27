@extends('web.layouts.app')
@section('content')
<style>
    /* SECTION SPACING: top and bottom space for every section on this page.
       Change this one value to adjust all sections together. */
    :root {
        --section-space: 110px;
        --btn-radius: 8px; /* BUTTON CORNERS: one value for every button on this page */
    }

    .product_demo {
        background: #fff;
        padding: var(--section-space) 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .product_demo .container {
        position: relative;
        z-index: 2;
    }

    .product_demo h2 {
        margin-top: 0;
    }

    .product_demo .demo-actions {
        margin: 0;
    }

    .product_demo h2 {
        color: #000000;
        font-weight: 800;
        font-size: 28px;
        line-height: 1.15;
        margin-bottom: 24px;
        position: relative;
        letter-spacing: -1px;
    }

    .product_demo p {
        color: #000000;
        font-size: 15px;
        line-height: 1.9;
        max-width: 760px;
        margin: 0 auto 45px;
    }

    .product_demo .enterprise-btn {
        background: #fff;
        color: #7a0d7d !important;
        font-weight: 700;
        font-size: 16px;
        padding: 18px 42px;
        border-radius: var(--btn-radius);
        display: inline-flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        transition: all 0.35s ease;
        position: relative;
        overflow: hidden;
        z-index: 1;
        margin: 6px 8px;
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

    /* Industry cards (overview) */
    .industry-link {
        display: block;
        color: inherit;
        text-decoration: none;
    }

    .industry-link:hover {
        color: inherit;
        text-decoration: none;
    }

    .industry-link .welcome-single-content {
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .industry-link:hover .welcome-single-content {
        transform: translateY(-6px);
        box-shadow: 0 14px 34px rgba(122, 13, 125, 0.15);
    }

    .industry-more {
        display: inline-block;
        margin-top: 12px;
        color: #7a0d7d;
        font-weight: 700;
        font-size: 14px;
    }

    /* Key application chips: white, black text, soft shadow, no border */
    .app-chips {
        margin: 18px 0 22px;
    }

    .app-chips span {
        display: inline-block;
        border: 0;
        color: #000;
        background: #fff;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        margin: 0 10px 12px 0;
        border-radius: var(--btn-radius);
        box-shadow: 0 3px 12px rgba(0, 0, 0, .16); /* CHIP SHADOW: raise .16 for a darker shadow */
    }

    .app-label {
        font-size: 12px;
        letter-spacing: .14em;
        text-transform: uppercase;
        font-weight: 700;
        color: #777;
        margin-top: 20px;
    }

    /* Print modes (CMYK / Monochrome) */
    .print-modes {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin: 14px 0 6px;
    }

    .print-mode {
        flex: 1 1 200px;
        background: #fff;
        border: 1px solid #e5e5e5;
        border-left: 3px solid #7a0d7d;
        border-radius: 4px;
        padding: 14px 16px;
    }

    .print-mode strong {
        display: block;
        font-size: 15px;
        color: #000;
        margin-top: 8px;
    }

    .print-mode small {
        display: block;
        font-size: 13px;
        color: #666;
        line-height: 1.5;
        margin-top: 2px;
    }

    .print-mode .swatches {
        display: flex;
        gap: 4px;
    }

    .print-mode .swatches i {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 1px solid rgba(0, 0, 0, .15);
        display: inline-block;
    }

    .industry-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #7a0d7d;
        color: #fff !important;
        font-size: 14px;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: var(--btn-radius);
        text-decoration: none;
        transition: background .3s ease;
    }

    .industry-cta:hover {
        background: #5a0a5c;
    }

    .industry-img {
        width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 10px 40px rgba(122, 13, 125, 0.15);
    }

    .industry-section {
        padding: var(--section-space) 0;
        scroll-margin-top: 90px;
    }

    .sub-list {
        color: #000;
        font-size: 15px;
        padding-left: 25px;
        line-height: 2;
        font-family: 'Raleway', sans-serif;
    }

    .sub-list li {
        list-style: disc;
    }

    .vdp-box {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        padding: 34px;
        box-shadow: 0 10px 40px rgba(122, 13, 125, 0.08);
    }

    .vdp-box h3 {
        font-size: 20px;
        font-weight: 800;
        margin: 0 0 18px;
    }

    /* Solutions dropdown (Explore Our Solutions) */
    .sol-dd {
        position: relative;
        display: inline-block;
        margin-right: 12px;
        vertical-align: top;
    }

    .sol-dd>button.industry-cta {
        border: 0;
        cursor: pointer;
    }

    .sol-dd>button i {
        transition: transform .3s ease;
    }

    .sol-dd:hover>button i,
    .sol-dd.open>button i {
        transform: rotate(180deg);
    }

    .sol-dd-menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 240px;
        padding-top: 8px;
        z-index: 60;
        text-align: left;
    }

    .sol-dd:hover .sol-dd-menu,
    .sol-dd:focus-within .sol-dd-menu,
    .sol-dd.open .sol-dd-menu {
        display: block;
    }

    .sol-dd-panel {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.18);
        padding: 8px 0;
    }

    .sol-dd-group {
        display: block;
        padding: 10px 20px 4px;
        font-size: 12px;
        letter-spacing: .12em;
        text-transform: uppercase;
        font-weight: 800;
        color: #111;
        text-decoration: none;
    }

    .sol-dd-group:hover {
        color: #7a0d7d;
        text-decoration: none;
    }

    .sol-dd-link {
        display: block;
        padding: 7px 20px 7px 34px;
        font-size: 14px;
        font-weight: 500;
        color: #444;
        text-decoration: none;
        transition: background .2s ease, color .2s ease;
    }

    .sol-dd-link:hover {
        background: #f5f5f5;
        color: #7a0d7d;
        text-decoration: none;
    }

    .sol-dd-divider {
        height: 1px;
        background: #eee;
        margin: 6px 0;
    }

    /* Product identity band */
    .id-section {
        background: #c9c9c9; /* SECTION BACKGROUND */
        color: #14130f;
        padding: var(--section-space) 0;
        position: relative;
    }

    .id-eyebrow {
        font-size: 12px;
        letter-spacing: .22em;
        text-transform: uppercase;
        font-weight: 700;
        color: #343434;
        margin-bottom: 18px;
    }

    .id-section h2 {
        color: #14130f;
        font-size: 38px;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -.5px;
        margin: 0 0 22px;
    }

    .id-section h2 span {
        color: #7a0d7d;
    }

    .id-section p.id-text {
        color: #343434;
        font-size: 16px;
        line-height: 1.8;
        margin: 0 0 32px;
        max-width: 480px;
    }

    .id-actions .industry-cta.outline {
        background: #fff;
        color: #7a0d7d !important;
        border: 0;
        padding: 12px 25px; /* 1px more each side, so the size stays the same without the border */
    }

    .id-actions .industry-cta.outline:hover {
        background: #7a0d7d;
        color: #fff !important;
    }

    .id-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1px;
        background: #bdbdbd; /* thin lines between the cards */
        border-radius: 8px;
        overflow: hidden;
    }

    .id-tile {
        padding: 28px 24px 30px;
        background: #fff; /* CARD BACKGROUND */
        transition: background .3s ease;
        min-height: 190px;
    }

    .id-tile:hover {
        background: #7a0d7d;
    }

    .id-tile .num {
        display: block;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .12em;
        color: #7a0d7d;
        margin-bottom: 26px;
        transition: color .3s ease;
    }

    .id-tile:hover .num {
        color: #fff;
    }

    .id-tile h3 {
        color: #14130f;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.25;
        margin: 0 0 8px;
    }

    .id-tile p {
        color: #5c5a52;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
        transition: color .3s ease;
    }

    .id-tile:hover p {
        color: #fff;
    }

    @media (max-width: 991px) {
        .id-section {
            padding: var(--section-space) 0;
        }

        .id-section h2 {
            font-size: 30px;
        }

        .id-grid {
            grid-template-columns: repeat(2, 1fr);
            margin-top: 40px;
        }
    }

    @media (max-width: 480px) {
        .id-grid {
            grid-template-columns: 1fr;
        }

        .id-tile {
            min-height: 0;
        }
    }

    /* Moving industries bar */
    .marquee {
        overflow: hidden;
        width: 100%;
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
        mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
    }

    .marquee-track {
        display: flex;
        width: max-content;
        animation: marqueeMove 30s linear infinite;
    }

    .marquee:hover .marquee-track {
        animation-play-state: paused;
    }

    .marquee-item {
        flex: 0 0 auto;
        width: 220px;
        margin: 0 14px;
        text-align: center;
    }

    .marquee-item img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(122, 13, 125, 0.12);
    }

    .marquee-item h3 {
        margin: 14px 0 0;
        font-size: 18px;
        font-weight: 700;
    }

    @keyframes marqueeMove {
        from {
            transform: translateX(0);
        }

        to {
            transform: translateX(-50%);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .marquee-track {
            animation: none;
        }
    }

    .industry-cta.outline {
        background: #fff;
        color: #7a0d7d !important;
        border: 1px solid #7a0d7d;
    }

    .industry-cta.outline:hover {
        background: #7a0d7d;
        color: #fff !important;
    }

    /* Image lightbox (click-to-zoom) */
    .industry-img.zoomable {
        cursor: zoom-in;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .industry-img.zoomable:hover {
        transform: scale(1.02);
        box-shadow: 0 16px 48px rgba(122, 13, 125, 0.28);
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
        .industry-img.zoomable {
            transition: none;
        }
    }
    /* SOLUTIONS (industry cards): same top/bottom space as the other sections (--section-space).
       The theme's own spacing is reset first, so only --section-space applies. */
    #overview {
        padding-top: var(--section-space) !important;
        padding-bottom: 0 !important;
        margin: 0 !important;
    }

    #overview > .container .main-title {
        margin-top: 0 !important;
        padding-top: 0 !important;
        /* GAP between the heading and the cards: lower to bring them closer */
        margin-bottom: 30px !important;
        padding-bottom: 0 !important;
    }

    #overview > .container .main-title h3 {
        margin-bottom: 0 !important;
    }

    #overview .welcome-content {
        margin: 0 !important;
        padding-top: 0 !important;
        padding-bottom: var(--section-space) !important;
    }

    #overview .welcome-content .row {
        margin-bottom: 0 !important;
    }

    #overview .welcome-single-content {
        margin-bottom: 0 !important;
        /* CARD PADDING: space inside each card (top/bottom, left/right) */
        padding: 32px 24px !important;
    }

    @media (max-width: 991px) {
        #overview .welcome-single-content {
            padding: 26px 18px !important;
        }
    }

    /* phones: the cards stack, so keep a small gap between them */
    @media (max-width: 767px) {
        #overview .welcome-content [class*="col-"] + [class*="col-"] .welcome-single-content {
            margin-top: 20px !important;
        }
    }

    /* ALL INDUSTRY SECTIONS (Wood, Pharma, Foam, Packaging, VDP):
       equal space above and below. Image and text are centred against each other,
       so only the section's padding (--section-space) sets the top and bottom space. */
    .industry-section .main-title {
        margin-top: 0 !important;
        padding-top: 0 !important;
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }

    .industry-section .main-title h2 {
        margin-top: 0 !important;
    }

    .industry-section .industry-img,
    .industry-section .vdp-box {
        display: block;
        margin-top: 0;
        margin-bottom: 0;
    }

    @media (min-width: 992px) {
        .industry-section .row {
            display: flex;
            align-items: center;
        }

        .industry-section .row:before,
        .industry-section .row:after {
            display: none;
        }

        .industry-section .row > [class*="col-"] {
            float: none;
        }
    }

    /* phones/tablets: columns stack, small gap between them */
    @media (max-width: 991px) {
        .industry-section .row > [class*="col-"] + [class*="col-"] {
            margin-top: 25px;
        }
    }

    /* PHONES AND TABLETS: picture first, then the heading and text (Pharma, Packaging), same as Wood and Foam */
    @media (max-width: 991px) {
        :is(#pharmaceutical, #corrugation) .row {
            display: flex;
            flex-direction: column;
        }

        :is(#pharmaceutical, #corrugation) .row > [class*="col-"] {
            width: 100%;
        }

        :is(#pharmaceutical, #corrugation) .row > .img-fit {
            order: -1;
            margin-top: 0 !important;
            margin-bottom: 25px;
        }
    }

    /* PHONES AND TABLETS: the same left and right margin for every section below the banner */
    :root { --side-space: 15px; }
    @media (max-width: 767px) {
        :root { --side-space: 24px; } /* SIDE SPACE ON PHONES: left and right, change this one value */
    }
    @media (max-width: 991px) {
        body:not(#_) :is(#overview, .industry-section, #other-industries, .product_demo) .container {
            padding-left: var(--side-space) !important;
            padding-right: var(--side-space) !important;
        }

        body:not(#_) :is(#overview, .industry-section, #other-industries, .product_demo) .container > .row {
            margin-left: -15px !important;
            margin-right: -15px !important;
        }

        body:not(#_) :is(#overview, .industry-section, #other-industries, .product_demo) .container > .row > [class*="col-"] {
            padding-left: 15px !important;
            padding-right: 15px !important;
        }

        body:not(#_) .industry-section .main-title {
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        /* bullets start level with the text above them */
        .industry-section .sub-list { padding-left: 18px; }
    }

    /* PHONES: buttons in the centre */
    @media (max-width: 767px) {
        .industry-section .main-title .industry-cta {
            display: flex;
            width: fit-content;
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        /* grey section: both buttons in the centre, 12px apart */
        .id-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .id-actions .sol-dd { margin-right: 0; }
    }

    /* OTHER INDUSTRIES: no extra theme space above the heading */
    #other-industries .title-block,
    #other-industries .riven-heading,
    #other-industries .riven-heading h2 {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }

    /* PICTURE HEIGHT (Wood, Pharma, Foam, Packaging), desktop only:
       the picture starts level with the heading and ends level with the button.
       It follows the text by itself; the picture is cropped to fit, never squashed. */
    @media (min-width: 992px) {
        .industry-section .row > .img-fit {
            position: relative;
            align-self: stretch;
        }

        .industry-section .row > .img-fit .industry-img {
            position: absolute;
            top: 0;
            left: 15px;
            width: calc(100% - 30px) !important;
            max-width: none !important;
            height: 100% !important;
            margin: 0 !important;
            object-fit: cover;
            object-position: center; /* PART SHOWN: center, left, right, top or bottom */
        }

        .industry-section .main-title .industry-cta { vertical-align: top; }
    }

    /* =====================================================================
       INDUSTRIES HERO: same look as the home banner (#bn26-banner)
       ===================================================================== */
    #ind26-hero {
        position: relative;
        width: 100%;
        /* BANNER HEIGHT: 80% of the screen height (change 80vh to adjust).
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

    /* DARK FILM over the image: flat 30% black (raise .3 to darken) */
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
        padding: 30px 15px;
    }

    #ind26-hero .ind26-card {
        position: relative;
        width: 100%;
        max-width: 1130px;
        padding: 20px;
        text-align: center;
    }

    /* frosted whitish panel behind the text only */
    #ind26-hero .ind26-textbox {
        width: fit-content;
        max-width: 100%;
        margin: 0 auto;
        padding: 34px 44px 36px;
        border-radius: var(--btn-radius);
        background: rgba(255, 255, 255, .62); /* CARD COLOUR: lower .62 = more see-through, higher = whiter */
        border: 0;
        box-shadow: 0 16px 40px rgba(0, 0, 0, .25);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
    }

    #ind26-hero .ind26-eyebrow {
        font-family: "Raleway", sans-serif;
        font-size: 17px;
        color: rgba(255, 255, 255, .85);
        margin: 0 0 22px;
    }

    #ind26-hero .ind26-title {
        font-family: "Raleway", sans-serif;
        font-size: 38px;
        line-height: 52px;
        font-weight: 800;
        text-transform: none;
        letter-spacing: 0;
        color: #fff;
        margin: 0 0 26px;
        padding: 0;
    }

    #ind26-hero .ind26-title span {
        color: #e08ee3;
    }

    #ind26-hero .ind26-text {
        font-family: "Raleway", sans-serif;
        font-size: 16px;
        line-height: 30px;
        color: rgba(255, 255, 255, .85);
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
        border-radius: var(--btn-radius);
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
        border-radius: var(--btn-radius);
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

        /* BANNER CARD: left and right margin on phones, same as the sections below (--side-space) */
        #ind26-hero .ind26-inner {
            padding-left: var(--side-space);
            padding-right: var(--side-space);
        }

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
</style>

<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    /* ===== PAGE FONT SYSTEM ===== */
    :root {
        --ts-head: #14130f;
        --ts-body: #5c5a52;
        --ts-accent: #7a0d7d;
        --ts-light: #e08ee3;
        --ts-h1: 44px;
        --ts-h2: 28px; /* SECTION HEADING SIZE (same on tablets and phones) */
        --ts-sub: 17px;
        --ts-card: 20px;
        --ts-text: 15px;
    }

    body:not(#_) :is(#ind26-hero, #overview, .industry-section, #other-industries, .product_demo, #imgModal) *:not(i) {
        font-family: 'Raleway', sans-serif !important;
        font-style: normal !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
    }

    body:not(#_) :is(#ind26-hero, #overview, .industry-section, #other-industries, .product_demo) :is(h1, h2):not(:where(.main-shadow-heading *)) {
        font-size: var(--ts-h2) !important;
        font-weight: 700 !important;
        line-height: 1.25 !important;
        color: var(--ts-head) !important;
    }

    body:not(#_) #ind26-hero h1.ind26-title {
        font-size: var(--ts-h1) !important;
        font-weight: 800 !important;
    }

    body:not(#_) :is(#overview, .industry-section, #other-industries, .product_demo) h2:not(:where(.main-shadow-heading *)) span {
        color: var(--ts-accent) !important;
    }

    body:not(#_) :is(#overview, .industry-section, #other-industries) :is(h3, .welcome-single-content h2) {
        font-size: var(--ts-card) !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
        color: var(--ts-head) !important;
    }

    body:not(#_) .industry-section .print-mode strong {
        font-size: 16px !important;
        font-weight: 700 !important;
        color: var(--ts-head) !important;
    }

    body:not(#_) :is(#overview, .industry-section, #other-industries, .product_demo) :is(p, li) {
        font-size: var(--ts-text) !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        color: var(--ts-body) !important;
    }

    body:not(#_) .industry-section .print-mode small {
        font-size: 13px !important;
        font-weight: 500 !important;
        color: var(--ts-body) !important;
    }

    /* SUBHEADINGS: the line or text under each section heading */
    body:not(#_) :is(#overview, .industry-section, #other-industries, .product_demo) :is(.main-title > h3, .main-title > p, .id-text, .text-desc p),
    body:not(#_):not(#__) .product_demo .container p {
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        color: #616161 !important;
    }

    body:not(#_) #ind26-hero .ind26-text {
        font-size: var(--ts-sub) !important;
        font-weight: 500 !important;
        line-height: 1.7 !important;
        color: var(--ts-body) !important;
    }

    body:not(#_) :is(#ind26-hero, #overview, .industry-section) :is(.ind26-eyebrow, .id-eyebrow, .app-label, .sol-dd-group, .welcome-single-content h3) {
        font-size: 13px !important;
        font-weight: 700 !important;
        letter-spacing: .16em !important;
        text-transform: uppercase !important;
        color: var(--ts-accent) !important;
    }

    body:not(#_) :is(#ind26-hero, #overview, .industry-section, #other-industries) :is(.app-chips span, .ind26-pills a, .industries-text, .sol-dd-link) {
        font-size: 13px !important;
        font-weight: 600 !important;
    }

    body:not(#_) #other-industries p.industries-text {
        color: #fff !important;
    }

    body:not(#_) :is(#ind26-hero, #overview, .industry-section, .product_demo) :is(.industry-cta, .enterprise-btn, .ind26-btn, .industry-more) {
        font-size: 12px !important;
        font-weight: 800 !important;
        letter-spacing: .06em !important;
        text-transform: uppercase !important;
    }

    /* "More Than Track & Trace": dark text on the grey section, white text on a card's purple hover */
    body:not(#_) #overview #application h2 span {
        color: var(--ts-accent) !important;
    }

    body:not(#_) #overview #application :is(.id-eyebrow, .id-text) {
        color: #343434 !important;
    }

    body:not(#_) #overview #application .id-tile:hover :is(h3, p, .num) {
        color: #fff !important;
    }

    /* banner: dark text and #7a0d7d on the whitish panel */
    body:not(#_) #ind26-hero h1.ind26-title span {
        color: var(--ts-accent) !important;
    }

    body:not(#_) #ind26-hero p:is(.ind26-eyebrow, .ind26-text) {
        color: #343434 !important;
    }

    @media (max-width: 991px) {
        :root { --ts-h1: 36px; }
    }

    @media (max-width: 767px) {
        :root { --ts-h1: 30px; --ts-sub: 16px; --ts-card: 18px; }
    }

    @media (max-width: 480px) {
        :root { --ts-h1: 26px; --ts-text: 14px; }
    }
</style>

{{-- HERO (styled like the home banner: soft white see-through panel, Raleway, #7a0d7d highlights) --}}
<section class="ind26-hero" id="ind26-hero">
    <div class="ind26-bg" style="--bg:url('{{ asset('dist/images/industry_banner.webp') }}'); --bg-phone:url('{{ asset('dist/images/industry_banner_mobile.webp') }}');"></div>
    <div class="ind26-veil"></div>

    <div class="ind26-inner">
        <div class="ind26-card">

            {{-- Card: text, industry links and buttons all sit inside the panel --}}
            <div class="ind26-textbox ind26-in" style="animation-delay:.2s">
                <p class="ind26-eyebrow ind26-in" style="animation-delay:.2s">Inkjet Printing. Traceability Software. One Partner.</p>

                <h1 class="ind26-title ind26-in" style="animation-delay:.4s">
                    Expertise from <span>Printing to Traceability</span>
                </h1>

                <p class="ind26-text ind26-in" style="animation-delay:.6s">
                    Software and inkjet printing expertise, built around how your industry works.<br>
                    Here are some of the industries we serve:
                </p>

                {{-- Industry quick links --}}
                <div class="ind26-pills ind26-in" style="animation-delay:.8s">
                    <a href="#wood">Wood</a>
                    <a href="#pharmaceutical">Pharma</a>
                    <a href="#foam">Foam</a>
                    <a href="#corrugation">Packaging</a>
                    <a href="#other-industries">Custom</a>
                </div>

                {{-- Buttons --}}
                <div class="ind26-btns ind26-in" style="animation-delay:1s">
                    <a class="ind26-btn ind26-btn-dark" href="#overview" id="hero-explore">Explore More &darr;</a>
                    <a class="ind26-btn ind26-btn-light" href="{{ route('demo-schedule-create') }}">Book a Technical Demo</a>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- INDUSTRIES OVERVIEW (clickable cards) --}}
<div id="overview" class="welcome-area" style="background-color:#fff; position:relative; z-index:3;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="main-title wow zoomIn">
                   
                    <h2>Solutions  Designed for <span style="color:#7a0d7d">Your Industry</span></h2>
                    <h3>Choose your industry to see how Tracesci applies</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="welcome-content">
        <div class="container">
            <div class="row">

                <div class="col-sm-3 col-md-3">
                    <a href="#wood" class="industry-link">
                        <div class="welcome-single-content wow fadeInLeft text-center">
                            <h3>Wood &amp; Interior</h3>
                            <h2><span>01.</span> Wood</h2>
                            <p>MDF | Plywood | Laminates | Formwork Shuttering</p>
                            <span class="industry-more">View applications &rarr;</span>
                        </div>
                    </a>
                </div>

                <div class="col-sm-3 col-md-3">
                    <a href="#pharmaceutical" class="industry-link">
                        <div class="welcome-single-content wow fadeInDown text-center">
                            <h3>Pharmaceutical</h3>
                            <h2><span>02.</span> Pharma</h2>
                            <p>Serialization | Authentication | Track &amp; Trace</p>
                            <span class="industry-more">View applications &rarr;</span>
                        </div>
                    </a>
                </div>

                <div class="col-sm-3 col-md-3">
                    <a href="#foam" class="industry-link">
                        <div class="welcome-single-content wow fadeInUp text-center">
                            <h3>Foam &amp; Industrial</h3>
                            <h2><span>03.</span> Foam</h2>
                            <p>Variable Data | Identification | Traceability</p>
                            <span class="industry-more">View applications &rarr;</span>
                        </div>
                    </a>
                </div>

                <div class="col-sm-3 col-md-3">
                    <a href="#other-industries" class="industry-link">
                        <div class="welcome-single-content wow fadeInRight text-center">
                            <h3>Other Industries</h3>
                            <h2><span>04.</span> Custom</h2>
                            <p>Customized traceability solutions for your product.</p>
                            <span class="industry-more">Learn more &rarr;</span>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- More than Track & Trace --}}
    <div id="application" class="id-section">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-5 wow fadeInLeft">
                    <div class="id-eyebrow">Print · Identify · Authenticate · Track · Trace</div>
                    <h2>
                        More Than Track &amp; Trace. <span>A Complete Product Identity Solution.</span>
                    </h2>
                    <p class="id-text">
                        From Variable Data Printing to Product Authentication and Track &amp; Trace, Tracesci helps businesses create a unique digital identity for every product.
                    </p>

                    <div class="id-actions">
                        <div class="sol-dd">
                            <button type="button" class="industry-cta" aria-haspopup="true">
                                Explore Our Solutions <i class="fa fa-angle-down"></i>
                            </button>
                            <div class="sol-dd-menu">
                                <div class="sol-dd-panel">
                                    <!-- 1) SOFTWARE -->
                                    <a href="{{ route('cloud-solution') }}" class="sol-dd-group">Software</a>
                                    <a href="{{ route('cloud-solution') }}" class="sol-dd-link">Cloud</a>
                                    <a href="{{ route('enterprise-solution') }}" class="sol-dd-link">Enterprise</a>

                                    <div class="sol-dd-divider"></div>

                                    <!-- 2) EQUIPMENTS -->
                                    <a href="{{ route('product-hyperloop') }}" class="sol-dd-group">Equipments</a>
                                    <a href="{{ route('product-hyperloop') }}" class="sol-dd-link">Hyperloop</a>
                                    <a href="{{ route('product-razor6') }}" class="sol-dd-link">Razor 6</a>
                                    <a href="{{ route('product-elite4') }}" class="sol-dd-link">Elite 4</a>
                                </div>
                            </div>
                        </div>
                        <a href="{{route('demo-schedule-create')}}" class="industry-cta outline">Schedule a Demo</a>
                    </div>
                </div>

                <div class="col-md-7 wow fadeInRight">
                    <div class="id-grid">
                        <div class="id-tile">
                            <span class="num">01</span>
                            <h3>Variable Data Printing</h3>
                            <p>Unique data printed on every item.</p>
                        </div>
                        <div class="id-tile">
                            <span class="num">02</span>
                            <h3>Product Identification</h3>
                            <p>A distinct ID for every product.</p>
                        </div>
                        <div class="id-tile">
                            <span class="num">03</span>
                            <h3>Product Authentication</h3>
                            <p>Verify genuine products with a scan.</p>
                        </div>
                        <div class="id-tile">
                            <span class="num">04</span>
                            <h3>Serialization</h3>
                            <p>Codes managed by item, batch and lot.</p>
                        </div>
                        <div class="id-tile">
                            <span class="num">05</span>
                            <h3>Track &amp; Trace</h3>
                            <p>Follow products through the supply chain.</p>
                        </div>
                        <div class="id-tile">
                            <span class="num">06</span>
                            <h3>Anti-Counterfeit</h3>
                            <p>Spot fakes and misuse early.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


{{-- WOOD --}}
<div id="wood" class="software-screen-section industry-section" style="background:#fff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 wow fadeInLeft img-fit">
                <img src="{{ asset('web/images/wood_interior.webp') }}" alt="Wood and interior panels with variable data marking" class="industry-img zoomable">
            </div>
            <div class="col-md-6 wow fadeInRight" style="padding-left:40px;">
                <div class="main-title text-left">
                    <h2>Wood <span style="color:#7a0d7d;">&amp; Interior</span></h2>
                    <p style="color:#555; font-size:16px; margin-top:15px;">
                        Mark every board with its own identity. Tracesci brings variable data printing and traceability to wood-based panels, so each one can be identified, authenticated and tracked from the factory to the site.
                    </p>
                    <ul class="sub-list">
                        <li>MDF</li>
                        <li>Shuttering / Plywood</li>
                        <li>Mica / Ply</li>
                    </ul>
                    <div class="app-label">Key applications</div>
                    <div class="app-chips">
                        <span>Variable Data</span><span>Product Identification</span><span>QR / Barcode</span><span>Authentication</span><span>Traceability</span>
                    </div>
                    <a href="mailto:wecare@tracesci.in?subject=Wood%20Industry%20Enquiry" class="industry-cta">
                        <i class="fa fa-envelope"></i> Discuss Your Application
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- PHARMACEUTICAL --}}
<div id="pharmaceutical" class="software-screen-section industry-section" style="background:#f5f5f5;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 wow fadeInLeft" style="padding-right:40px;">
                <div class="main-title text-left">
                    <h2>Pharmaceutical <span style="color:#7a0d7d;">Serialization &amp; Authentication</span></h2>
                    <p style="color:#555; font-size:16px; margin-top:15px;">
                        Give every pack a unique code that can be verified and traced. Tracesci supports serialization, batch and lot identification, and authentication to help keep counterfeits out of the pharmaceutical supply chain.
                    </p>
                    <div class="app-label">Key applications</div>
                    <div class="app-chips">
                        <span>Serialization</span><span>QR / 2D Codes</span><span>Product Authentication</span><span>Batch / Lot Identification</span><span>Track &amp; Trace</span><span>Anti-Counterfeit</span>
                    </div>
                    <a href="mailto:wecare@tracesci.in?subject=Pharmaceutical%20Enquiry" class="industry-cta">
                        <i class="fa fa-envelope"></i> Discuss Your Application
                    </a>
                </div>
            </div>
            <div class="col-md-6 wow fadeInRight img-fit">
                {{-- Replace with a dedicated pharma image if you have one --}}
                <img src="{{ asset('dist/images/pharma2.webp') }}" alt="Pharmaceutical serialization and authentication" class="industry-img zoomable">
            </div>
        </div>
    </div>
</div>


{{-- FOAM & INDUSTRIAL --}}
<div id="foam" class="software-screen-section industry-section" style="background:#fff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 wow fadeInLeft img-fit">
                {{-- Add this image to public/dist/images/ --}}
                <img src="{{ asset('dist/images/industry-foam.webp') }}" alt="Variable data marking on foam and industrial products" class="industry-img zoomable">
            </div>
            <div class="col-md-6 wow fadeInRight" style="padding-left:40px;">
                <div class="main-title text-left">
                    <h2>Foam <span style="color:#7a0d7d;">&amp; Industrial Products</span></h2>
                    <p style="color:#555; font-size:16px; margin-top:15px;">
                        Identify each unit as it leaves the line. Tracesci adds variable data, serial numbers and batch information to foam and industrial products, creating a traceable record for every item.
                    </p>
                    <div class="app-label">Key applications</div>
                    <div class="app-chips">
                        <span>Variable Data</span><span>Product Identification</span><span>QR / Barcode</span><span>Serial Numbers</span><span>Batch Information</span><span>Traceability</span>
                    </div>
                    <a href="mailto:wecare@tracesci.in?subject=Foam%20%26%20Industrial%20Enquiry" class="industry-cta">
                        <i class="fa fa-envelope"></i> Discuss Your Application
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- CORRUGATION & PACKAGING --}}
<div id="corrugation" class="software-screen-section industry-section" style="background:#f5f5f5;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 wow fadeInLeft" style="padding-right:40px;">
                <div class="main-title text-left">
                    <h2>Corrugation <span style="color:#7a0d7d;">&amp; Packaging</span></h2>
                    <p style="color:#555; font-size:16px; margin-top:15px;">
                        Turn every carton into a traceable unit. Tracesci prints sharp CMYK colour graphics or crisp monochrome text and codes directly on corrugated cartons and packaging, along with a unique QR code on each one, so every carton can be identified, authenticated and tracked from the line to the customer.
                    </p>

                    <div class="app-label">Print modes</div>
                    <div class="print-modes">
                        <div class="print-mode">
                            <span class="swatches">
                                <i style="background:#00aeef"></i><i style="background:#ec008c"></i><i style="background:#fff200"></i><i style="background:#231f20"></i>
                            </span>
                            <strong>CMYK Colour</strong>
                            <small>Full-colour branding, graphics and codes</small>
                        </div>
                        <div class="print-mode">
                            <span class="swatches">
                                <i style="background:#000"></i>
                            </span>
                            <strong>Monochrome</strong>
                            <small>High-contrast text, barcodes and QR codes</small>
                        </div>
                    </div>

                    <div class="app-label">Key applications</div>
                    <div class="app-chips">
                        <span>Carton Printing</span><span>CMYK &amp; Monochrome</span><span>QR on Carton</span><span>Serial / Batch Numbers</span><span>Product Identification</span><span>Traceability</span>
                    </div>
                    <a href="mailto:connect@tracesci.in?subject=Corrugation%20%26%20Packaging%20Enquiry" class="industry-cta">
                        <i class="fa fa-envelope"></i> Discuss Your Application
                    </a>
                </div>
            </div>
            <div class="col-md-6 wow fadeInRight img-fit">
                <img src="{{ asset('/dist/images/carton4.webp') }}" alt="QR code printed on a corrugated carton" class="industry-img zoomable">
            </div>
        </div>
    </div>
</div>


{{-- VARIABLE DATA PRINTING --}}
<div id="vdp" class="software-screen-section industry-section" style="background:#fff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 wow fadeInLeft" style="padding-right:40px;">
                <div class="main-title text-left">
                    <h2>Variable Data Printing <span style="color:#7a0d7d;">at the Core</span></h2>
                    <p style="color:#555; font-size:16px; margin-top:15px;">
                        Every Tracesci application starts with printing the right data on the right product. Whatever your industry, we can print the information that makes each item unique.
                    </p>
                    <a href="mailto:wecare@tracesci.in?subject=Talk%20to%20an%20Expert" class="industry-cta">
                        <i class="fa fa-comments"></i> Talk to Our Experts
                    </a>
                </div>
            </div>
            <div class="col-md-6 wow fadeInRight">
                <div class="vdp-box">
                    <h3>What we can print</h3>
                    <div class="app-chips" style="margin:0;">
                        <span>QR Codes</span><span>1D / 2D Barcodes</span><span>Serial Numbers</span><span>Unique Product IDs</span><span>Batch Numbers</span><span>Lot Numbers</span><span>Product-Specific Data</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- OTHER INDUSTRIES --}}
<div id="other-industries" class="refresh-phone padding-content" style="background:#f4f4f4; padding:var(--section-space) 0; scroll-margin-top:90px;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="title-block">
                    <div class="riven-heading text-center" data-sr="enter top wait 0.3s">
                        <h2>Other Industries — <span style="color:#7a0d7d">Customized Traceability Solutions</span></h2>
                    </div>
                </div>
                <div class="refresh-phone-content">
                    <div class="text-desc">
                        <p class="text-center">
                            Don't see your industry? Tracesci tailors its printing, identification and traceability solutions to your product, process and goals.
                        </p>
                    </div>
                    <p class="industries-text">Industries We Also Serve</p>
                </div>
                <div class="spacer-100"></div>
            </div>
        </div>
    </div>
    <div class="marquee">
        <div class="marquee-track">
            <div class="marquee-item">
                <img src="{{ asset('/dist/images/apparel3.webp') }}" alt="Apparel">
                <h3>Apparel</h3>
            </div>
            <div class="marquee-item">
                <img src="{{ asset('/dist/images/food_product.webp') }}" alt="Food">
                <h3>Food</h3>
            </div>
            <div class="marquee-item">
                <img src="{{ asset('/dist/images/automobile3.webp') }}" alt="Automobile">
                <h3>Automobile</h3>
            </div>
            <div class="marquee-item">
                <img src="{{ asset('/dist/images/tobbaco2.webp') }}" alt="Tobbacoo">
                <h3>Tobacco</h3>
            </div>
            <div class="marquee-item">
                <img src="{{ asset('/dist/images/pharma_bullet.webp') }}" alt="Pharma">
                <h3>Pharma</h3>
            </div>
            <div class="marquee-item">
                <img src="{{ asset('/dist/images/drink2.webp') }}" alt="Beverages">
                <h3>Beverages</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/apparel3.webp') }}" alt="Apparel">
                <h3>Apparel</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/food_product.webp') }}" alt="Food">
                <h3>Food</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/automobile3.webp') }}" alt="Automobile">
                <h3>Automobile</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/tobbaco2.webp') }}" alt="Tobbacoo">
                <h3>Tobacco</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/pharma_bullet.webp') }}" alt="Pharma">
                <h3>Pharma</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/drink2.webp') }}" alt="Beverages">
                <h3>Beverages</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/apparel3.webp') }}" alt="Apparel">
                <h3>Apparel</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/food_product.webp') }}" alt="Food">
                <h3>Food</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/automobile3.webp') }}" alt="Automobile">
                <h3>Automobile</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/tobbaco2.webp') }}" alt="Tobbacoo">
                <h3>Tobacco</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/pharma_bullet.webp') }}" alt="Pharma">
                <h3>Pharma</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/drink2.webp') }}" alt="Beverages">
                <h3>Beverages</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/apparel3.webp') }}" alt="Apparel">
                <h3>Apparel</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/food_product.webp') }}" alt="Food">
                <h3>Food</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/automobile3.webp') }}" alt="Automobile">
                <h3>Automobile</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/tobbaco2.webp') }}" alt="Tobbacoo">
                <h3>Tobacco</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/pharma_bullet.webp') }}" alt="Pharma">
                <h3>Pharma</h3>
            </div>
            <div class="marquee-item" aria-hidden="true">
                <img src="{{ asset('/dist/images/drink2.webp') }}" alt="Beverages">
                <h3>Beverages</h3>
            </div>
        </div>
    </div>
</div>


{{-- CTA --}}
<div class="product_demo">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>
                    Print. Identify. <span style="color: #7a0d7d;">Authenticate. Track. Trace.</span>
                </h2>
                <p>
                    Whether you make MDF and plywood, pharmaceutical packs, foam products or something entirely different,
                    Tracesci can print unique data on every item and link it to a digital identity you can verify and track.
                    Tell us about your product and your industry, and our team will walk you through a solution that fits
                    your line — from variable data printing and serialization to authentication and track &amp; trace.
                </p>
                <div class="demo-actions">
                    <a href="{{route('demo-schedule-create')}}" class="enterprise-btn">
                        Schedule a Demo
                        <i class="fa fa-long-arrow-right"></i>
                    </a>
                    <!-- <a href="mailto:wecare@tracesci.in" class="enterprise-btn">
                        Get in Touch
                        <i class="fa fa-long-arrow-right"></i>
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</div>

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
<script>
    // Image lightbox: click an industry image to view it full size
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

        document.querySelectorAll('.industry-img.zoomable').forEach(function(img) {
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
<script>
    // Solutions dropdown: tap to open on touch devices, tap outside to close
    document.addEventListener('click', function(e) {
        var dd = document.querySelector('.sol-dd');
        if (!dd) return;
        if (e.target.closest('.sol-dd > button')) {
            dd.classList.toggle('open');
        } else if (!e.target.closest('.sol-dd')) {
            dd.classList.remove('open');
        }
    });
</script>
<script>
    document.getElementById('hero-explore').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('overview').scrollIntoView({
            behavior: 'smooth'
        });
    });
</script>
@endsection