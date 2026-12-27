@extends('web.layouts.app')
@section('subhead')
<style>
  .uranus.tparrows {
    cursor: pointer;
    background: #fff;
    min-width: 60px !important;
    min-height: 60px !important;
    position: absolute;
    display: block;
    z-index: 100;
    color: #222;
  }

  #solution-slider .solution-slider-img {
    width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
  }

  #solution-slider .solution-slider-img img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover;
    object-position: center;
    display: block;
  }

  .uranus.tparrows:before {
    font-family: "revicons";
    font-size: 30px;
    color: #aaa;
    display: block;
    line-height: 70px;
    text-align: center;
    -webkit-transition: color 0.3s;
    -moz-transition: color 0.3s;
    transition: color 0.3s;
    z-index: 2;
    position: relative;
    background: #fff;
    min-width: 70px;
    min-height: 70px;
  }

  #solution-slider .solution-slider-content {
    padding: 0 12px;
    /* 24px gap between slides */
  }

  .trace-process-section {
    background: #f5f5f5;
    position: relative;
    overflow: hidden;
    padding: 0;
  }

  .section-title {
    margin-bottom: 40px;
  }

  .subtitle {
    display: inline-block;
    background: #7a0d7d;
    color: #fff;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 20px;
  }

  .section-title h2 {
    font-size: 48px;
    font-weight: 700;
    color: #111;
    margin-bottom: 20px;
  }

  .section-title p {
    max-width: 750px;
    margin: auto;
    color: #666;
    font-size: 18px;
    line-height: 1.8;
  }

  .center-image {
    margin-bottom: 70px;
    text-align: center;
  }

  .center-image img {
    width: 650px;
    max-width: 100%;
    height: auto;
  }

  .process-grid {
    display: flex;
    flex-wrap: wrap;
  }

  .process-grid>[class="col-"] {
    display: flex;
    flex-direction: column;
    margin-bottom: 30px;
  }

  .process-card {
    background: #fff;
    border-radius: 20px;
    padding: 35px;
    text-align: center;
    flex: 1;
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    border-top: 4px solid #7a0d7d;
  }

  .process-card:hover {
    transform: translateY(-8px);
  }

  .step-badge {
    width: 65px;
    height: 65px;
    margin: 0 auto 20px;
    background: #7a0d7d;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    font-weight: 700;
  }

  .process-card h3 {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 15px;
    color: #111;
  }

  .process-card p {
    color: #666;
    line-height: 1.8;
    font-size: 16px;
    margin: 0;
  }



  @media (max-width: 991px) {
    .trace-process-section {
      padding: 0;
    }

    .section-title h2 {
      font-size: 36px;
    }

    .center-image {
      margin-bottom: 50px;
    }

    .center-image img {
      width: 420px;
      max-width: 100%;
    }

    .process-grid>[class="col-"] {
      margin-bottom: 30px;
    }

    .process-card {
      padding: 30px 25px;
    }

    .process-card h3 {
      font-size: 22px;
    }

    .process-card p {
      font-size: 15px;
      line-height: 1.7;
    }
  }

  @media (max-width: 767px) {
    .trace-process-section {
      padding: 0;
    }

    .section-title h2 {
      font-size: 30px;
    }

    .center-image {
      margin-bottom: 40px;
    }

    .center-image img {
      width: 280px;
      max-width: 100%;
    }

    .process-grid>[class="col-"] {
      width: 100%;
      flex-direction: column;
      margin-bottom: 20px;
    }

    .process-card {
      padding: 25px 20px;
    }

    .process-card h3 {
      font-size: 20px;
    }

    .process-card p {
      font-size: 14px;
      line-height: 1.6;
    }

    .step-badge {
      width: 55px;
      height: 55px;
      font-size: 18px;
    }
  }

  @media (max-width: 480px) {
    .section-title h2 {
      font-size: 26px;
    }

    .center-image img {
      width: 220px;
    }

    .process-card {
      padding: 20px 15px;
    }

    .process-card h3 {
      font-size: 18px;
    }

    .process-card p {
      font-size: 13px;
    }

    .step-badge {
      width: 50px;
      height: 50px;
      font-size: 16px;
    }
  }

  @media (max-width: 767px) {
    .uranus.tparrows {
      display: none !important;
    }
  }
</style>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
{{-- =====================================================================
     TYPOGRAPHY SYSTEM: Raleway everywhere, one style per text role
     Change the values in :root to restyle the page.
     Header, navbar and footer are left alone (except the font family).
     ===================================================================== --}}
