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
@endsection
@section('content')
@php
// HERO VIDEO ADDRESS: file lives in public/web/videos/. Change only this line to swap the video.
$heroVideo = 'web/videos/tracesci_storyboard.mp4';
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

<!-- the content -->
<div class="welcome-area" style="background-color:#fff">
  <!-- MAIN TITLE AREA -->
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <div class="main-title wow zoomIn">
          <div class="main-shadow-heading">
            <h2>Hello, We Are Tracesci</h2>
          </div>
          <h2>Hello, We Are <span style="color:#7a0d7d" ;>Tracesci</span></h2>
          <h3>One Partner. Complete Printing to Traceability Solution</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="welcome-content">
    <div class="container">
      <div class="row">
        <!-- ITEM 1 -->
        <div class="col-sm-3 col-md-3">
          <div class="welcome-single-content wow fadeInLeft text-center">

            <h3>Industrial Printing</h3>
            <h2><span>01.</span> Print</h2>
            <p>
              High-speed variable data and multicolour inkjet systems for your production line
            </p>
          </div>
        </div>
        <!-- ITEM 2 -->
        <div class="col-sm-3 col-md-3">
          <div class="welcome-single-content wow fadeInDown text-center">
            <h3>Serialization</h3>
            <h2><span>02.</span> Identify</h2>
            <p>
              Unique product identity and packaging hierarchy for every unit, case and pallet
            </p>
          </div>
        </div>
        <!-- ITEM 3 -->
        <div class="col-sm-3 col-md-3">
          <div class="welcome-single-content wow fadeInUp text-center">
            <h3>Authentication</h3>
            <h2><span>03.</span> Verify</h2>
            <p>
              Check code and status with scan intelligence and suspicious-scan investigation
            </p>
          </div>
        </div>
        <!-- ITEM 4 -->
        <div class="col-sm-3 col-md-3">
          <div class="welcome-single-content wow fadeInRight text-center">
            <h3>Traceability</h3>
            <h2><span>04.</span> Trace</h2>
            <p>
              Follow authorised supply-chain events from production to distribution
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- refresh-phone -->
  <div id="printing-systems" class="refresh-phone padding-content">
    <div class="container">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="title-block">
            <div class="riven-heading text-center" data-sr="enter top wait 0.3s">
              <h2>
                High-Speed Variable Data Printing for <span style="color:#7a0d7d">24×7 Production</span>
              </h2>
            </div>
          </div>
          <div class="refresh-phone-content">
            <div class="text-desc">
              <p class="text-center">Multicolor variable data printing and automated digital slitting at up to 200 m/min (subject to substrate type), <br>with 100% online inspection at up to 250 m/min that detects scratches, stains, de-ink, foreign particles, colour deviations and logo errors.<br>UV-curable and aqueous ink systems, resolutions of 600×600 and 600×300 dpi and more, with easy operation and quick ROI.<br>Every printer connects to Tracesci serialization and authentication software, so printing, inspection and traceability work as one solution (scope depends on the selected hardware and platform configuration).</p>
            </div>
            <div style="display:flex; align-items:center; justify-content:center; gap:16px;">
              <span style="display:block; width:56px; height:2px; background:#000000;"></span>
              <p style="margin:0; font-size:14px; font-weight:700; letter-spacing:.22em; text-transform:uppercase; color:#7a0d7d;">Our Printing Systems</p>
              <span style="display:block; width:56px; height:2px; background:#000000;"></span>
            </div>
          </div>
          <div class="spacer-100"></div>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="row">

        <!-- HYPERLOOP -->
        <div class="col-md-4 col-sm-4 col-xs-12 mb-4" data-sr="enter left and move 20px wait 0.3s">
          <div class="thumbnail-game text-center">
            <a href="{{ route('product-hyperloop') }}">
              <img height="200" style="object-fit:cover;" src="{{asset('dist/images/hyperloop_mobile_banner.png')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="Hyperloop high-speed inkjet printing system" />
            </a>
          </div>
          <div class="desc text-center">
            <h2>Hyperloop</h2>
            <p style="color:#7a0d7d; font-weight:600; margin:6px 0 8px;">Slit. Inspect. Print. All in one loop.</p>
            <p style="color:#555; font-size:14px; line-height:1.7; margin:0 0 10px;">Automated digital slitting, 100% online inspection and variable data printing in a single pass. Reads 1D, 2D, QR and security codes with OCR and ICV verification, generating inspection reports automatically.</p>
            <a href="{{ route('product-hyperloop') }}" style="color:#7a0d7d; font-weight:700; font-size:14px;">Know more &rarr;</a>
          </div>
        </div>

        <!-- ELITE 4 -->
        <div class="col-md-4 col-sm-4 col-xs-12 mb-4" data-sr="enter left and move 20px wait 0.6s">
          <div class="thumbnail-game text-center">
            <a href="{{ route('product-elite4') }}">
              <img height="200" style="object-fit:cover;" src="{{asset('dist/images/elite4_section.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="Elite 4 high-speed inkjet printing system" />
            </a>
          </div>
          <div class="desc text-center">
            <h2>Elite 4</h2>
            <p style="color:#7a0d7d; font-weight:600; margin:6px 0 8px;">High-speed inkjet for 24×7 production.</p>
            <p style="color:#555; font-size:14px; line-height:1.7; margin:0 0 10px;">Multicolor high-speed variable data printing built for non-stop 24×7 production, running at up to 200 m/min depending on the substrate type. Dependable, consistent output with easy operation and quick ROI.</p>
            <a href="{{ route('product-elite4') }}" style="color:#7a0d7d; font-weight:700; font-size:14px;">Know more &rarr;</a>
          </div>
        </div>

        <!-- RAZOR 6 -->
        <div class="col-md-4 col-sm-4 col-xs-12 mb-4" data-sr="enter left and move 20px wait 0.9s">
          <div class="thumbnail-game text-center">
            <a href="{{ route('product-razor6') }}">
              <img height="200" style="object-fit:cover;" src="{{asset('dist/images/Razor6_small5.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="Razor 6 high-speed inkjet printing system" />
            </a>
          </div>
          <div class="desc text-center">
            <h2>Razor 6</h2>
            <p style="color:#7a0d7d; font-weight:600; margin:6px 0 8px;">Sharp, high-resolution variable data printing.</p>
            <p style="color:#555; font-size:14px; line-height:1.7; margin:0 0 10px;">UV-curable and aqueous ink systems deliver high-speed printing at 600×600 and 600×300 dpi and more, with sharp, consistent print quality. Simple to operate, with a quick return on your investment.</p>
            <a href="{{ route('product-razor6') }}" style="color:#7a0d7d; font-weight:700; font-size:14px;">Know more &rarr;</a>
          </div>
        </div>

      </div>
    </div>
    <div class="spacer-100"></div>
  </div>
