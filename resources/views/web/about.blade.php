@extends('web.layouts.app')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    .progressbar {
        overflow: hidden;

    }


    .progressbar .col-md-6 {
        margin-bottom: 20px;
    }

    .progress_cont {
        margin-bottom: 25px;
    }


    .skill {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .progress {
        height: 5px;
        overflow: hidden;
        background-color: #eee;
    }

    .progress-bar {
        display: block;
        height: 100%;
    }

    .skill .pull-right {
        float: right;
    }

    .our-story-area {
        position: relative;
        padding: 0px 0;
    }

    .contact-photo {
        position: absolute;
        left: 0;
        top: 0;
        width: 46%;
        height: 100%;
    }

    .story-img {
        margin-top: 210px;
        width: 90%;
        height: 70%;
        object-fit: cover;
        margin-left: 60px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .our-story-2-head {
        margin-bottom: 30px;
        text-align: center;
    }

    .our-story-inner {
        padding: 15px;
    }


    @media (max-width: 991px) {
        .contact-photo {
            position: relative;
            width: 100%;
            height: auto;
            margin-bottom: 30px;
        }

        .story-img {
            height: auto;
            margin-top: 0px;
            margin-bottom: 60px;
        }
    }

    @media (max-width: 767px) {
        .contact-photo {
            width: 100%;
            margin-bottom: 20px;
        }

        .story-img {
            width: 100%;
            margin-top: 0px;
            margin-left: 0px;
            margin-bottom: 60px;
            height: auto;
        }
    }

    @media (max-width: 575px) {
        .contact-photo {
            width: 100%;
            margin-bottom: 15px;
        }

        .story-img {
            width: 100%;
            height: auto;
        }
    }

    /* =====================================================================
       ABOUT: "Our Solutions" (all classes use the abt26- prefix)
       ===================================================================== */
    #abt26-solutions {
        padding: 70px 0 80px;
        background: #fff;
    }

    #abt26-solutions .abt26-sub {
        max-width: 760px;
        margin: 0 auto 46px;
        text-align: center;
        font-family: "Raleway", Arial, sans-serif;
        font-size: 16px;
        line-height: 1.8;
        color: #555;
    }

    /* ---------- journey: production -> aggregation -> visibility -> consumer ---------- */
    #abt26-solutions .abt26-journey {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
        position: relative;
        margin-bottom: 64px;
    }

    #abt26-solutions .abt26-journey:before {
        /* connecting line behind the step numbers */
        content: "";
        position: absolute;
        top: 29px;
        left: 12.5%;
        right: 12.5%;
        height: 2px;
        background: repeating-linear-gradient(90deg, #7a0d7d 0 8px, transparent 8px 14px);
        opacity: .45;
    }

    #abt26-solutions .abt26-step {
        position: relative;
        text-align: center;
        padding: 0 8px;
    }

    #abt26-solutions .abt26-num {
        position: relative;
        z-index: 1;
        width: 58px;
        height: 58px;
        margin: 0 auto 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #8f1a92, #6a0a6c);
        color: #fff;
        font: 800 18px "Raleway", Arial, sans-serif;
        box-shadow: 0 0 0 6px #fff, 0 10px 22px rgba(122, 13, 125, .3);
    }

    #abt26-solutions .abt26-step h4 {
        margin: 0 0 8px;
        font: 800 18px/1.3 "Raleway", Arial, sans-serif;
        color: #14130f;
    }

    #abt26-solutions .abt26-step p {
        margin: 0;
        font: 500 14px/1.7 "Raleway", Arial, sans-serif;
        color: #666;
    }

    /* ---------- group heading ---------- */
    #abt26-solutions .abt26-group {
        display: flex;
        align-items: center;
        gap: 16px;
        margin: 0 0 24px;
    }

    #abt26-solutions .abt26-group span {
        flex: 0 0 auto;
        font: 800 13px "Raleway", Arial, sans-serif;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #7a0d7d;
    }

    #abt26-solutions .abt26-group:after {
        content: "";
        flex: 1;
        height: 1px;
        background: #e3d3e4;
    }

    /* ---------- cards ---------- */
    #abt26-solutions .abt26-cards {
        display: grid;
        gap: 22px;
        margin-bottom: 50px;
    }

    #abt26-solutions .abt26-cards.c3 {
        grid-template-columns: repeat(3, 1fr);
    }

    #abt26-solutions .abt26-cards.c2 {
        grid-template-columns: repeat(2, 1fr);
        margin-bottom: 0;
    }

    #abt26-solutions .abt26-card {
        display: flex;
        flex-direction: column;
        padding: 28px 26px 24px;
        background: #fff;
        border: 1px solid #efe6f0;
        border-top: 4px solid #7a0d7d;
        border-radius: 14px;
        box-shadow: 0 8px 26px rgba(40, 20, 42, .07);
        transition: transform .3s ease, box-shadow .3s ease;
    }

    #abt26-solutions .abt26-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 36px rgba(122, 13, 125, .18);
    }

    #abt26-solutions .abt26-tag {
        align-self: flex-start;
        margin-bottom: 12px;
        padding: 4px 12px;
        border-radius: 20px;
        background: #f6e9f7;
        color: #7a0d7d;
        font: 700 11px "Raleway", Arial, sans-serif;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    #abt26-solutions .abt26-card h3 {
        margin: 0 0 6px;
        font: 800 22px/1.25 "Raleway", Arial, sans-serif;
        color: #14130f;
    }

    #abt26-solutions .abt26-card h5 {
        margin: 0 0 12px;
        font: italic 600 14px/1.5 "Raleway", Arial, sans-serif;
        color: #7a0d7d;
    }

    #abt26-solutions .abt26-card p {
        flex: 1;
        margin: 0 0 18px;
        font: 500 14.5px/1.75 "Raleway", Arial, sans-serif;
        color: #555;
    }

    #abt26-solutions .abt26-card a {
        align-self: flex-start;
        font: 800 12px "Raleway", Arial, sans-serif;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: #7a0d7d;
        text-decoration: none;
    }

    #abt26-solutions .abt26-card a span {
        display: inline-block;
        transition: transform .25s ease;
    }

    #abt26-solutions .abt26-card a:hover span {
        transform: translateX(5px);
    }

    @media (max-width: 991px) {
        #abt26-solutions .abt26-journey {
            grid-template-columns: repeat(2, 1fr);
            row-gap: 34px;
        }

        #abt26-solutions .abt26-journey:before {
            display: none;
        }

        #abt26-solutions .abt26-cards.c3 {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 575px) {
        #abt26-solutions {
            padding: 50px 0 60px;
        }

        #abt26-solutions .abt26-journey,
        #abt26-solutions .abt26-cards.c3,
        #abt26-solutions .abt26-cards.c2 {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       THEME: same style as the other pages. The page layout is unchanged.
       ===================================================================== */
    .ab {
        --section-space: 110px; /* SECTION SPACING: top and bottom space of every section */
        --radius: 8px;          /* CORNERS: cards and images */
        --h2: 28px;             /* SECTION HEADING SIZE */
        --h3: 20px;             /* card titles */
        --card-text: 15px;
    }
    body:not(#_) .ab *:not(i) {
        font-family: 'Raleway', sans-serif !important;
        font-style: normal !important;
        font-variant-numeric: lining-nums;
    }

    /* BANNER: same design as the other pages */
    #ind26-hero {
        position: relative;
        width: 100%;
        min-height: 95vh; /* BANNER HEIGHT: 95% of the screen */
        display: flex;
        margin: 0;
        padding: 0;
        overflow: hidden;
        background: #000;
        /* clips the fixed image to this section, so the next one slides over it */
        -webkit-clip-path: inset(0);
        clip-path: inset(0);
    }

    /* FIXED IMAGE. The picture itself comes from the class aboout-5-head-area in the theme CSS */
    #ind26-hero .ind26-bg {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100vh !important;
        height: 100lvh !important;
        min-height: 0 !important;
        max-height: none !important;
        margin: 0 !important;
        padding: 0 !important;
        z-index: 0;
        background-size: cover !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
        background-attachment: scroll !important;
        pointer-events: none;
    }

    #ind26-hero .ind26-bg::before,
    #ind26-hero .ind26-bg::after {
        display: none !important;
    }

    /* BLACK FILM over the image: .1 = 10%, same as the Cloud page (raise to darken) */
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

    /* frosted whitish panel behind the text */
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

    body:not(#_) #ind26-hero * {
        font-family: 'Raleway', sans-serif !important;
        font-style: normal !important;
        font-variant-numeric: lining-nums;
    }

    body:not(#_) #ind26-hero .ind26-title {
        font-size: 44px !important;
        font-weight: 800 !important;
        line-height: 1.25 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: #14130f !important;
        margin: 0 0 20px !important;
        padding: 0 !important;
    }

    body:not(#_) #ind26-hero .ind26-title span {
        font: inherit !important;
        color: #7a0d7d !important;
    }

    body:not(#_) #ind26-hero .ind26-text {
        font-size: 17px !important;
        font-weight: 500 !important;
        line-height: 1.7 !important;
        letter-spacing: 0 !important;
        color: #343434 !important;
        max-width: 900px;
        margin: 0 auto !important;
    }

    #ind26-hero .ind26-in {
        animation: ind26Rise .8s ease both;
    }

    @keyframes ind26Rise {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        #ind26-hero .ind26-in { animation: none; }
    }

    @media (max-width: 991px) {
        #ind26-hero .ind26-textbox { padding: 28px 30px 26px; }
        body:not(#_) #ind26-hero .ind26-title { font-size: 36px !important; }
    }

    @media (max-width: 767px) {
        /* PHONE BANNER IMAGE: change the file name here (computers and tablets keep the theme's picture) */
        #ind26-hero .ind26-bg { background-image: url('{{ asset('dist/images/about_banner_mobile.webp') }}') !important; }

        /* PHONE POSITION: center = middle of the screen; flex-end = near the bottom */
        #ind26-hero .ind26-inner { align-items: center; padding: 84px var(--side-space) calc(84px - 5vh); } /* top space keeps the card clear of the menu */
        #ind26-hero .ind26-card { padding: 10px 0; }
        #ind26-hero .ind26-textbox { padding: 22px 18px; }
        body:not(#_) #ind26-hero .ind26-title { font-size: 30px !important; margin-bottom: 14px !important; }
        body:not(#_) #ind26-hero .ind26-text { font-size: 16px !important; }
        #ind26-hero .ind26-text br { display: none; }
    }

    @media (max-width: 480px) {
        body:not(#_) #ind26-hero .ind26-title { font-size: 26px !important; }
    }

    /* section headings */
    body:not(#_):not(#__) .ab :is(.main-title > h2, .our-story-2-head > h2) {
        font-size: var(--h2) !important;
        font-weight: 700 !important;
        line-height: 1.25 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: var(--ts-heading, #14130f) !important;
        margin: 0 0 14px !important;
        padding: 0 !important;
    }
    body:not(#_):not(#__) .ab h2 span { font: inherit !important; }

    /* SUBHEADINGS: the lines and text next to each section heading */
    body:not(#_):not(#__) .ab :is(.main-title > h3, .our-story-2-head > h3, .welcome-2-left-content p, .abt26-sub, .our-story-2 .col-md-6 > p) {
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: #616161 !important;
    }
    body:not(#_):not(#__) .ab .main-title > h3 { margin: 0 !important; padding: 0 !important; }
    body:not(#_):not(#__) .ab .our-story-2-head > h3 { margin: 0 0 6px !important; padding: 0 !important; }

    /* card titles and card text (colours of the picture blocks and slider come from the theme) */
    body:not(#_):not(#__) .ab :is(.abt26-card h3, .abt26-step h4, .our-philosophy-inner h2, .our-story-inner h2, .client-person h2) {
        font-size: var(--h3) !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
    }
    body:not(#_):not(#__) .ab :is(.abt26-card p, .abt26-step p, .our-philosophy-inner p, .our-story-inner p, .client-2-slider h3) {
        font-size: var(--card-text) !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
    }
    body:not(#_):not(#__) .ab :is(.abt26-card p, .abt26-step p, .our-story-inner p) { color: #5c5a52 !important; }
    body:not(#_):not(#__) .ab .welcome-2-right-content-inner h2 { font-size: var(--h2) !important; font-weight: 700 !important; }
    body:not(#_):not(#__) .ab .welcome-2-right-content-inner p { font-size: var(--card-text) !important; font-weight: 500 !important; }

    /* equal space above and below every section */
    body:not(#_) .ab :is(.welcome-2, #abt26-solutions, .our-story-2, .client-2-area) {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-top: var(--section-space) !important;
        padding-bottom: var(--section-space) !important;
    }
    body:not(#_) .ab .welcome-2-content { margin: 0 !important; padding: 0 !important; }
    body:not(#_) .ab .main-title { margin: 0 0 30px !important; padding: 0 !important; }
    body:not(#_) .ab #abt26-solutions .main-title { margin-bottom: 8px !important; }
    body:not(#_) .ab .our-story-2-head { margin-top: 0 !important; padding: 0 !important; }

    /* product cards: no border, 8px corners, no light purple */
    .ab #abt26-solutions .abt26-card {
        border: 0;
        border-radius: var(--radius);
        box-shadow: 0 3px 12px rgba(0, 0, 0, .16);
    }
    .ab #abt26-solutions .abt26-card:hover { box-shadow: 0 14px 30px rgba(0, 0, 0, .2); }
    .ab #abt26-solutions .abt26-tag { padding: 0; border-radius: 0; background: none; font-size: 13px; letter-spacing: 0; text-transform: none; }
    .ab #abt26-solutions .abt26-num { background: #7a0d7d; font-weight: 700; box-shadow: 0 0 0 6px #fff; }
    .ab #abt26-solutions .abt26-group::after { background: #d9d9d9; }

    /* our story picture: starts level with the text and ends level with it */
    .ab .story-img { border-radius: var(--radius); }
    @media (min-width: 992px) {
        /* two columns under the heading; the picture follows the height of the text column by itself */
        body:not(#_) .ab .our-story-2 > .container > .row {
            position: relative;
            display: grid !important;
            grid-template-columns: 1fr 1fr;
        }
        .ab .our-story-2 > .container > .row::before,
        .ab .our-story-2 > .container > .row::after { display: none; }
        .ab .our-story-2 > .container > .row > .our-story-2-head { grid-column: 1 / -1; grid-row: 1; }
        body:not(#_) .ab .our-story-2 > .container > .row > .col-md-6 { grid-column: 2; grid-row: 2; width: 100% !important; max-width: none; float: none; }
        body:not(#_) .ab .our-story-2 .contact-photo {
            grid-column: 1 / 2;
            grid-row: 2 / 3;
            position: absolute !important;
            top: 7px; /* level with the first line of text */
            bottom: auto;
            left: 15px;  /* same left margin as the page content, equal to the right margin of the text */
            right: 30px; /* GAP between the picture and the text: raise for more space */
            width: auto;
            height: calc(100% - 14px); /* level with the last line of text */
            margin: 0 !important;
        }
        body:not(#_) .ab .our-story-2 .story-img {
            display: block;
            width: 100% !important;
            max-width: none;
            height: 100% !important;
            margin: 0 !important;
        }
        /* no extra space above the first line or below the last line */
        body:not(#_) .ab .our-story-2 .col-md-6 > p { margin-top: 0 !important; }
        body:not(#_) .ab .our-story-2 .col-md-6 > .row { margin-bottom: 0 !important; }
        body:not(#_) .ab .our-story-2 .col-md-6 > .row > .col-sm-6:nth-last-child(-n+2),
        body:not(#_) .ab .our-story-2 .col-md-6 > .row > .col-sm-6:nth-last-child(-n+2) :is(.our-story-inner, p) {
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
        }
    }

    /* tablets and phones: picture has the same left and right margin as the text */
    @media (max-width: 991px) {
        .ab .our-story-2 .contact-photo { width: 100%; padding: 0 15px; }
        .ab .our-story-2 .story-img { display: block; width: 100%; margin-left: 0; }
    }

    /* client slider */
    body:not(#_) .ab .client-2-area { background: #c9c9c9 !important; } /* SECTION BACKGROUND */
    .ab .client-2-area::before,
    .ab .client-2-area::after { display: none !important; }
    body:not(#_):not(#__) .ab .client-2-area .main-title > h3 { color: #343434 !important; }

    .ab .client-2-area .client-2-slider {
        --photo: 96px; /* PERSON PHOTO SIZE */
        position: relative;
        padding: 14px 10px; /* room for the ring and shadows */
        text-align: center;
    }
    /* person photo: top centre, half above the card and half on it */
    .ab .client-2-area .client-photo {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        width: var(--photo);
        height: var(--photo);
        margin: 0 auto calc(var(--photo) / -2);
        border-radius: 50%;
        background: #e6e6e6;
        box-shadow: 0 0 0 5px #fff, 0 6px 16px rgba(0, 0, 0, .28);
        overflow: hidden;
    }
    body:not(#_) .ab .client-2-area .client-photo img {
        position: static !important;
        display: block !important;
        width: 100% !important;
        max-width: none !important;
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 50% !important;
        object-fit: cover;
        object-position: center top; /* keeps the face in view */
    }
    .ab .client-2-area .client-photo i { font-size: 46px; line-height: 1; color: #8a8a8a; } /* shown until a photo is added */

    body:not(#_) .ab .client-2-area .client-2-slider-content {
        position: relative;
        margin: 0 !important;
        padding: calc(var(--photo) / 2 + 22px) 26px 28px !important;
        background: #fff !important;
        border: 0 !important;
        border-radius: var(--radius);
        box-shadow: 0 3px 12px rgba(0, 0, 0, .16);
    }
    .ab .client-2-area .client-2-slider-content::before,
    .ab .client-2-area .client-2-slider-content::after { display: none !important; }

    /* inverted commas: brand colour */
    body:not(#_) .ab .client-2-area .client-2-slider-content > span {
        position: static !important;
        display: block !important;
        width: auto !important;
        height: auto !important;
        margin: 0 0 12px !important;
        padding: 0 !important;
        text-align: left !important; /* COMMA POSITION: left, center or right */
        background: none !important;
        border: 0 !important;
        line-height: 1 !important;
    }
    body:not(#_) .ab .client-2-area .client-2-slider-content > span i { font-size: 26px !important; line-height: 1 !important; color: #7a0d7d !important; }

    body:not(#_):not(#__) .ab .client-2-area .client-2-slider-content h3 { margin: 0 !important; padding: 0 !important; color: #5c5a52 !important; }
    /* person name and designation, inside the card under the quote */
    .ab .client-2-area .client-person { margin-top: auto; padding-top: 18px; }
    body:not(#_):not(#__) .ab .client-2-area .client-person :is(h2, h3) {
        position: static !important;
        float: none !important;
        width: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        text-align: center !important;
        text-indent: 0 !important;
    }
    body:not(#_):not(#__) .ab .client-2-area .client-person h2 { margin: 0 0 2px !important; color: #14130f !important; }
    body:not(#_):not(#__) .ab .client-2-area .client-person h3 { color: #616161 !important; }

    /* all cards the same height */
    .ab .client-2-area .owl-stage { display: flex; }
    .ab .client-2-area .owl-item { flex: 0 0 auto; display: flex; }
    .ab .client-2-area .owl-item .client-2-slider { display: flex; flex-direction: column; width: 100%; }
    .ab .client-2-area .owl-item .client-2-slider-content { flex: 1; display: flex; flex-direction: column; }
    @media (min-width: 768px) {
        .ab .client-2-area .client-person h3 { min-height: 54px; } /* room for a two-line job title */
    }

    /* slider dots: easy to see on the grey */
    body:not(#_) .ab .client-2-area :is(.owl-dot, .owl-page) span { background: #8a8a8a !important; }
    body:not(#_) .ab .client-2-area :is(.owl-dot, .owl-page).active span { background: #7a0d7d !important; }

    @media (max-width: 767px) {
        .ab { --h3: 18px; }
        .ab { --side-space: 24px; } /* SIDE SPACE ON PHONES: left and right, for the banner card and every section */

        /* the same left and right margin for every section below the banner */
        body:not(#_):not(#__) .ab .container {
            padding-left: var(--side-space) !important;
            padding-right: var(--side-space) !important;
        }
        body:not(#_):not(#__) .ab .container > .row {
            margin-left: -15px !important;
            margin-right: -15px !important;
        }
        body:not(#_):not(#__) .ab .container > .row > :is([class*="col-"], .our-story-2-head) {
            padding-left: 15px !important;
            padding-right: 15px !important;
        }
        body:not(#_):not(#__) .ab .our-story-2 .our-story-inner {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        body:not(#_):not(#__) .ab .our-philosophy-inner {
            padding-left: var(--side-space) !important;
            padding-right: var(--side-space) !important;
        }
        body:not(#_):not(#__) .ab :is(.welcome-2-right-content, .our-philosophy-area .row) > [class*="col-"] {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        /* client cards: level with the other sections (the 10px at each side keeps room for the shadow) */
        body:not(#_):not(#__) .ab #client-bg-2-slider {
            width: calc(100% + 20px) !important;
            margin-left: -10px !important;
            margin-right: -10px !important;
        }
    }
    @media (max-width: 480px) {
        .ab { --card-text: 14px; }
    }
</style>

<div class="ab">
{{-- BANNER (same design as the other pages) --}}
<section id="ind26-hero">
    <div class="ind26-bg page-title-area aboout-5-head-area"></div>
    <div class="ind26-veil"></div>

    <div class="ind26-inner">
        <div class="ind26-card">
            <div class="ind26-textbox ind26-in" style="animation-delay:.2s">
                <h1 class="ind26-title ind26-in" style="animation-delay:.4s">Who <span>We Are</span></h1>
                <p class="ind26-text ind26-in" style="animation-delay:.6s">From the production line to the consumer, we connect printing, serialization and traceability into one complete solution.</p>
            </div>
        </div>
    </div>
</section><!-- =========================
END PAGE TITLE SECTION
============================== -->
<!-- =========================
START WELCOME 2 SECTION
============================== -->
<section class="welcome-2">
    <!-- MAIN TITLE AREA -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-left">
                <div class="main-title main-title-left wow fadeInLeft">
                    <h2>Welcome To <span style="color: #7a0d7d;">TRACESCI</span></h2>
                    <h3>Get To Know About Us</h3>
                </div>
            </div>
        </div>
    </div>
    <!-- END TITLE -->
    <div class="welcome-2-content">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="welcome-2-left-content wow fadeInLeft">
                        <p>We're TRACESCI, a product authentication, serialization and traceability company based in Chennai, India. We cover the full journey of a product: industrial inkjet printers that mark every unit on the production line, and software that serializes and aggregates it, gives visibility across the supply chain and connects brands with consumers. One connected solution helps governments, brands and manufacturers fight counterfeiting and illicit trade, protect revenue and keep consumers safe.</p>
                        <!-- <div class="all-link pricinig-head-btn">
<a href="#">More About Us</a>
</div> -->
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="welcome-2-right-content wow fadeInRight">
                        <div class="col-sm-4">
                            <div class="welcome-2-right-content-inner">
                                <span><i class="icon icon-Chart"></i></span>
                                <h2>3</h2>
                                <p>Printing Systems</p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="welcome-2-right-content-inner w-r-l-border">
                                <span><i class="icon icon-Users"></i></span>
                                <h2>2</h2>
                                <p>Software Platforms</p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="welcome-2-right-content-inner w-r-l-border">
                                <span><i class="icon icon-ChartUp"></i></span>
                                <h2>1</h2>
                                <p>Line to Consumer Ecosystem</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========================
END WELCOME 2 SECTION
============================== -->
<!-- =========================
START OUR SOLUTIONS SECTION
============================== -->
<section id="abt26-solutions">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="main-title wow zoomIn">
                    <h2>One Connected <span style="color: #7a0d7d;">Solution</span></h2>
                    <h3>From the production line to the consumer</h3>
                </div>
            </div>
        </div>

        <p class="abt26-sub">
            Our printers put a unique code on every product. Our software gives that code a digital identity, links it through packaging levels, follows it across the supply chain and lets consumers verify it. Each part works with the next, so nothing is lost between the factory and the shelf.
        </p>

        <!-- Journey -->
        <div class="abt26-journey">
            <div class="abt26-step wow fadeInUp">
                <div class="abt26-num">01</div>
                <h4>Produce &amp; Print</h4>
                <p>Industrial inkjet printers mark every product and package with variable data, unique serial numbers and QR codes at production speed.</p>
            </div>
            <div class="abt26-step wow fadeInUp">
                <div class="abt26-num">02</div>
                <h4>Serialize &amp; Aggregate</h4>
                <p>Every unit receives a unique digital identity, activated in real time and linked to its carton, case and pallet.</p>
            </div>
            <div class="abt26-step wow fadeInUp">
                <div class="abt26-num">03</div>
                <h4>Supply Chain Visibility</h4>
                <p>Follow products through distribution, with geo-tagged scan events and alerts that flag diversion and suspicious activity.</p>
            </div>
            <div class="abt26-step wow fadeInUp">
                <div class="abt26-num">04</div>
                <h4>Consumer Engagement</h4>
                <p>Consumers scan to verify authenticity, report fakes and connect with the brand through engagement programmes.</p>
            </div>
        </div>

        <!-- Printing systems -->
        <div class="abt26-group"><span>Printing Systems</span></div>
        <div class="abt26-cards c3">
            <div class="abt26-card wow fadeInUp">
                <!-- <span class="abt26-tag">Printer</span> -->
                <h3>Hyperloop</h3>
                <h5>Slit. Inspect. Print. All in one loop.</h5>
                <p>Automated digital slitting, 100% online inspection and variable data printing in a single pass. It reads 1D, 2D, QR and security codes and generates inspection reports automatically.</p>
                <a href="{{ route('product-hyperloop') }}">Explore Hyperloop <span>&rarr;</span></a>
            </div>
            <div class="abt26-card wow fadeInUp">
                <!-- <span class="abt26-tag">Printer</span> -->
                <h3>Elite 4</h3>
                <h5>High-speed inkjet for 24&times;7 production.</h5>
                <p>Multicolor variable data printing built for non-stop production, running at up to 200 m/min depending on the substrate. Dependable output with easy operation and quick return on investment.</p>
                <a href="{{ route('product-elite4') }}">Explore Elite 4 <span>&rarr;</span></a>
            </div>
            <div class="abt26-card wow fadeInUp">
                <!-- <span class="abt26-tag">Printer</span> -->
                <h3>Razor 6</h3>
                <h5>Sharp, high-resolution variable data printing.</h5>
                <p>UV-curable and aqueous ink systems deliver high-speed printing at 600&times;600 and 600&times;300 dpi and more, with sharp, consistent print quality and simple operation.</p>
                <a href="{{ route('product-razor6') }}">Explore Razor 6 <span>&rarr;</span></a>
            </div>
        </div>

        <!-- Software platforms -->
        <div class="abt26-group"><span>Software Platforms</span></div>
        <div class="abt26-cards c2">
            <div class="abt26-card wow fadeInUp">
                <!-- <span class="abt26-tag">Software</span> -->
                <h3>Cloud</h3>
                <h5>One platform. Every stakeholder. Zero counterfeits.</h5>
                <p>A ready-to-use cloud platform for serialization, authentication and supply chain traceability. Brands, inspectors and authorities share one view of every product, with real-time fraud alerts and GS1-compliant codes.</p>
                <a href="{{ route('cloud-solution') }}">Explore Cloud <span>&rarr;</span></a>
            </div>
            <div class="abt26-card wow fadeInUp">
                <!-- <span class="abt26-tag">Software</span> -->
                <h3>Enterprise</h3>
                <h5>Full control. Every stakeholder. Zero counterfeits.</h5>
                <p>A fully customized, large-scale platform for governments, large brands and enterprises. Choose hosted, on-premise or a dedicated portal, with role-based access and support for unlimited brands, SKUs and volumes.</p>
                <a href="{{ route('enterprise-solution') }}">Explore Enterprise <span>&rarr;</span></a>
            </div>
        </div>
    </div>
</section>
<!-- =========================
END OUR SOLUTIONS SECTION
============================== -->
<!-- =========================
START OUR PHILOSOPHY SECTION
============================== -->
<section class="our-philosophy-area wow fadeInLeft">
    <div class="container-fluid">
        <div class="row d-flex align-items-stretch">
            <div class="col-sm-6 col-md-4 no-padding d-flex">
                <div class="our-philosophy-inner our-philosophy-inner-bg-1 w-100">
                    <h2>Our Mission</h2>
                    <p>To protect every product and every consumer by connecting the production line to the market. We combine industrial printing with serialization, aggregation, supply chain visibility and consumer engagement, so governments, brands and manufacturers can fight counterfeiting, illicit trade and revenue leakage with one trusted system.</p>
                    <span><i class="icon icon-Flag"></i></span>
                </div>
            </div>
            <div class="col-sm-6 col-md-4 no-padding d-flex">
                <div class="our-philosophy-inner our-philosophy-inner-bg-2 w-100">
                    <h2>Our Vision</h2>
                    <p>A world where every product is authentic, every supply chain is transparent and every consumer is protected. We want complete traceability, from the first print to the final scan, to be within reach of every business, from growing manufacturers to large enterprises and governments.</p>
                    <span><i class="icon icon-Bulb"></i></span>
                </div>
            </div>
            <div class="col-sm-6 col-md-4 no-padding d-flex">
                <div class="our-philosophy-inner our-philosophy-inner-bg-3 w-100">
                    <h2>Our Philosophy</h2>
                    <p>Traceability only works when every step is connected. That is why we build the printers and the software to work together, from the machine on the line to the app in the consumer's hand, and make every consumer a brand protector. Innovation, integrity and impact drive everything we do at TRACESCI.</p>
                    <span><i class="icon icon-PaperClip"></i></span>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="our-story-area our-story-2 grey-bg position-relative">
    <!-- Left Image -->

    <div class="container">
        <div class="row align-items-center">
            <div class="our-story-2-head" style="margin-bottom: 60px;">
                <h2>How It All <span style="color: #7a0d7d;">Began!</span></h2>
            </div>
            <div class="contact-photo reveal">
                <img src="{{ asset('dist/images/about_last.webp') }}"
                    alt="Product journey from the production line to the consumer"
                    class="story-img">
            </div>
            <!-- Empty space for image on desktop -->
            <div class="col-md-6 d-none d-md-block"></div>
            <!-- Content -->
            <div class="col-md-6">
                <p>
                    TRACESCI is headquartered in Chennai, with branches in Gurugram and Mumbai. We were established to tackle the rising challenges of illicit trade and counterfeiting, starting where a product's identity begins: the production line. From there we grew into a complete solution, adding software for serialization, aggregation, supply chain visibility and consumer engagement.
                </p>

                <!-- Inner Grid -->
                <div class="row mt-4">
                    <div class="col-sm-6 mb-2">
                        <div class="our-story-inner">
                            <h2>Who We Are</h2>
                            <p>A team of printing, software and supply chain specialists who build both the machines on the production line and the software behind them.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-2">
                        <div class="our-story-inner">
                            <h2>What We <span style="color: #7a0d7d;">Do</span></h2>
                            <p>We supply industrial inkjet printers (Hyperloop, Elite 4 and Razor 6) and two software platforms, Cloud and Enterprise, covering the journey from production to the consumer.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-2">
                        <div class="our-story-inner">
                            <h2>Why We Do <span style="color: #7a0d7d;">It</span></h2>
                            <p>Counterfeiting and illicit trade cause heavy revenue losses and put consumer safety at risk. One connected system, from print to scan, closes the gaps they exploit.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-2">
                        <div class="our-story-inner">
                            <h2>Our Values</h2>
                            <p>Integrity, innovation and impact. We build trust through transparent, secure systems that protect brands, governments and consumers alike.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========================
END OUR STORY 2 SECTION
============================== -->
<!-- =========================
START CLIENT 2 SECTION
============================== -->
{{-- PERSON PHOTOS: put each photo in public/dist/images/ and write its path between the quotes,
     for example 'dist/images/client_1.webp'. Leave '' to show the grey person icon. --}}
@php
    $clientPhotos = [
        'Rajesh Sharma'    => '',
        'Priya Nair'       => '',
        'Michael Anderson' => '',
        'Sophia Williams'  => '',
        'Neha Agarwal'     => '',
        'Vikram Reddy'     => '',
    ];
@endphp
<section class="client-2-area">
    <!-- MAIN TITLE AREA -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="main-title wow zoomIn">
                    <h2>Don't Just Take <span style="color: #7a0d7d;">Our Word</span> For It</h2>
                    <h3>Trusted By Brands & Governments</h3>
                </div>
            </div>
        </div>
    </div>
    <!-- END TITLE -->
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div id="client-bg-2-slider" class="owl-carousel all-carousel owl-theme">
                    <div class="client-2-slider">
                        <div class="client-photo">
                            @if ($clientPhotos['Rajesh Sharma'])
                                <img src="{{ asset($clientPhotos['Rajesh Sharma']) }}" alt="Rajesh Sharma">
                            @else
                                <i class="fa fa-user"></i>
                            @endif
                        </div>
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>TRACESCI helped us eliminate blind spots in our distribution network. With end-to-end traceability, we can now verify every product movement and quickly identify supply chain issues.</h3>
                            <div class="client-person">
                                <h2>Rajesh Sharma</h2>
                                <h3>Supply Chain Director, FMCG Company</h3>
                            </div>
                        </div>
                    </div>
                    <div class="client-2-slider">
                        <div class="client-photo">
                            @if ($clientPhotos['Priya Nair'])
                                <img src="{{ asset($clientPhotos['Priya Nair']) }}" alt="Priya Nair">
                            @else
                                <i class="fa fa-user"></i>
                            @endif
                        </div>
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>The serialization and authentication platform has significantly strengthened our anti-counterfeiting efforts. Our customers can now verify products instantly using a simple scan.</h3>
                            <div class="client-person">
                                <h2>Priya Nair</h2>
                                <h3>Brand Protection Manager, Pharmaceutical Company</h3>
                            </div>
                        </div>
                    </div>
                    <div class="client-2-slider">
                        <div class="client-photo">
                            @if ($clientPhotos['Michael Anderson'])
                                <img src="{{ asset($clientPhotos['Michael Anderson']) }}" alt="Michael Anderson">
                            @else
                                <i class="fa fa-user"></i>
                            @endif
                        </div>
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>TRACESCI's tax stamp and track-and-trace solution has improved compliance monitoring and provided greater visibility into product movement across multiple regions and supply chains.</h3>
                            <div class="client-person">
                                <h2>Michael Anderson</h2>
                                <h3>Compliance Officer, Government Revenue Authority</h3>
                            </div>
                        </div>
                    </div>
                    <div class="client-2-slider">
                        <div class="client-photo">
                            @if ($clientPhotos['Sophia Williams'])
                                <img src="{{ asset($clientPhotos['Sophia Williams']) }}" alt="Sophia Williams">
                            @else
                                <i class="fa fa-user"></i>
                            @endif
                        </div>
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>The platform enabled us to monitor our agricultural products from production to retail shelves. This transparency has significantly strengthened customer confidence in our brand.</h3>
                            <div class="client-person">
                                <h2>Sophia Williams</h2>
                                <h3>Operations Head, Agro Company</h3>
                            </div>
                        </div>
                    </div>
                    <div class="client-2-slider">
                        <div class="client-photo">
                            @if ($clientPhotos['Neha Agarwal'])
                                <img src="{{ asset($clientPhotos['Neha Agarwal']) }}" alt="Neha Agarwal">
                            @else
                                <i class="fa fa-user"></i>
                            @endif
                        </div>
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>Implementing TRACESCI's blockchain-powered traceability system has improved product authentication and helped us build stronger trust with distributors and retailers.</h3>
                            <div class="client-person">
                                <h2>Neha Agarwal</h2>
                                <h3>Quality Assurance Director, Cosmetics Company</h3>
                            </div>
                        </div>
                    </div>
                    <div class="client-2-slider">
                        <div class="client-photo">
                            @if ($clientPhotos['Vikram Reddy'])
                                <img src="{{ asset($clientPhotos['Vikram Reddy']) }}" alt="Vikram Reddy">
                            @else
                                <i class="fa fa-user"></i>
                            @endif
                        </div>
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>Our manufacturing and logistics teams now have access to real-time product tracking. The insights generated by TRACESCI have improved efficiency and reduced operational risks.</h3>
                            <div class="client-person">
                                <h2>Vikram Reddy</h2>
                                <h3>Logistics Manager, Consumer Electronics Company</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========================
END CLIENT 2 SECTION
============================== -->

</div>{{-- /.ab --}}

@endsection