<style>
  :root {
    --ts-font: 'Raleway', sans-serif;
    --ts-heading: #14130f;
    --ts-accent: #7a0d7d;
    --ts-body: #5c5a52;
    --ts-h1: 44px;
    --ts-h2: 28px; /* SECTION HEADING SIZE */
    --ts-sub: 17px;
    --ts-card: 20px;
    --ts-text: 15px;
  }

  /* 1. Font family everywhere (icons skipped) */
  body,
  body :is(h1, h2, h3, h4, h5, h6, p, li, a, div, label, small, strong, em, b,
    blockquote, button, input, select, textarea, td, th,
    span):not([class*="icon"], .fa, [class*="fa-"]) {
    font-family: var(--ts-font) !important;
  }

  /* 2. Same letter spacing and normal casing for all content */
  body:not(#_):not(#__) :is(h1, h2, h3, h4, h5, h6, p, li, a, span, label, small, strong, em, b, blockquote):not(:where(header, nav, footer, [class*="footer"], [class*="navbar"]) *) {
    letter-spacing: 0 !important;
    text-transform: none !important;
    font-style: normal !important;
  }

  /* 3. Paragraphs and list text */
  body:not(#_):not(#__) :is(p, li, blockquote):not(:where(header, nav, footer, [class*="footer"], [class*="navbar"]) *) {
    font-size: var(--ts-text) !important;
    line-height: 1.8 !important;
    font-weight: 500 !important;
    color: var(--ts-body) !important;
  }

  body:not(#_):not(#__) small:not(:where(header, nav, footer, [class*="footer"], [class*="navbar"]) *) {
    font-size: 13px !important;
    line-height: 1.5 !important;
    font-weight: 500 !important;
    color: var(--ts-body) !important;
  }

  /* 4. Card / sub headings */
  body:not(#_):not(#__) :is(h3, h4, h5, h6, .solution-single-content h2, .solution-slider-text > p, .evp-title, .h26-txt strong):not(:where(header, nav, footer, [class*="footer"], [class*="navbar"]) *) {
    font-size: var(--ts-card) !important;
    line-height: 1.35 !important;
    font-weight: 700 !important;
    color: var(--ts-heading) !important;
  }

  /* 5. Hero title and section titles */
  body:not(#_):not(#__) :is(h1, h2):not(:where(header, nav, footer, [class*="footer"], [class*="navbar"], .solution-single-content, .main-shadow-heading) *) {
    font-size: var(--ts-h2) !important;
    line-height: 1.25 !important;
    font-weight: 800 !important;
    color: var(--ts-heading) !important;
  }

  body:not(#_):not(#__) h1:not(:where(header, nav, footer) *) {
    font-size: var(--ts-h1) !important;
  }

  body:not(#_):not(#__) :is(h1, h2) span:not([class*="icon"], .fa, :where(.main-shadow-heading) *) {
    font-size: inherit !important;
    font-weight: inherit !important;
    color: var(--ts-accent) !important;
  }

  /* 6. Section subtitles */
  body:not(#_):not(#__) :is(.main-title > h3, .main-title > p, .riven-heading > p, .section-title p) {
    font-size: 15px !important; /* SUBHEADING SIZE */
    line-height: 1.8 !important;
    font-weight: 500 !important;
    color: #616161 !important;
    max-width: 820px;
    margin-left: auto !important;
    margin-right: auto !important;
  }

  /* 6b. Section headings: same look as the product pages (also covers the included sections) */
  body:not(#_):not(#__) .main-title {
    margin: 0 !important;
    padding: 60px 0 30px !important; /* SPACE ABOVE AND BELOW EACH HEADING */
  }

  body:not(#_):not(#__) .main-title > h2 {
    position: relative !important;
    top: auto !important;
    margin: 0 0 14px !important;
    padding: 0 !important;
    font-variant-numeric: lining-nums;
  }

  /* EVERY SECTION HEADING: 28px, 700, #14130f, line-height 1.25 */
  body:not(#_):not(#__) h2:not(:where(header, nav, footer, [class*="footer"], [class*="navbar"], .solution-single-content) *) {
    font-size: 28px !important;
    font-weight: 700 !important;
    line-height: 1.25 !important;
    color: var(--ts-heading, #14130f) !important;
  }

  /* contact card text: same as the section subheadings */
  body:not(#_):not(#__) #help26 .h26-left p {
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1.8 !important;
    color: #616161 !important;
  }

  /* no shadow or background on any heading */
  body:not(#_):not(#__) :is(.main-title, .riven-heading, .section-title, #help26) :is(h2, h3, h2 span) {
    text-shadow: none !important;
    box-shadow: none !important;
    background: none !important;
  }

  /* large faded copy behind the headings: removed here and in the included sections */
  body:not(#_):not(#__) [class*="shadow-heading"] {
    display: none !important;
  }

  /* 7. Eyebrow labels */
  body:not(#_):not(#__) :is(.ts-eyebrow, .h26-eyebrow) {
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: .16em !important;
    text-transform: uppercase !important;
    color: var(--ts-accent) !important;
  }

  /* 8. Buttons and "learn more" links */
  body:not(#_):not(#__) :is(.bn26-btn, .bn26-contact-btn, .h26-main, .evp-foot a, .solution-slider-text > a, .rev-slider-btn a) {
    font-size: 12px !important;
    font-weight: 800 !important;
    letter-spacing: .06em !important;
    text-transform: uppercase !important;
  }

  body:not(#_):not(#__) .solution-slider-text>a {
    color: var(--ts-accent) !important;
  }

  /* 9. Responsive sizes */
  @media (max-width: 991px) {
    :root {
      --ts-h1: 36px;
      --ts-h2: 28px;
    }
  }

  @media (max-width: 767px) {
    body:not(#_):not(#__) .main-title {
      padding: 40px 0 20px !important;
    }

    :root {
      --ts-h1: 30px;
      --ts-h2: 28px;
      --ts-sub: 15px;
      --ts-card: 18px;
    }
  }

  @media (max-width: 480px) {
    :root {
      --ts-h1: 26px;
      --ts-h2: 28px;
      --ts-text: 14px;
    }
  }
</style>
@endsection
@section('content')
{{-- SECTION HEADINGS + SUBHEADINGS (kept here, inside the content section, so the page always loads them) --}}
<style>
  body:not(#_):not(#__):not(#___) .main-title {
    margin: 0 !important;
    padding: 60px 0 30px !important; /* SPACE ABOVE AND BELOW EACH HEADING */
    text-align: center;
  }

  /* HEADING */
  body:not(#_):not(#__):not(#___) :is(.main-title > h2, #help26 h2) {
    font-family: 'Raleway', sans-serif !important;
    font-size: 28px !important;
    font-weight: 700 !important;
    line-height: 1.25 !important;
    color: var(--ts-heading, #14130f) !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
    text-shadow: none !important;
    margin: 0 0 14px !important;
    padding: 0 !important;
  }

  body:not(#_):not(#__):not(#___) :is(.main-title > h2, #help26 h2) span {
    font-size: inherit !important;
    font-weight: inherit !important;
    color: #7a0d7d !important;
  }

  /* SUBHEADING: same as the One-Stop Solution section */
  body:not(#_):not(#__):not(#___) :is(.main-title > h3, .main-title > p, #help26 .h26-left p) {
    font-family: 'Raleway', sans-serif !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1.8 !important;
    color: #616161 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
    font-style: normal !important;
    text-shadow: none !important;
  }

  body:not(#_):not(#__):not(#___) .main-title > :is(h3, p) {
    max-width: 1152px;
    margin: 0 auto !important;
    padding: 0 !important;
  }

  /* "Integrated Printing..." section: same space between the heading and the subheading as the other sections.
     The theme styles this block separately, so everything that can move the two lines is cleared here. */
  body:not(#_):not(#__):not(#___):not(#____) #printing-systems .main-title > :is(h2, h3) {
    display: block !important;
    position: relative !important;
    top: auto !important;
    bottom: auto !important;
    float: none !important;
    transform: none !important;
    height: auto !important;
    min-height: 0 !important;
    border: 0 !important;
  }

  body:not(#_):not(#__):not(#___):not(#____) #printing-systems .main-title > h2 { margin: 0 0 14px !important; } /* SPACE BETWEEN HEADING AND SUBHEADING */

  body:not(#_):not(#__):not(#___):not(#____) #printing-systems .main-title > h2 span {
    display: inline !important;
    position: static !important;
    margin: 0 !important;
    padding: 0 !important;
    line-height: inherit !important;
  }

  body:not(#_):not(#__):not(#___):not(#____) #printing-systems .main-title > :is(h2, h3)::before,
  body:not(#_):not(#__):not(#___):not(#____) #printing-systems .main-title > :is(h2, h3)::after { display: none !important; }

  @media (max-width: 991px) {
    :root { --ts-h1: 36px; } /* banner title on tablets */
  }

  @media (max-width: 767px) {
    body:not(#_):not(#__):not(#___) .main-title { padding: 40px 0 20px !important; }
  }

  /* PHONES: the same left and right space for the banner cards and every section (also covers the included sections) */
  @media (max-width: 767px) {
    :root { --side-space: 24px; } /* SIDE SPACE ON PHONES: left and right, change this one value */

    body:not(#_):not(#__):not(#___):not(#____) :is(#printing-systems, .solution-area, #howitworks, #home-blogs) .container {
      padding-left: var(--side-space) !important;
      padding-right: var(--side-space) !important;
    }

    body:not(#_):not(#__):not(#___):not(#____) :is(#printing-systems, .solution-area, #howitworks, #home-blogs) .container > .row {
      margin-left: -15px !important;
      margin-right: -15px !important;
    }

    body:not(#_):not(#__):not(#___):not(#____) :is(#printing-systems, .solution-area, #howitworks, #home-blogs) .container > .row > [class*="col-"] {
      padding-left: 15px !important;
      padding-right: 15px !important;
    }

    body:not(#_):not(#__):not(#___):not(#____) :is(#bn26-banner .bn26-inner, .tsci-problem, #wk26-work .wk26-wrap, #it26-industries .it26-tabs, #it26-industries .it26-overlay, #custom-software-integration, #help26) {
      padding-left: var(--side-space) !important;
      padding-right: var(--side-space) !important;
    }

    body:not(#_):not(#__):not(#___):not(#____) #bn26-banner .bn26-contact { right: var(--side-space) !important; } /* small "At a glance" card */

    /* BANNER CARD ON PHONES: center = middle of the screen; flex-end = near the bottom */
    body:not(#_):not(#__):not(#___):not(#____) #bn26-banner .bn26-inner {
      align-items: center !important;
      padding-top: 84px !important; /* keeps the card clear of the menu */
      padding-bottom: 84px !important;
    }

    /* small card on phones: only "At a glance" and the Contact Us button */
    body:not(#_):not(#__):not(#___):not(#____) #bn26-banner .bn26-contact { width: auto !important; }
    body:not(#_):not(#__):not(#___):not(#____) #bn26-banner .bn26-contact .bn26-roll { display: none !important; }

    /* the small "At a glance" card waits until the banner card has scrolled away, so the two never overlap */
    body:not(#_):not(#__):not(#___):not(#____) #bn26-banner .bn26-contact.is-waiting {
      opacity: 0 !important;
      visibility: hidden !important;
      pointer-events: none !important;
    }
  }
</style>
@php
// HERO VIDEO ADDRESS: file lives in public/web/videos/. Change only this line to swap the video.
$heroVideo = 'web/videos/banner_video_3.mp4';
@endphp
{{-- ===== PREVIOUS CAROUSEL HERO (commented out; remove this wrapper to restore it) =====
<!-- slider -->
<div class="rev_slider_wrapper">
  <div id="slider1" class="rev_slider" data-version="5.0">
    <ul>
      <!-- SLIDE 1 -->
      <li data-index="rs-1" data-transition="parallaxtoright" data-delay="6500">
        <!-- MAIN IMAGE (shows while the video loads) -->
        <img src="{{asset('dist/images/index-wallpaper4.webp')}}"
class="rev-slidebg"
data-bgposition="center center"
data-bgfit="cover"
data-bgrepeat="no-repeat">

<!-- BACKGROUND VIDEO -->
<div class="rs-background-video-layer"
  data-forcerewind="on"
  data-volume="mute"
  data-videowidth="100%"
  data-videoheight="100%"
  data-videomp4="{{ asset('web/videos/tracesci_storyboard.mp4') }}"
  data-videopreload="auto"
  data-videoloop="loop"
  data-forcecover="1"
  data-aspectratio="16:9"
  data-autoplay="true"
  data-autoplayonlyfirsttime="false"
  data-nextslideatend="false"></div>

<!-- WHITE VEIL over the video: raise .6 to .7 or .75 for more text contrast -->
<div class="tp-caption"
  data-x="0" data-y="0"
  data-width="full" data-height="full"
  data-start="0"
  style="background:rgba(255,255,255,.6); pointer-events:none;"></div>

<!-- SPOTLIGHT PANEL (sits behind the text layers) -->
<div class="tp-caption"
  data-x="center" data-y="top" data-voffset="85"
  data-width="['940','820','640','320']"
  data-height="['440','440','440','470']"
  data-start="600"
  data-transform_in="opacity:0;s:600;"
  data-transform_out="opacity:0;s:300"
  style="width:940px; height:440px; max-width:94vw; background:radial-gradient(ellipse at center, rgba(255,255,255,.55) 0%, rgba(255,255,255,.42) 58%, rgba(255,255,255,.15) 100%); border:0; border-radius:18px; -webkit-backdrop-filter:blur(2px); backdrop-filter:blur(2px); pointer-events:none;"></div>

<!-- BADGE: top right (desktop only) -->
<div class="tp-caption tp-resizeme"
  data-x="center" data-hoffset="['400','0','0','0']" data-y="top" data-voffset="68"
  data-visibility="['on','off','off','off']"
  data-start="3200"
  data-transform_in="y:-20px;opacity:0;s:600;"
  data-transform_out="opacity:0;s:300">
  <div class="ts-h-badge">Print &bull; Verify &bull; Track</div>
</div>

<!-- BADGE: bottom left (desktop only) -->
<div class="tp-caption tp-resizeme"
  data-x="center" data-hoffset="['-390','0','0','0']" data-y="top" data-voffset="505"
  data-visibility="['on','off','off','off']"
  data-start="3400"
  data-transform_in="y:20px;opacity:0;s:600;"
  data-transform_out="opacity:0;s:300">
  <div class="ts-h-badge">Physical + Digital Security</div>
</div>

<!-- LAYER 1: eyebrow -->
<div class="tp-caption tp-resizeme"
  data-x="center" data-y="top" data-voffset="108"
  data-start="1200"
  data-transform_in="y:[100%];opacity:0;s:800;"
  data-transform_out="opacity:0;s:300">
  <div class="ts-h-eyebrow">Secure identification. Connected supply chains.</div>
</div>

<!-- LAYER 2: headline -->
<div class="tp-caption tp-resizeme"
  data-x="center" data-y="top" data-voffset="138"
  data-width="['860','760','560','290']" data-whitespace="normal"
  data-start="1800"
  data-transform_in="y:[100%];opacity:0;s:800;"
  data-transform_out="opacity:0;s:300">
  <div class="ts-h1 heading-rp-small">
    Intelligent <span style="color:#7a0d7d;">Product Security</span>, Industrial Printing<br>&amp; End-to-End <span style="color:#7a0d7d;">Traceability</span>
  </div>
</div>

<!-- LAYER 3: paragraph -->
<div class="tp-caption tp-resizeme"
  data-x="center" data-y="top" data-voffset="232"
  data-width="['820','740','560','290']" data-whitespace="normal"
  data-start="2400"
  data-transform_in="y:[100%];opacity:0;s:800;"
  data-transform_out="opacity:0;s:300">
  <div class="ts-h-p sl-italic sl-italic-2">
    From high-speed variable data printing to product authentication, serialization<br>
    and supply-chain intelligence, TRACESCI helps organisations strengthen<br>
    product identity and gain greater visibility across operations.
  </div>
</div>

<!-- LAYER 4: workflow cards (hidden on phones) -->
<div class="tp-caption tp-resizeme"
  data-x="center" data-y="top" data-voffset="326"
  data-visibility="['on','on','off','off']"
  data-start="2700"
  data-transform_in="y:[100%];opacity:0;s:800;"
  data-transform_out="opacity:0;s:300">
  <div class="ts-h-steps">
    <div class="ts-h-step"><strong><em>01</em>Identify</strong><span>Unique product identity</span></div>
    <div class="ts-h-step"><strong><em>02</em>Verify</strong><span>Check code and status</span></div>
    <div class="ts-h-step"><strong><em>03</em>Trace</strong><span>Follow authorised events</span></div>
  </div>
</div>

<!-- LAYER 5: buttons -->
<div class="tp-caption tp-resizeme"
  data-x="center" data-y="top" data-voffset="['402','402','350','340']"
  data-start="2900" data-transform_in="y:[100%];opacity:0;s:800;"
  data-transform_out="opacity:0;s:300">
  <div class="rev-slider-btn text-center">
    <a href="#printing-systems">Explore Our Solutions &rarr;</a>
    <a href="{{ url('/demo-scheduling') }}">Book a Technical Demo</a>
  </div>
</div>

<!-- LAYER 6: pills (hidden on phones) -->
<div class="tp-caption tp-resizeme"
  data-x="center" data-y="top" data-voffset="466"
  data-visibility="['on','on','off','off']"
  data-start="3100"
  data-transform_in="y:[100%];opacity:0;s:800;"
  data-transform_out="opacity:0;s:300">
  <div class="ts-h-pills">
    <span>Industrial printing</span>
    <span>Serialization</span>
    <span>Authentication</span>
    <span>Traceability</span>
  </div>
</div>
</li>
<!-- SLIDE 2 -->
<li data-index="rs-2" data-transition="parallaxtoright" data-delay="6500">
  <!-- MAIN IMAGE -->
  <!-- <img src="{{asset('dist/images/slide2.png')}}" -->
  <img src="{{asset('dist/images/index_wallpaper7.webp')}}"
    class="rev-slidebg"
    data-bgposition="center center"
    data-bgfit="cover"
    data-bgrepeat="no-repeat">
  <!-- SPOTLIGHT PANEL (sits behind the text layers) -->
  <div class="tp-caption"
    data-x="center" data-y="top" data-voffset="85"
    data-width="['940','820','640','320']"
    data-height="['440','440','440','470']"
    data-start="600"
    data-transform_in="opacity:0;s:600;"
    data-transform_out="opacity:0;s:300"
    style="width:940px; height:440px; max-width:94vw; background:radial-gradient(ellipse at center, rgba(255,255,255,.45) 0%, rgba(255,255,255,.32) 58%, rgba(255,255,255,.10) 100%); border:0; border-radius:18px; -webkit-backdrop-filter:blur(2px); backdrop-filter:blur(2px); pointer-events:none;"></div>

  <!-- LAYER 1 -->
  <div class="tp-caption tp-resizeme"
    data-x="center" data-y="top" data-voffset="120"
    data-start="1200"
    data-transform_in="y:[100%];opacity:0;s:800;"
    data-transform_out="opacity:0;s:300" ;>
    <span class="sl-italic" style='transition: none; line-height: 28px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 0px; font-weight: 400; font-size: 17px;font-family: "Lora", serif;'>
      Physical + Digital Security
    </span>
  </div>
  <!-- LAYER 2 -->
  <div class="tp-caption tp-resizeme"
    data-x="center" data-y="top" data-voffset="190"
    data-start="1800" data-transform_in="y:[100%];opacity:0;s:800;"
    data-transform_out="opacity:0;s:300" ;>
    <div class="text-center heading-rp-small" style="transition: none; line-height: 58px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 1px; font-weight: 800; font-size: 50px;">
      Identify, Authenticate, and <span style="color:#7a0d7d;"> Trace</span>
    </div>
  </div>
  <!-- LAYER 3 -->
  <div class="tp-caption tp-resizeme"
    data-x="center" data-y="top" data-voffset="300"
    data-start="2400" data-transform_in="y:[100%];opacity:0;s:800;"
    data-transform_out="opacity:0;s:300" ;>
    <div class="sl-italic sl-italic-2 text-center" style='transition: none; line-height: 28px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 0px; font-weight: 400; font-size: 17px;font-family: "Lora", serif;'>
      Unique product identity, verification and scan intelligence,<br>
      connected to the printers on your production line.
    </div>
  </div>
  <!-- LAYER 4 (Buttons) -->
  <div class="tp-caption tp-resizeme"
    data-x="center" data-y="top" data-voffset="430"
    data-start="2800" data-transform_in="y:[100%];opacity:0;s:800;"
    data-transform_out="opacity:0;s:300" ;>
    <div class="rev-slider-btn text-center">
      <a href="#howitworks">Explore the Platform</a>
      <a href="{{ url('/demo-scheduling') }}">Book a Technical Demo</a>
    </div>
  </div>
</li>
<!-- SLIDE 3 -->
<li data-index="rs-3" data-transition="parallaxtoright" data-delay="6500">
  <!-- MAIN IMAGE -->
  <img src="{{asset('dist/images/slide3.jpg')}}"
    class="rev-slidebg"
    data-bgposition="center center"
    data-bgfit="cover"
    data-bgrepeat="no-repeat">
  <!-- SPOTLIGHT PANEL (sits behind the text layers) -->
  <div class="tp-caption"
    data-x="center" data-y="top" data-voffset="85"
    data-width="['940','820','640','320']"
    data-height="['440','440','440','470']"
    data-start="600"
    data-transform_in="opacity:0;s:600;"
    data-transform_out="opacity:0;s:300"
    style="width:940px; height:440px; max-width:94vw; background:radial-gradient(ellipse at center, rgba(255,255,255,.45) 0%, rgba(255,255,255,.32) 58%, rgba(255,255,255,.10) 100%); border:0; border-radius:18px; -webkit-backdrop-filter:blur(2px); backdrop-filter:blur(2px); pointer-events:none;"></div>

  <!-- LAYER 1 -->
  <div class="tp-caption tp-resizeme"
    data-x="center" data-y="top" data-voffset="120"
    data-start="1200" data-transform_in="y:[100%];opacity:0;s:800;"
    data-transform_out="opacity:0;s:300" ;>
    <span class="sl-italic" style='transition: none; line-height: 28px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 0px; font-weight: 400; font-size: 17px;font-family: "Lora", serif;'>
      Multicolor Variable Data Printing for 24×7 Production
    </span>
  </div>
  <!-- LAYER 2 -->
  <div class="tp-caption tp-resizeme"
    data-x="center" data-y="top" data-voffset="190"
    data-start="1800" data-transform_in="y:[100%];opacity:0;s:800;"
    data-transform_out="opacity:0;s:300" ;>
    <div class="text-center heading-rp-small" style="transition: none; line-height: 58px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 1px; font-weight: 800; font-size: 50px;">
      High-Speed <span style="color:#7a0d7d;">Inkjet</span> Printing<br> Solutions
    </div>
  </div>
  <!-- LAYER 3 -->
  <div class="tp-caption tp-resizeme"
    data-x="center" data-y="top" data-voffset="300"
    data-start="2400" data-transform_in="y:[100%];opacity:0;s:800;"
    data-transform_out="opacity:0;s:300" ;>
    <div class="sl-italic sl-italic-2 text-center" style='transition: none; line-height: 28px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 0px; font-weight: 400; font-size: 17px;font-family: "Lora", serif;'>
      Hyperloop, Elite 4 and Razor 6: high-speed variable data printing<br>
      systems built for non-stop 24×7 production.
    </div>
  </div>
  <!-- LAYER 4 (Buttons) -->
  <div class="tp-caption tp-resizeme"
    data-x="center" data-y="top" data-voffset="430"
    data-start="2800" data-transform_in="y:[100%];opacity:0;s:800;"
    data-transform_out="opacity:0;s:300" ;>
    <div class="rev-slider-btn text-center">
      <!-- <a href="{{ url(Auth::check()?myDashboard():'/login') }}">Login</a> -->
      <a href="{{ url(Auth::check()?myDashboard():'/demo-scheduling') }}">Schedule a Demo</a>
    </div>
  </div>
</li>
</ul>
</div>
</div>
===== END PREVIOUS CAROUSEL HERO ===== --}}

{{-- ===== PREVIOUS VIDEO HERO (commented out; the banner now lives in web/partials/home/banner.blade.php) =====
<!-- VIDEO HERO STYLES (kept next to the markup so the layout cannot skip them) -->
<style>
  /* =====================================================================
     VIDEO HERO  (all classes use the hx26- prefix and are scoped to #hx26-hero)
     ===================================================================== */
  #hx26-hero {
    position: relative;
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 9;
    /* shows the full video frame at any width; min-height keeps room for the card, max-height caps very wide screens */
    min-height: 600px;
    max-height: 1100px;
    overflow: hidden;
    background: #fff url('{{ asset(' dist/images/index-wallpaper4.webp') }}') center / cover no-repeat;
}

/* VIDEO OPACITY: change 0.4 (0 = invisible, 1 = full strength) */
#hx26-hero .hx26-video {
position: absolute;
top: 0;
left: 0;
width: 100%;
height: 100%;
object-fit: cover;
object-position: center center;
opacity: 0.4 !important;
z-index: 0;
}

/* Transparent veil (the video fade is the opacity on .hx26-video above) */
#hx26-hero .hx26-veil {
position: absolute;
top: 0;
right: 0;
bottom: 0;
left: 0;
z-index: 1;
background: transparent !important;
pointer-events: none;
}

#hx26-hero .hx26-inner {
position: relative;
z-index: 2;
height: 100%;
display: flex;
align-items: center;
justify-content: center;
padding: 20px 15px;
}

/* CARD OPACITY: .30 = 30% white. Raise it toward .86 for a more solid card */
#hx26-hero .hx26-card {
position: relative;
width: 100%;
max-width: 940px;
padding: 36px 40px 34px;
text-align: center;
border-radius: 18px;
background: rgba(255, 255, 255, .30) !important;
border: 1px solid rgba(255, 255, 255, .9);
box-shadow: 0 20px 50px rgba(0, 0, 0, .12);
-webkit-backdrop-filter: blur(6px);
backdrop-filter: blur(6px);
}

#hx26-hero .hx26-eyebrow {
font-family: "Raleway", sans-serif;
font-size: 13px;
font-weight: 700;
letter-spacing: 2.5px;
text-transform: uppercase;
color: #7a0d7d;
margin: 0 0 10px;
}

#hx26-hero .hx26-title {
font-family: "Raleway", sans-serif;
font-size: 38px;
line-height: 48px;
font-weight: 800;
letter-spacing: 0;
text-transform: none;
text-align: center;
color: #333;
margin: 0 0 14px;
padding: 0;
}

#hx26-hero .hx26-title span {
color: #7a0d7d;
}

#hx26-hero .hx26-text {
font-family: "Lora", serif;
font-style: italic;
font-size: 16px;
line-height: 26px;
text-align: center;
color: #333;
max-width: 820px;
margin: 0 auto 22px;
padding: 0;
text-transform: none;
}

/* ---------- Flow: Production Line -> Supply Chain -> Consumer Engagement ---------- */
#hx26-hero .hx26-steps {
display: flex;
align-items: stretch;
justify-content: center;
gap: 0;
margin-bottom: 24px;
}

#hx26-hero .hx26-node {
display: flex;
align-items: center;
gap: 12px;
background: #fff;
border-top: 3px solid #7a0d7d;
border-radius: 12px;
padding: 10px 16px;
min-width: 230px;
text-align: left;
box-shadow: 0 6px 18px rgba(0, 0, 0, 0.10);
animation: hx26Pop .6s ease both, hx26Glow 6s ease-in-out infinite;
animation-delay: calc(1s + var(--d) / 4), var(--d);
}