</div>
<!-- features -->
<div class="solution-area" style="padding: 0px 0;background-color:#fff;">
  <!-- MAIN TITLE AREA -->
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <div class="main-title wow zoomIn">
          <div class="main-shadow-heading">
            <h2>Complete <span>Solutions</span></h2>
          </div>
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
            <h2>Industrial variable data</h2>
            <p>Print unique codes, barcodes, QR codes and other variable content on your products within configured production workflows.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-Chart"></i></span>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content wow fadeInUp">
            <h2>CMYK inkjet printing</h2>
            <p>Multicolour production printing with compatible application configurations for packaging and labels.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-Puzzle"></i></span>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content wow fadeInRight">
            <h2>Inspection and finishing</h2>
            <p>Vision inspection, code verification, slitting and related production-line options that fit your line configuration.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-Tools"></i></span>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content solution-single-content-no-border wow fadeInLeft">
            <h2>Product authentication</h2>
            <p>Support verification journeys and suspicious-scan investigation with product identity and status information.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-Shield"></i></span>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content wow fadeInUp">
            <h2>Supply-chain visibility</h2>
            <p>Connect production and distribution events to support serialization, aggregation, traceability and reporting.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-Antenna2"></i></span>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="solution-single-content wow fadeInRight">
            <h2>Tax stamp management</h2>
            <p>Support regulated code issuance, production monitoring and compliance reporting workflows for government programmes.
            </p>
            <a href="#"></a>
            <span><i class="icon icon-MessageLeft"></i></span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div id="howitworks" style="background-color: #f5f5f5; margin-top: 50px; ">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <div class="main-title wow zoomIn">
            <div class="main-shadow-heading">
              <h2>From Production Line to Verification</h2>
            </div>
            <h2><span>From </span>Production Line to <span style="color:#7a0d7d;">Verification</span></h2>
            <h3> A product code is most useful when it is printed, inspected, activated and linked to the business events that matter.</h3>
          </div>
        </div>
      </div>
    </div>
    <!-- END TITLE -->
    <section class="trace-process-section">
      <div class="container">
        <!-- SECTION TITLE -->
        <!-- CENTER IMAGE -->
        <div class="center-image text-center">
          <img src="{{ asset('dist/images/bbchain.png') }}"
            class="img-responsive center-block"
            alt="Printing to traceability workflow">
        </div>
        <!-- PROCESS GRID -->
        <div class="row process-grid">
          <div class="col-md-6 col-sm-6 mb-4">
            <div class="process-card">
              <div class="step-badge"><span style="color:#7a0d7d;"><strong>01.</strong></span></div>
              <h3><span style="color:#7a0d7d;">Create</span> Product Identity</h3>
              <p>
                Set up manufacturers and users, create SKUs and define packaging hierarchies. Serialization gives every unit, case and pallet a unique identity that the rest of the workflow builds on.
              </p>
            </div>
          </div>
          <div class="col-md-6 col-sm-6 mb-4">
            <div class="process-card">
              <div class="step-badge"><span style="color:#7a0d7d;"><strong>02.</strong></span></div>
              <h3>Print and <span style="color:#7a0d7d;">Inspect</span></h3>
              <p>
                Print unique QR codes, barcodes and production information at line speed with Tracesci industrial printers, then inspect and verify the codes on configured production lines.
              </p>
            </div>
          </div>
          <div class="col-md-6 col-sm-6 mb-4">
            <div class="process-card">
              <div class="step-badge"><span style="color:#7a0d7d;"><strong>03.</strong></span></div>
              <h3>Activate and <span style="color:#7a0d7d;">Record Events</span></h3>
              <p>
                Activate printed codes and link them to production and distribution events, so each product has a recorded history as it moves through packaging, dispatch and the supply chain.
              </p>
            </div>
          </div>
          <div class="col-md-6 col-sm-6 mb-4">
            <div class="process-card">
              <div class="step-badge"><span style="color:#7a0d7d;"><strong>04.</strong></span></div>
              <h3>Verify, <span style="color:#7a0d7d;">Trace</span> and Investigate</h3>
              <p>
                Verify authenticity by scan, follow authorised events across the supply chain, and use scan intelligence to investigate suspicious activity and support enforcement and reporting.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>