#hx26-hero .hx26-ico {
flex: 0 0 42px;
width: 42px;
height: 42px;
border-radius: 50%;
background: #f3e3f4;
color: #7a0d7d;
display: flex;
align-items: center;
justify-content: center;
}

#hx26-hero .hx26-ico svg {
width: 22px;
height: 22px;
fill: none;
stroke: currentColor;
stroke-width: 1.8;
stroke-linecap: round;
stroke-linejoin: round;
}

#hx26-hero .hx26-ntxt strong {
display: block;
font-size: 14px;
line-height: 19px;
color: #111;
}

#hx26-hero .hx26-ntxt strong em {
font-style: normal;
color: #7a0d7d;
margin-right: 6px;
}

#hx26-hero .hx26-ntxt small {
display: block;
font-size: 12px;
line-height: 16px;
color: #666;
}

/* animated connector: a dot travels along the line, with an arrow head */
#hx26-hero .hx26-link {
position: relative;
flex: 0 0 54px;
align-self: center;
height: 2px;
background: repeating-linear-gradient(90deg, #7a0d7d 0 6px, transparent 6px 10px);
}

#hx26-hero .hx26-link:before {
content: "";
position: absolute;
top: -4px;
left: 0;
width: 10px;
height: 10px;
border-radius: 50%;
background: #7a0d7d;
box-shadow: 0 0 0 4px rgba(122, 13, 125, 0.18);
animation: hx26Travel 2s linear infinite;
}

#hx26-hero .hx26-link:after {
content: "";
position: absolute;
right: -2px;
top: -4px;
width: 8px;
height: 8px;
border-top: 2px solid #7a0d7d;
border-right: 2px solid #7a0d7d;
transform: rotate(45deg);
}

@keyframes hx26Pop {
from {
opacity: 0;
transform: translateY(14px) scale(.96);
}

to {
opacity: 1;
transform: none;
}
}

/* each card lights up in turn: production line, then supply chain, then consumer */
@keyframes hx26Glow {

0%,
36%,
100% {
box-shadow: 0 6px 18px rgba(0, 0, 0, 0.10);
}

10%,
24% {
box-shadow: 0 0 0 3px rgba(122, 13, 125, 0.35), 0 10px 24px rgba(122, 13, 125, 0.25);
}
}

@keyframes hx26Travel {
0% {
left: 0;
opacity: 0;
}

15% {
opacity: 1;
}

85% {
opacity: 1;
}

100% {
left: calc(100% - 10px);
opacity: 0;
}
}

#hx26-hero .hx26-btns {
display: flex;
gap: 4px;
justify-content: center;
}

#hx26-hero .hx26-btn {
display: block;
height: 50px;
line-height: 46px;
padding: 0 40px;
font-size: 12px;
font-weight: 800;
text-transform: uppercase;
text-decoration: none;
border: 2px solid #222;
transition: all .2s ease;
}