<!-- Pricing Table -->

<!-- Event Calendar -->
@if($events->count() > 0)
<div id="event_calendar" class="padding-content content-section" style="background-color:#fff">
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="riven-heading text-center main-title wow zoomIn" style="margin-top: 0;" data-sr="enter bottom wait 0.3s">
          <div class="main-shadow-heading">
            <h2>Events <span>Calendar</span></h2>
          </div>
          <h2>Events<span style="color:#7a0d7d" ;> Calendar</span></h2>
          <p class="text">Save the dates. We would love to see you..</p>
        </div>
      </div>
    </div>
    <div class="spacer-35"></div>
    <div class="event-container">
      <div class="event-contents row">

        @foreach($events as $event)
        <div class="event-content col-md-6 col-sm-12 col-xs-12">
          <div class="row row-event">

            <div class="event-box-conner col-md-10 col-sm-10 col-xs-10">
              <div class="event_post_content bg-gradient">

                <div class="event-thumb">
                  <img src="{{ Storage::url($event->image_path) }}" class="event-img">
                </div>


                <div class="event-desc">
                  <h3 class="title-eventpost">
                    <p class="various fancybox.ajax">
                      <b style="font-size: larger;color:#222222;">{{$event->name}}</b>
                    </p>
                  </h3>

                  <div class="event_post_desc">
                    <span style="color:#7a0d7d;"><strong>{{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d-m-Y') : '' }}</strong>
                      @if($event->end_date)
                      - <strong>{{ \Carbon\Carbon::parse($event->end_date)->format('d-m-Y') }}</strong></span>
                    @endif
                    <br>
                    <strong>{{ $event->address }}, {{ $event->city }}</strong>
                  </div>
                </div>


              </div>
            </div>

            <div class="event-box-center col-md-2 col-sm-2 col-xs-2">
              <div class="event_post_date">{{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d-m-Y') : '' }}</div>
            </div>

          </div>
        </div>
        @endforeach



      </div>
    </div>
  </div>
  @endif
  <div class="spacer-100"></div>
</div>
</div>
<div id="application" class="refresh-phone padding-content">
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="title-block">
          <div class="riven-heading text-center" data-sr="enter top wait 0.3s">
            <h2>
              Built for <span style="color:#7a0d7d" ;>Industry-Specific</span> Requirements
            </h2>
          </div>
        </div>
        <div class="refresh-phone-content">
          <div class="text-desc">
            <p class="text-center">From pharmaceuticals, seeds and agriculture to printing and packaging and government programmes, the printers, serialization and authentication software are configured around your products, production environment and operating rules.<br>Brand owners get consumer and supply chain insights such as scanning patterns, location data and suspicious activity alerts, for better strategic and operational decisions.</p>
          </div>
          <p class="industries-text">Industries we cater</p>
        </div>
        <div class="spacer-100"></div>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="row">
      <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 0.3s">
        <div class="thumbnail-game text-center">
          <img height="150" src="{{asset('dist/images/apprels.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="character-3" />
        </div>
        <div class="desc text-center">
          <h3>Apparel</h3>
        </div>
      </div>
      <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 0.6s">
        <div class="thumbnail-game text-center">
          <img height="150" src="{{asset('dist/images/food.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="character-3" />
        </div>
        <div class="desc text-center">
          <h3>Food</h3>
        </div>
      </div>
      <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 0.9s">
        <div class="thumbnail-game text-center">
          <img height="150" src="{{asset('dist/images/automobile.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="character-3" />
        </div>
        <div class="desc text-center">
          <h3>Automobile</h3>
        </div>
      </div>
      <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 1.2s">
        <div class="thumbnail-game text-center">
          <img height="150" src="{{asset('dist/images/tobacco.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="character-3" />
        </div>
        <div class="desc text-center">
          <h3>Tobacco</h3>
        </div>
      </div>
      <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 0.9s">
        <div class="thumbnail-game text-center">
          <img height="150" src="{{asset('dist/images/medicine.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="character-3" />
        </div>
        <div class="desc text-center">
          <h3>Pharma</h3>
        </div>
      </div>
      <div class="col-md-2 col-sm-2 col-xs-6 mb-4" data-sr="enter left and move 20px wait 1.2s">
        <div class="thumbnail-game text-center">
          <img height="150" src="{{asset('dist/images/drink.webp')}}" class="attachment-post-thumbnail size-post-thumbnail w-100 wp-post-image" alt="character-3" />
        </div>
        <div class="desc text-center">
          <h3>Beverages</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="spacer-100"></div>
</div>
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

<section class="solution-2-area grey-bg">
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <div class="main-title wow zoomIn">
          <h2>Our <span style="color: #7a0d7d;">Blogs</span></h2>
          <h3>Some blogs about analytics, marketing ,Industry & more.</h3>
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
@include('web.partials.home.industry_tab')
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
@endsection