#hx26-hero .hx26-btn-dark {
background: #222;
color: #fff;
}

#hx26-hero .hx26-btn-light {
background: #fff;
color: #222;
}

#hx26-hero .hx26-btn:hover {
background: #7a0d7d;
border-color: #7a0d7d;
color: #fff;
}

#hx26-hero .hx26-pills {
display: flex;
gap: 8px;
justify-content: center;
margin-top: 22px;
}

#hx26-hero .hx26-pills span {
background: #fff;
border: 1px solid #d9c3da;
border-radius: 20px;
padding: 5px 14px;
font-size: 12px;
color: #555;
white-space: nowrap;
}

#hx26-hero .hx26-badge {
position: absolute;
z-index: 3;
background: #fff;
border-radius: 10px;
padding: 9px 16px;
font-size: 13px;
font-weight: 700;
color: #1b1b1b;
white-space: nowrap;
box-shadow: 0 6px 18px rgba(0, 0, 0, .15);
}

#hx26-hero .hx26-badge-tr {
top: -16px;
right: -30px;
}

#hx26-hero .hx26-badge-bl {
bottom: -16px;
left: -30px;
}

#hx26-hero .hx26-in {
animation: hx26Rise .8s ease both;
}

@keyframes hx26Rise {
from {
opacity: 0;
transform: translateY(24px);
}

to {
opacity: 1;
transform: none;
}
}

@media (prefers-reduced-motion: reduce) {

#hx26-hero .hx26-in,
#hx26-hero .hx26-node,
#hx26-hero .hx26-link:before {
animation: none;
}
}

@media (max-width: 991px) {
#hx26-hero .hx26-title {
font-size: 30px;
line-height: 38px;
}

#hx26-hero .hx26-badge {
display: none;
}

#hx26-hero .hx26-node {
min-width: 0;
flex: 1 1 0;
padding: 9px 12px;
}

#hx26-hero .hx26-link {
flex-basis: 30px;
}

#hx26-hero .hx26-ico {
display: none;
}
}

@media (max-width: 767px) {
#hx26-hero {
height: auto;
aspect-ratio: auto;
min-height: 560px;
}

#hx26-hero .hx26-card {
padding: 26px 18px;
}

#hx26-hero .hx26-title {
font-size: 22px;
line-height: 30px;
}

#hx26-hero .hx26-text {
font-size: 14px;
line-height: 22px;
}

#hx26-hero .hx26-text br {
display: none;
}

#hx26-hero .hx26-eyebrow {
font-size: 11px;
letter-spacing: 1.5px;
}

#hx26-hero .hx26-steps,
#hx26-hero .hx26-pills {
display: none;
}

#hx26-hero .hx26-btns {
flex-direction: column;
}

#hx26-hero .hx26-btn {
padding: 0 24px;
}
}
</style>

<!-- VIDEO HERO -->
<section class="hx26-hero" id="hx26-hero">
  <video class="hx26-video" autoplay muted loop playsinline preload="auto"
    poster="{{ asset('dist/images/index-wallpaper4.webp') }}">
    <source src="{{ asset($heroVideo) }}" type="video/mp4">
  </video>
  <!-- WHITE VEIL over the video (strength is set in .hx26-veil in the CSS) -->
  <div class="hx26-veil"></div>

  <div class="hx26-inner">
    <div class="hx26-card">
      <div class="hx26-badge hx26-badge-tr">Print &bull; Verify &bull; Track</div>
      <div class="hx26-badge hx26-badge-bl">Physical + Digital Security</div>

      <div class="hx26-eyebrow hx26-in" style="animation-delay:.2s">Secure identification. Connected supply chains.</div>
      <h1 class="hx26-title hx26-in" style="animation-delay:.4s">
        Intelligent <span>Product Security</span>, Industrial Printing<br>&amp; End-to-End <span>Traceability</span>
      </h1>
      <p class="hx26-text hx26-in" style="animation-delay:.6s">
        From high-speed variable data printing to product authentication, serialization<br>
        and supply-chain intelligence, TRACESCI helps organisations strengthen<br>
        product identity and gain greater visibility across operations.
      </p>
      <div class="hx26-steps hx26-in" style="animation-delay:.8s">
        <div class="hx26-node" style="--d:0s">
          <span class="hx26-ico"><svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M6 9V3h12v6" />
              <rect x="3" y="9" width="18" height="8" rx="2" />
              <path d="M7 14h10v7H7z" />
            </svg></span>
          <span class="hx26-ntxt"><strong><em>01</em>Production Line</strong><small>Print, inspect and serialize every product</small></span>
        </div>
        <div class="hx26-link" aria-hidden="true"></div>
        <div class="hx26-node" style="--d:2s">
          <span class="hx26-ico"><svg viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="5" cy="6" r="2.5" />
              <circle cx="19" cy="6" r="2.5" />
              <circle cx="12" cy="18" r="2.5" />
              <path d="M7.5 6h9M6.5 8l4.5 8M17.5 8l-4.5 8" />
            </svg></span>
          <span class="hx26-ntxt"><strong><em>02</em>Supply Chain</strong><small>Follow authorised events end to end</small></span>
        </div>
        <div class="hx26-link" aria-hidden="true"></div>
        <div class="hx26-node" style="--d:4s">
          <span class="hx26-ico"><svg viewBox="0 0 24 24" aria-hidden="true">
              <rect x="7" y="2" width="10" height="20" rx="2" />
              <path d="M10 12l2 2 3-4" />
            </svg></span>
          <span class="hx26-ntxt"><strong><em>03</em>Consumer Engagement</strong><small>Scan to verify and connect with the brand</small></span>
        </div>
      </div>
      <div class="hx26-btns hx26-in" style="animation-delay:1s">
        <a class="hx26-btn hx26-btn-dark" href="#printing-systems">Explore Our Solutions &rarr;</a>
        <a class="hx26-btn hx26-btn-light" href="{{ url('/demo-scheduling') }}">Book a Technical Demo</a>
      </div>

    </div>
  </div>
</section>
===== END PREVIOUS VIDEO HERO ===== --}}

<!-- BANNER (video hero) -->
@include('web.partials.home.banner')
<script>
  // PHONES: use a separate banner video (tablets and computers keep the video set in banner.blade.php)
  (function() {
    var PHONE_VIDEO = "{{ asset('dist/images/banner_mobile3.mp4') }}"; // PHONE VIDEO: change the file name here
    var v = document.querySelector('#bn26-banner .bn26-video');
    if (!v || !window.matchMedia('(max-width: 767px)').matches) return;

    function start() {
      var p = v.play();
      if (p && p.catch) p.catch(function() {});
    }

    // if the phone video cannot be loaded, go back to the normal banner video
    v.addEventListener('error', function() {
      v.removeAttribute('src');
      v.load();
      start();
    }, { once: true });

    v.src = PHONE_VIDEO;
    v.load();
    start();
  })();
</script>
<script>
  // PHONES: show the small "At a glance" card only after the banner card has scrolled away (the hiding itself is in the CSS above)
  (function() {
    var card = document.querySelector('#bn26-banner .bn26-contact');
    var main = document.querySelector('#bn26-banner .bn26-textbox');
    if (!card || !main) return;

    function check() {
      card.classList.toggle('is-waiting', main.getBoundingClientRect().bottom > 70); // 70 = where the small card sticks
    }

    check();
    window.addEventListener('scroll', check, { passive: true });
    window.addEventListener('resize', check);
  })();
</script>

<!-- the content -->
@include('web.partials.home.description')

<!-- refresh-phone -->
<style>
  /* SPACE BELOW THE CARDS in "Integrated Printing, Software & Traceability Solutions" (same as the space above the headings) */
  #printing-systems { padding-bottom: 0 !important; }
  #printing-systems #wk26-work { padding-bottom: 60px; }
  @media (max-width: 767px) {
    #printing-systems #wk26-work { padding-bottom: 40px; }
    /* SPACE ABOVE THE "SYSTEMS" AND "SOFTWARE" BUTTONS on phones */
    body:not(#_) #printing-systems #wk26-work { margin-top: 0 !important; padding-top: 20px !important; }
    #printing-systems > .spacer-20 { display: none; }
  }
</style>
<div id="printing-systems" class="refresh-phone padding-content" style="padding-top: 0px !important;">
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <div class="main-title wow zoomIn">
          <h2>Integrated Printing, Software &amp; <span style="color:#7a0d7d">Traceability Solutions</span></h2>
          <h3>Explore our machines, intelligent software and integrated solutions designed to connect every stage of the product journey</h3>
        </div>
<!-- 
        <div style="display:flex; align-items:center; justify-content:center; gap:16px;">
          <span style="display:block; width:56px; height:2px; background:#000000;"></span>
          <p class="ts-eyebrow" style="margin:0;">Integrated Printing &amp; Software Solutions</p>
          <span style="display:block; width:56px; height:2px; background:#000000;"></span>
        </div> -->
      </div>
    </div>
  </div>
  <div class="spacer-20"></div>
  @include('web.partials.home.work')
</div>
</div>
<!-- features -->
<style>
  /* "COMPLETE SOLUTIONS" ON PHONES: icon and heading on one line, text below */
  @media (max-width: 767px) {
    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-single-content {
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

    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-single-content::before,
    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-single-content::after,
    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-single-content > a { display: none !important; } /* the links are empty */

    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-single-content > :is(span, h2, p) {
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

    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-single-content > span { grid-area: 1 / 1; display: block !important; line-height: 1 !important; }
    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-single-content > h2 { grid-area: 1 / 2; font-size: 18px !important; line-height: 1.35 !important; } /* HEADING SIZE: same as the other card titles on phones */
    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-single-content > p { grid-area: 2 / 1 / auto / -1; }

    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-single-content > span i {
      position: static !important;
      display: block !important;
      width: auto !important;
      height: auto !important;
      margin: 0 !important;
      padding: 0 !important;
      font-size: 30px !important; /* ICON SIZE */
      line-height: 1 !important;
    }

    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-content .row > div { margin-bottom: 0 !important; }
    body:not(#_):not(#__):not(#___):not(#____) .solution-area .solution-content .row > div:last-child .solution-single-content { margin-bottom: 40px !important; } /* SPACE BELOW THE LAST ITEM */
  }
</style>
<div class="solution-area" style="padding: 0px 0;background-color:#fff;">
  <!-- MAIN TITLE AREA -->
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <div class="main-title wow zoomIn">
          <h2>Complete <span style="color:#7a0d7d" ;>Solutions</span></h2>
          <h3>Built around your operational needs, from the production line to the point of verification</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- END TITLE -->
  <div class="solution-content">
    <div class="container">
      <div class="row">
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content solution-single-content-no-border wow fadeInLeft">
            <h2>Industrial VDP</h2>
            <p>Print unique serial numbers, barcodes, QR codes and variable product information directly onto products and packaging, ensuring accurate identification and consistent coding across manufacturing operations.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-Chart"></i></span>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content wow fadeInUp">
            <h2>CMYK Inkjet Printing</h2>
            <p>Deliver high-quality multicolour printing for labels and packaging, supporting vibrant colour reproduction, consistent output and flexible configurations across different substrates and production requirements.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-Puzzle"></i></span>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content wow fadeInRight">
            <h2>Inspection & QC</h2>
            <p>Improve production accuracy through automated vision inspection, code verification and digital slitting. Detect printing defects, identify code errors and maintain consistent output quality throughout manufacturing operations.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-Tools"></i></span>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content solution-single-content-no-border wow fadeInLeft">
            <h2>Product Authentication</h2>
            <p>Enable reliable product verification through unique digital identities and product status information. Investigate suspicious scans, identify potential counterfeit activity and strengthen consumer trust through transparent authentication journeys.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-Shield"></i></span>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content wow fadeInUp">
            <h2>Supply-Chain Visibility</h2>
            <p>Connect production and distribution activities through integrated traceability. Manage product serialization, aggregation and movement while maintaining accurate records, improving supply chain visibility and simplifying operational reporting.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-Antenna2"></i></span>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content wow fadeInRight">
            <h2>Complete Traceability</h2>
            <p>Streamline code issuance, monitor regulated production activities and simplify compliance reporting. Maintain accurate records, enable end-to-end product traceability and improve operational oversight through integrated digital workflows.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-MessageLeft"></i></span>
          </div>
        </div>
      </div>
    </div>
  </div>
  @include('web.partials.home.industry_tab')
</div>

<!-- Pricing Table -->

<!-- Event Calendar -->

<div id="howitworks" style="background-color: #fff;">
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <div class="main-title wow zoomIn">
          <h2>From Production Line to <span style="color:#7a0d7d;">Verification</span></h2>
          <h3> A product code is most useful when it is printed, inspected, activated and linked to the business events that matter.</h3>
        </div>
      </div>
    </div>
  </div>
  <!-- END TITLE -->
  @include('web.partials.home.key_points')

</div>
@include('web.partials.home.events')
@if(!empty($blogs) && count($blogs) > 0)
<style>
  /* ---- Blog section: 3 cards visible, arrows slide to the rest ---- */
  .solution-2-area .solution-2-content>.container {
    width: 100% !important;
    max-width: 1150px;
    /* overall width: lower = smaller cards */
    padding-left: 20px;
    padding-right: 20px;
  }

  .home-blog-carousel {
    position: relative;
    --per-view: 3;
    /* cards visible at once */
    --gap: 30px;
    /* space between cards */
  }

  .home-blog-grid {
    display: flex;
    gap: var(--gap);
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    padding: 10px 2px 25px;
    /* room for the card shadow */
    scrollbar-width: none;
    -ms-overflow-style: none;
  }

  .home-blog-grid::-webkit-scrollbar {
    display: none;
  }

  .home-blog-grid>.solution-slider-content {
    flex: 0 0 calc((100% - (var(--per-view) - 1) * var(--gap)) / var(--per-view));
    scroll-snap-align: start;
    padding: 0 !important;
    margin: 0 !important;
  }

  @media (max-width: 991px) {
    .home-blog-carousel {
      --per-view: 2;
      --gap: 20px;
    }
  }

  @media (max-width: 575px) {
    .home-blog-carousel {
      --per-view: 1;
    }
  }

  .home-blog-nav {
    position: absolute;
    top: 40%;
    transform: translateY(-50%);
    z-index: 5;
    width: 44px;
    height: 44px;
    border: none;
    border-radius: 50%;
    background: #fff;
    color: #7a0d7d;
    font-size: 22px;
    line-height: 44px;
    text-align: center;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
    transition: background 0.2s ease, color 0.2s ease, opacity 0.2s ease;
  }

  .home-blog-nav:hover {
    background: #7a0d7d;
    color: #fff;
  }

  .home-blog-nav[disabled] {
    opacity: 0.35;
    cursor: default;
    pointer-events: none;
  }

  .home-blog-prev {
    left: -22px;
  }

  .home-blog-next {
    right: -22px;
  }

  @media (max-width: 767px) {
    .home-blog-prev {
      left: 0;
    }

    .home-blog-next {
      right: 0;
    }
  }

  .home-blog-grid .blog-slide-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    background: #fff;
    border-radius: 14px;
    padding: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .home-blog-grid .blog-slide-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.12);
  }

  .home-blog-grid .solution-slider-img {
    position: relative;
    width: 100%;
    height: 0;
    padding-top: 100%;
    /* square */
    overflow: hidden;
    border-radius: 10px;
  }

  .home-blog-grid .solution-slider-img img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    display: block;
  }

  .home-blog-grid .solution-slider-text {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 14px 4px 4px;
    background: transparent;
  }

  .home-blog-grid .solution-slider-text>a {
    margin-top: auto;
  }
</style>

<section class="solution-2-area grey-bg" id="home-blogs" style="margin-top:0 !important; padding-top:0 !important;">
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <div class="main-title wow zoomIn">
          <h2>Our <span style="color: #7a0d7d;">Blogs</span></h2>
          <h3>Some blogs about analytics, marketing, industry &amp; more.</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="solution-2-content">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="home-blog-carousel">

            {{-- Arrows only appear when there are more than 3 blogs to show --}}
            @if(min(count($blogs), 6) > 3)
            <button type="button" class="home-blog-nav home-blog-prev" aria-label="Previous blogs"><i class="fa fa-angle-left"></i></button>
            <button type="button" class="home-blog-nav home-blog-next" aria-label="Next blogs"><i class="fa fa-angle-right"></i></button>
            @endif

            <div class="home-blog-grid">
              @foreach($blogs as $index => $blog)
              @if($index == 6)
              @break
              @endif
              <div class="solution-slider-content">
                <div class="blog-slide-card">
                  <div class="solution-slider-img">
                    <img src="{{ asset('storage/' . $blog->image_path) }}"
                      alt="{{ $blog->title ?? 'Blog image' }}">
                  </div>
                  <div class="solution-slider-text">
                    <div class="full-intro-head">
                      <p>
                        <!-- {{$blog->publish_date ?? '--'}} <span><a href="#">Business</a></span>. -->
                      </p>
                    </div>
                    <p>{{ $blog->title ?? 'Blog Title' }}</p>
                    <!-- <p>{!!Str::limit($blog->description ?? 'Blog description', 100)!!}</p> -->
                    <a href="{{ route('blog-details', ['id' => encrypt($blog->id)]) }}">Learn More <i class="fa fa-long-arrow-right"></i></a>
                  </div>
                </div><!-- /.blog-slide-card -->
              </div>
              @endforeach
            </div>
          </div><!-- /.home-blog-carousel -->
        </div>
      </div>
    </div>
  </div>
</section>
@endif


{{-- ===== Help / Contact CTA card (above footer) ===== --}}
<style>
  #help26 {
    padding: 60px 15px 80px;
    background: #fff;
  }

  #help26 .h26-card {
    max-width: 1100px;
    margin: 0 auto;
    border-radius: 24px;
    overflow: hidden;
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    background: #fff;
    border: 1px solid #ece3ee;
    box-shadow: 0 20px 55px rgba(60, 20, 62, .12);
  }

  /* left: message */
  #help26 .h26-left {
    padding: 48px 44px;
  }

  #help26 .h26-eyebrow {
    display: inline-block;
    margin-bottom: 16px;
    padding: 6px 14px;
    border-radius: 20px;
    background: #f6e9f7;
    color: #7a0d7d;
    font: 700 12px "Raleway", Arial, sans-serif;
    letter-spacing: 1.4px;
    text-transform: uppercase;
  }

  #help26 h2 {
    margin: 0 0 14px;
    font: 800 34px/1.25 "Raleway", Arial, sans-serif;
    color: #14130f;
    text-transform: none;
    letter-spacing: 0;
  }

  #help26 h2 .h26-word {
    display: inline-block;
    color: #7a0d7d;
    transition: opacity .35s ease, transform .35s ease;
  }

  #help26 h2 .h26-word.is-out {
    opacity: 0;
    transform: translateY(8px);
  }

  #help26 .h26-left p {
    margin: 0 0 26px;
    font: 500 16px/1.7 "Raleway", Arial, sans-serif;
    color: #5c5a52;
  }

  #help26 .h26-main {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    height: 52px;
    padding: 0 30px;
    border-radius: 30px;
    text-decoration: none;
    color: #fff;
    background: linear-gradient(135deg, #8f1a92, #6a0a6c);
    font: 800 13px "Raleway", Arial, sans-serif;
    letter-spacing: .8px;
    text-transform: uppercase;
    box-shadow: 0 10px 22px rgba(122, 13, 125, .35);
    transition: transform .25s ease, box-shadow .25s ease;
  }

  #help26 .h26-main:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 28px rgba(122, 13, 125, .45);
    color: #fff;
  }

  #help26 .h26-main .arr {
    display: inline-block;
    transition: transform .25s ease;
  }

  #help26 .h26-main:hover .arr {
    transform: translateX(6px);
  }

  /* right: clickable option tiles */
  #help26 .h26-right {
    padding: 36px 36px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 14px;
    background: radial-gradient(circle at 85% 10%, #f3dff4 0%, #f8f2f4 55%, #f5f0e6 100%);
  }

  #help26 .h26-tile {
    position: relative;
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 20px;
    border-radius: 16px;
    text-decoration: none;
    background: #fff;
    border: 1px solid #efe6f0;
    color: #14130f;
    box-shadow: 0 4px 14px rgba(40, 35, 25, .08);
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
  }

  #help26 .h26-tile:hover {
    transform: translateX(-8px);
    border-color: #c98ccc;
    color: #14130f;
    box-shadow: 0 14px 28px rgba(122, 13, 125, .2);
  }

  #help26 .h26-ico {
    flex: 0 0 46px;
    width: 46px;
    height: 46px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f6e9f7;
    color: #7a0d7d;
    transition: background .3s, color .3s;
  }

  #help26 .h26-tile:hover .h26-ico {
    background: #7a0d7d;
    color: #fff;
  }

  #help26 .h26-ico svg {
    width: 22px;
    height: 22px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  #help26 .h26-txt {
    flex: 1;
    min-width: 0;
  }

  #help26 .h26-txt strong {
    display: block;
    font: 700 15px/1.3 "Raleway", Arial, sans-serif;
  }

  #help26 .h26-txt small {
    display: block;
    margin-top: 2px;
    font: 500 12.5px/1.4 "Raleway", Arial, sans-serif;
    color: #77735f;
  }

  #help26 .h26-go {
    color: #7a0d7d;
    font-size: 20px;
    transition: transform .3s ease;
  }

  #help26 .h26-tile:hover .h26-go {
    transform: translateX(5px);
  }

  @media (max-width: 860px) {
    #help26 .h26-card {
      grid-template-columns: 1fr;
    }

    #help26 .h26-left {
      padding: 34px 26px 26px;
    }

    #help26 .h26-right {
      padding: 26px;
    }

    #help26 h2 {
      font-size: 27px;
    }

    #help26 .h26-tile:hover {
      transform: translateY(-4px);
    }
  }

  @media (max-width: 480px) {
    #help26 {
      padding: 40px 12px 60px;
    }

    #help26 .h26-card {
      border-radius: 18px;
    }

    #help26 h2 {
      font-size: 23px;
    }

    #help26 .h26-left p {
      font-size: 14.5px;
    }

    #help26 .h26-main {
      width: 100%;
      justify-content: center;
    }
  }

  @media (prefers-reduced-motion: reduce) {

    #help26 .h26-word,
    #help26 .h26-tile,
    #help26 .h26-main,
    #help26 .h26-go,
    #help26 .h26-ico {
      transition: none;
    }
  }
</style>

<section id="help26">
  <div class="h26-card">

    <div class="h26-left">
      <span class="h26-eyebrow">Curious? Let's talk</span>
      <h2 style="font-size: 28px;font-weight:bold;">Want to know more about <span class="h26-word" id="h26Word">Hyperloop</span>?</h2>
      <p>Contact us and learn everything in detail from our experts. From printing systems to serialization, authentication and traceability, we will walk you through it.</p>
      <!-- <a class="h26-main" href="{{ url('/contact') }}">Contact Us <span class="arr">&rarr;</span></a> -->
    </div>

    <div class="h26-right">
      <a class="h26-tile" href="{{ route('contact-us') }}">
        <span class="h26-ico"><svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 5h16v11H8l-4 4z" />
          </svg></span>
        <span class="h26-txt"><strong>Talk to an expert</strong><small>Get answers to your questions</small></span>
        <span class="h26-go">&rarr;</span>
      </a>
      <a class="h26-tile" href="{{ url('/demo-scheduling') }}">
        <span class="h26-ico"><svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="5" width="18" height="16" rx="2" />
            <path d="M3 10h18M8 3v4M16 3v4" />
          </svg></span>
        <span class="h26-txt"><strong>Book a technical demo</strong><small>See the platform in action</small></span>
        <span class="h26-go">&rarr;</span>
      </a>
      <!-- <a class="h26-tile" href="#printing-systems">
        <span class="h26-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg></span>
        <span class="h26-txt"><strong>Explore our solutions</strong><small>Learn what Tracesci can do</small></span>
        <span class="h26-go">&rarr;</span>
      </a> -->
    </div>

  </div>
</section>

<script>
  // rotating word in the heading: Hyperloop -> Elite 4 -> Razor 6 -> Cloud Solution -> Enterprise Solution
  (function() {
    var el = document.getElementById('h26Word');
    if (!el) return;
    var words = ['Hyperloop', 'Elite 4', 'Razor 6', 'Cloud Solution', 'Enterprise Solution'],
      i = 0;
    setInterval(function() {
      el.classList.add('is-out');
      setTimeout(function() {
        i = (i + 1) % words.length;
        el.textContent = words[i];
        el.classList.remove('is-out');
      }, 350);
    }, 2600);
  })();
</script>
{{-- ===== END Help / Contact CTA card ===== --}}


<!-- Testimonials -->


<x-notification></x-notification>
</div>
</div>
@endsection

@section('script')
<!-- Hero video: make sure it starts (some browsers need an explicit play call) -->
<script>
  (function() {
    var v = document.querySelector('.hx26-video');
    if (!v) return;
    v.muted = true;
    v.setAttribute('muted', '');
    var p = v.play();
    if (p && p.catch) {
      p.catch(function() {
        // autoplay was blocked: start on the first tap or click
        document.addEventListener('click', function once() {
          v.play();
          document.removeEventListener('click', once);
        });
      });
    }
    v.addEventListener('error', function() {
      console.log('Hero video error', v.error && v.error.code, v.currentSrc);
    });
  })();
</script>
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
        // showNotification('success','Success!',res.data.message)
        setTimeout(() => {
          window.location.reload()
        }, 3000)
      }).catch(err => {
        // showNotification('error','Error !',err.response.data.message)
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
  var revapi;
  jQuery(document).ready(function() {
    if (!jQuery("#slider1").length) return; // carousel is commented out; init skipped
    revapi = jQuery("#slider1").show().revolution({
      sliderType: "standard",
      sliderLayout: "fullscreen",
      delay: 300, // 2 seconds per slide
      navigation: {
        onHoverStop: "off", // keep sliding even while the mouse is over it
        arrows: {
          enable: true,
          style: "uranus",
          hide_onleave: false
        }
      },
      stopLoop: "off", // keep looping forever
      stopAfterLoops: -1,
      stopAtSlide: -1,
      disableProgressBar: "on",
      fullScreenOffsetContainer: "" // add header selector if needed
    });
    // removed: revapi.revpause();
  });
</script>

<!-- Blog carousel: arrows slide one card at a time -->
<script>
  (function() {
    function initBlogCarousel() {
      var wrap = document.querySelector('.home-blog-carousel');
      if (!wrap) return;

      var track = wrap.querySelector('.home-blog-grid');
      var prev = wrap.querySelector('.home-blog-prev');
      var next = wrap.querySelector('.home-blog-next');

      // Arrows are not rendered when there are 3 or fewer blogs, so stop safely
      if (!track || !prev || !next) return;

      // Scroll distance = one card + the gap
      function step() {
        var card = track.querySelector('.solution-slider-content');
        if (!card) return track.clientWidth;
        var styles = getComputedStyle(track);
        var gap = parseFloat(styles.columnGap || styles.gap) || 0;
        return card.getBoundingClientRect().width + gap;
      }

      // Disable arrows at the ends, hide them if all cards already fit
      function updateArrows() {
        var max = track.scrollWidth - track.clientWidth - 2;
        prev.disabled = track.scrollLeft <= 2;
        next.disabled = track.scrollLeft >= max;

        var hide = track.scrollWidth <= track.clientWidth + 2;
        prev.style.display = next.style.display = hide ? 'none' : '';
      }

      prev.addEventListener('click', function() {
        track.scrollBy({
          left: -step(),
          behavior: 'smooth'
        });
      });

      next.addEventListener('click', function() {
        track.scrollBy({
          left: step(),
          behavior: 'smooth'
        });
      });

      track.addEventListener('scroll', updateArrows, {
        passive: true
      });

      // Recalculate after a resize (debounced so it doesn't run on every pixel)
      var resizeTimer;
      window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(updateArrows, 100);
      });

      // Images load after the page, which can change the width, so check again
      window.addEventListener('load', updateArrows);

      updateArrows();
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initBlogCarousel);
    } else {
      initBlogCarousel();
    }
  })();
</script>
<!-- Closes the empty space between "From Production Line to Verification" and "Our Blogs" -->
<script>
  (function() {
    var KEEP = 30; // SPACE LEFT below the last content, in px (the "Our Blogs" heading adds its own space above)

    var blogs = document.getElementById('home-blogs');
    var start = document.getElementById('howitworks');
    if (!blogs || !start) return;

    // everything from "Production Line" up to "Our Blogs"
    var blocks = [];
    for (var n = start; n && n !== blogs; n = n.nextElementSibling) {
      if (!/^(STYLE|SCRIPT|LINK|TEMPLATE)$/.test(n.tagName)) blocks.push(n);
    }
    if (!n) return;

    var plain = /^(transparent|rgba\(0, 0, 0, 0\)|rgb\(255, 255, 255\)|rgb\(24[5-9], 24[5-9], 24[5-9]\))$/;

    // lowest point of the real content (text, pictures, bordered or coloured boxes); null = nothing to see
    function contentBottom(block) {
      var low = null;
      function add(r) {
        if (r.width > 1 && r.height > 1 && (low === null || r.bottom > low)) low = r.bottom;
      }
      var walk = document.createTreeWalker(block, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT);
      while (walk.nextNode()) {
        var el = walk.currentNode;
        if (el.nodeType === 3) {
          if (!el.nodeValue.trim() || /^(STYLE|SCRIPT|NOSCRIPT|TEMPLATE)$/.test(el.parentElement.tagName)) continue;
          var range = document.createRange();
          range.selectNodeContents(el);
          add(range.getBoundingClientRect());
        } else if (/^(IMG|SVG|VIDEO|CANVAS|IFRAME|INPUT|BUTTON)$/i.test(el.tagName)) {
          add(el.getBoundingClientRect());
        } else {
          var c = getComputedStyle(el);
          if (parseFloat(c.borderBottomWidth) > 0 && c.borderBottomStyle !== 'none' || c.boxShadow !== 'none' ||
            c.backgroundImage !== 'none' || !plain.test(c.backgroundColor)) add(el.getBoundingClientRect());
        }
      }
      return low;
    }

    function close() {
      blocks.forEach(function(b) {
        b.style.removeProperty('display');
        b.style.removeProperty('margin-bottom');
        var low = contentBottom(b);
        if (low === null) {
          b.style.setProperty('display', 'none', 'important');   // empty section: no space at all
          return;
        }
        var own = parseFloat(getComputedStyle(b).marginBottom) || 0;
        var extra = b.getBoundingClientRect().bottom + Math.max(own, 0) - low - KEEP;
        if (extra > 1) b.style.setProperty('margin-bottom', (own - extra) + 'px', 'important');
      });
    }

    var timer;
    function later() {
      clearTimeout(timer);
      timer = setTimeout(close, 120);
    }

    close();
    window.addEventListener('load', later);
    window.addEventListener('resize', later);
    // pictures that load late change the height, so measure again
    blocks.forEach(function(b) {
      b.addEventListener('load', later, true);
    });
  })();
</script>
@endsection