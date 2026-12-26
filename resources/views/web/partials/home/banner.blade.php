{{-- =====================================================================
     HOME BANNER  (resources/views/web/partials/home/banner.blade.php)
     Full-width background video (100% of the screen) with a soft white card on top.
     Content taken from the earlier carousel hero (slide 1).
     All classes use the bn26- prefix and are scoped to #bn26-banner.
     ===================================================================== --}}
@php
// BANNER VIDEO: file lives in public/web/videos/. Change only this line to swap the video.
$bannerVideo  = 'web/videos/banner_video_3.mp4';

// FLOATING CARD: products shown one after another, in this order.
// 'label' = purple label on computers, 'short' = the same label on phones.
$promoCards = [
  ['name' => 'Elite 4',   'label' => 'Color Variable Data Printing', 'short' => 'Color VDP'],
  ['name' => 'Razor 6',   'label' => 'Variable Data Printing',       'short' => 'VDP'],
  ['name' => 'Hyperloop', 'label' => 'Color Variable Data Printing', 'short' => 'Color VDP'],
];
@endphp

<style>
  #bn26-banner {
    position: relative;
    width: 100%;
    display: flex;
    /* BANNER HEIGHT: 100vh = full screen. It only grows taller if the card would not fit. */
    min-height: 100vh;
    min-height: 100svh; /* phones: the visible screen, without the address bar */
    overflow: hidden;
    /* plain black behind the video, so no image shows through it */
    background: #000;
  }

  /* VIDEO LAYER: holds the video and the dark film. clip-path keeps the fixed video
     visible only inside the banner, so the next section slides over it while scrolling.
     (Only this layer is clipped, so the sticky "At a glance" card is not affected.) */
  #bn26-banner .bn26-media {
    position: absolute;
    inset: 0;
    z-index: 0;
    -webkit-clip-path: inset(0);
    clip-path: inset(0);
  }

  /* STICKY VIDEO: stays still on screen while the page scrolls.
     VIDEO OPACITY: 0 = invisible, 1 = full strength */
  #bn26-banner .bn26-video {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    height: 100lvh;
    object-fit: cover;
    object-position: center;
    opacity: 1;
    pointer-events: none;
  }

  /* BLACK FILM over the video: .1 = 10% (raise to darken) */
  #bn26-banner .bn26-veil {
    position: absolute;
    inset: 0;
    z-index: 1;
    background: rgba(0, 0, 0, .1);
    pointer-events: none;
  }

  #bn26-banner .bn26-inner {
    position: relative;
    z-index: 2;
    flex: 1;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 110px 15px 30px; /* top space keeps the card clear of the menu */
  }

  /* CARD: invisible layout box (no background), so the video stays fully visible around the text */
  #bn26-banner .bn26-card {
    position: relative;
    width: 100%;
    max-width: 1130px;
    padding: 20px;
    text-align: center;
  }

  /* TEXT BOX: soft white see-through card with the text and buttons */
  #bn26-banner .bn26-textbox {
    width: fit-content;
    max-width: 100%;
    margin: 0 auto;
    padding: 34px 44px 36px;
    border-radius: 16px;
    background: rgba(255, 255, 255, .62); /* CARD COLOUR: lower .62 = more see-through, higher = whiter */
    border: 1px solid rgba(255, 255, 255, .45);
    box-shadow: 0 16px 40px rgba(0, 0, 0, .25);
    -webkit-backdrop-filter: blur(6px);
    backdrop-filter: blur(6px);
  }

  #bn26-banner .bn26-eyebrow {
    font-family: "Raleway", sans-serif;
    font-size: 13px;
    color: #343434;
    margin: 0 0 22px; /* space below the top line */
  }

  #bn26-banner .bn26-title {
    font-family: "Raleway", sans-serif;
    font-size: 38px;
    line-height: 52px;
    font-weight: 800;
    text-transform: none;
    color: #14130f;
    margin: 0 0 26px; /* space below the headline */
    padding: 0;
  }

  #bn26-banner .bn26-title span {
    color: #7a0d7d;
  }

  #bn26-banner .bn26-text {
    font-family: "Raleway", sans-serif;
    font-size: 16px;
    line-height: 30px;
    color: #343434;
    max-width: 900px;
    margin: 0 auto;
  }

  /* ---------- Workflow: Identify -> Verify -> Trace ---------- */
  #bn26-banner .bn26-steps {
    display: flex;
    justify-content: center;
    align-items: stretch;
    margin-bottom: 24px;
  }

  #bn26-banner .bn26-step {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 210px;
    padding: 10px 16px;
    text-align: left;
    background: #fff;
    border-top: 3px solid #7a0d7d;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, .10);
    animation: bn26Pop .6s ease both, bn26Glow 6s ease-in-out infinite;
    animation-delay: calc(1s + var(--d) / 4), var(--d);
  }

  #bn26-banner .bn26-ico {
    flex: 0 0 40px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #f3e3f4;
    color: #7a0d7d;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  #bn26-banner .bn26-ico svg {
    width: 21px;
    height: 21px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  #bn26-banner .bn26-step strong {
    display: block;
    font-size: 15px;
    line-height: 19px;
    color: #111;
  }

  #bn26-banner .bn26-step strong em {
    font-style: normal;
    color: #7a0d7d;
    margin-right: 6px;
  }

  #bn26-banner .bn26-step small {
    display: block;
    font-size: 12px;
    line-height: 16px;
    color: #666;
  }

  /* animated connector: a dot travels along the line, with an arrow head */
  #bn26-banner .bn26-link {
    position: relative;
    flex: 0 0 50px;
    align-self: center;
    height: 2px;
    background: repeating-linear-gradient(90deg, #7a0d7d 0 6px, transparent 6px 10px);
  }

  #bn26-banner .bn26-link:before {
    content: "";
    position: absolute;
    top: -4px;
    left: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #7a0d7d;
    box-shadow: 0 0 0 4px rgba(122, 13, 125, .18);
    animation: bn26Travel 2s linear infinite;
  }

  #bn26-banner .bn26-link:after {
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

  /* ---------- Buttons ---------- */
  #bn26-banner .bn26-btns {
    display: flex;
    gap: 16px; /* space between the two buttons */
    justify-content: center;
    margin-top: 28px;
  }

  #bn26-banner .bn26-btn {
    display: block;
    height: 52px;
    line-height: 48px;
    padding: 0 40px;
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    text-decoration: none;
    white-space: nowrap;
    border: 2px solid #7a0d7d;
    transition: all .2s ease;
  }

  #bn26-banner .bn26-btn-dark {
    background: #7a0d7d;
    border-color: #7a0d7d;
    color: #fff;
  }

  #bn26-banner .bn26-btn-light {
    background: transparent;
    color: #7a0d7d;
  }

  #bn26-banner .bn26-btn:hover {
    background: #14130f;
    border-color: #14130f;
    color: #fff;
  }

  /* ---------- Pills ---------- */
  #bn26-banner .bn26-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: center;
    margin-top: 22px;
  }

  #bn26-banner .bn26-pills span {
    background: rgba(255, 255, 255, .1);
    border: 1px solid rgba(255, 255, 255, .25);
    border-radius: 20px;
    padding: 5px 14px;
    font-size: 12px;
    color: #fff;
    white-space: nowrap;
  }

  /* ---------- Corner badges (desktop only) ---------- */
  #bn26-banner .bn26-badge {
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
    animation: bn26Rise .8s ease both;
  }

  #bn26-banner .bn26-badge-tr {
    top: -16px;
    right: -30px;
    animation-delay: 1.4s;
  }

  #bn26-banner .bn26-badge-bl {
    bottom: -16px;
    left: -30px;
    animation-delay: 1.6s;
  }

  /* ---------- Entrance animations ---------- */
  #bn26-banner .bn26-in {
    animation: bn26Rise .8s ease both;
  }

  @keyframes bn26Rise {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: none; }
  }

  @keyframes bn26Pop {
    from { opacity: 0; transform: translateY(14px) scale(.96); }
    to   { opacity: 1; transform: none; }
  }

  /* each step lights up in turn: identify, then verify, then trace */
  @keyframes bn26Glow {
    0%, 36%, 100% { box-shadow: 0 6px 18px rgba(0, 0, 0, .10); }
    10%, 24%      { box-shadow: 0 0 0 3px rgba(122, 13, 125, .35), 0 10px 24px rgba(122, 13, 125, .25); }
  }

  @keyframes bn26Travel {
    0%   { left: 0; opacity: 0; }
    15%  { opacity: 1; }
    85%  { opacity: 1; }
    100% { left: calc(100% - 10px); opacity: 0; }
  }

  @media (prefers-reduced-motion: reduce) {
    #bn26-banner .bn26-in,
    #bn26-banner .bn26-step,
    #bn26-banner .bn26-badge,
    #bn26-banner .bn26-link:before {
      animation: none;
    }
  }

  /* ---------- Promo card: right corner, sticky on scroll ---------- */
  #bn26-banner .bn26-contact {
    position: fixed;   /* sticky: stays on screen while the page scrolls (top is set by the script at the bottom) */
    top: 130px;        /* fallback only; the script below keeps it below the header and sticks it on scroll */
    right: 24px;
    left: auto;
    z-index: 900;
    width: 250px;
    padding: 16px 18px 18px;
    border-radius: 14px;
    text-align: left;
    background: rgba(255, 255, 255, .85); /* SMALL CARD COLOUR: whiter than the main card, because it also passes over page text */
    border: 1px solid rgba(255, 255, 255, .6);
    box-shadow: 0 12px 30px rgba(0, 0, 0, .22);
    -webkit-backdrop-filter: blur(6px);
    backdrop-filter: blur(6px);
    animation: bn26Rise .8s ease both;
    animation-delay: 1.2s;
    transition: transform .3s ease, box-shadow .3s ease, opacity .35s ease, visibility .35s ease;
  }

  /* hidden while the page is at the #help26 section (class toggled by the script at the bottom) */
  #bn26-banner .bn26-contact.is-away {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }

  #bn26-banner .bn26-contact:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 38px rgba(0, 0, 0, .3);
  }

  #bn26-banner .bn26-contact-tag {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 8px;
    font-family: "Raleway", sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    color: #14130f;
  }

  #bn26-banner .bn26-contact-tag i {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #1fae62;
    box-shadow: 0 0 0 0 rgba(31, 174, 98, .6);
    animation: bn26Pulse 2s ease-out infinite;
  }

  #bn26-banner .bn26-contact p {
    margin: 0 0 12px;
    font-family: "Raleway", sans-serif;
    font-size: 13.5px;
    font-weight: 500;
    line-height: 21px;
    color: #343434;
  }

  /* "Presenting Elite 4": purple label, purple product name */
  #bn26-banner .bn26-promo-present {
    margin: 0 0 8px;
    font-family: "Raleway", sans-serif;
  }

  /* CHANGING CONTENT: the old product moves up and out, the next one comes in from below */
  #bn26-banner .bn26-roll {
    display: grid;       /* all products share one space, so the card never changes height */
    overflow: hidden;
  }

  #bn26-banner .bn26-roll-item {
    grid-area: 1 / 1;
    min-width: 0;
    transform: translateY(100%);   /* waiting below */
    opacity: 0;
    visibility: hidden;
  }

  #bn26-banner .bn26-roll-item.is-on,
  #bn26-banner .bn26-roll-item.is-out {
    transition: transform .5s ease, opacity .5s ease, visibility .5s; /* MOVE SPEED */
  }

  #bn26-banner .bn26-roll-item.is-on {
    transform: none;
    opacity: 1;
    visibility: visible;
  }

  #bn26-banner .bn26-roll-item.is-out {
    transform: translateY(-100%);  /* moves up */
  }

  /* label pill: purple capsule with a barcode icon and a soft light sweep */
  #bn26-banner .bn26-promo-present small {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin: 0 0 6px;
    padding: 3px 9px 3px 7px;
    border-radius: 20px;
    border: 1px solid #7a0d7d;
    background: #7a0d7d;
    overflow: hidden;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .9px;
    text-transform: uppercase;
    line-height: 1.4;
    color: #fff;
  }

  #bn26-banner .bn26-promo-present small svg {
    flex: 0 0 10px;
    width: 10px;
    height: 10px;
    fill: none;
    stroke: #fff;
    stroke-width: 2.2;
    stroke-linecap: round;
  }

  #bn26-banner .bn26-promo-present small:after {
    content: "";
    position: absolute;
    top: 0;
    left: -60%;
    width: 40%;
    height: 100%;
    background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .28), transparent);
    transform: skewX(-20deg);
    animation: bn26Sheen 4s ease-in-out infinite;
  }

  /* full name on desktop, short "VDP" on phones */
  #bn26-banner .bn26-promo-present .vdp-short {
    display: none;
  }

  @keyframes bn26Sheen {
    0%, 55% { left: -60%; }
    100%    { left: 130%; }
  }

  #bn26-banner .bn26-promo-present strong {
    display: block;
    font-size: 28px;
    font-weight: 800;
    line-height: 1.15;
    color: #7a0d7d;
  }

  #bn26-banner .bn26-contact-btn {
    display: inline-block;
    height: 34px;
    line-height: 30px;
    padding: 0 18px;
    border: 2px solid #7a0d7d;
    border-radius: 20px;
    background: #7a0d7d;
    color: #fff;
    font-family: "Raleway", sans-serif;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .6px;
    text-transform: uppercase;
    text-decoration: none;
    transition: all .2s ease;
  }

  #bn26-banner .bn26-contact-btn:hover {
    background: #14130f;
    border-color: #14130f;
    color: #fff;
  }

  @keyframes bn26Pulse {
    0%   { box-shadow: 0 0 0 0 rgba(31, 174, 98, .6); }
    100% { box-shadow: 0 0 0 9px rgba(31, 174, 98, 0); }
  }

  @media (max-width: 767px) {
    #bn26-banner .bn26-contact {
      top: 80px;
      right: 12px;
      left: auto;
      width: 200px;
      padding: 12px 14px 14px;
    }

    #bn26-banner .bn26-contact p {
      font-size: 12px;
      line-height: 18px;
      margin-bottom: 10px;
    }

    #bn26-banner .bn26-promo-present small {
      font-size: 8.5px;
      padding: 2px 8px 2px 6px;
    }

    #bn26-banner .bn26-promo-present .vdp-full {
      display: none;
    }

    #bn26-banner .bn26-promo-present .vdp-short {
      display: inline;
    }

    #bn26-banner .bn26-promo-present strong {
      font-size: 22px;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    #bn26-banner .bn26-contact,
    #bn26-banner .bn26-contact-tag i,
    #bn26-banner .bn26-promo-present small:after {
      animation: none;
    }

    #bn26-banner .bn26-roll-item {
      transform: none !important;
      transition: none !important;
    }
  }

  /* ---------- Smaller screens ---------- */
  @media (max-width: 991px) {
    #bn26-banner .bn26-textbox {
      padding: 28px 30px 26px;
    }

    #bn26-banner .bn26-title {
      font-size: 30px;
      line-height: 42px;
    }

    #bn26-banner .bn26-badge {
      display: none;
    }

    #bn26-banner .bn26-step {
      min-width: 0;
      flex: 1 1 0;
      padding: 9px 12px;
    }

    #bn26-banner .bn26-link {
      flex-basis: 28px;
    }

    #bn26-banner .bn26-ico {
      display: none;
    }
  }

  @media (max-width: 767px) {
    #bn26-banner {
      min-height: 100svh;
    }

    /* PHONE POSITION: the card sits near the bottom, below the "At a glance" card */
    #bn26-banner .bn26-inner {
      align-items: flex-end;
      padding: 302px 12px 12px;
    }

    #bn26-banner .bn26-card {
      padding: 0;
    }

    #bn26-banner .bn26-textbox {
      padding: 18px 16px;
    }

    #bn26-banner .bn26-title {
      font-size: 22px;
      line-height: 32px;
      margin-bottom: 12px;
    }

    #bn26-banner .bn26-title br,
    #bn26-banner .bn26-text br {
      display: none;
    }

    #bn26-banner .bn26-text {
      font-size: 14px;
      line-height: 24px;
    }

    #bn26-banner .bn26-eyebrow {
      margin-bottom: 10px;
    }

    /* phones: hide the workflow cards and pills, as in the old banner */
    #bn26-banner .bn26-steps,
    #bn26-banner .bn26-pills {
      display: none;
    }

    #bn26-banner .bn26-btns {
      flex-direction: column;
      gap: 10px;
      margin-top: 18px;
    }

    #bn26-banner .bn26-btn {
      height: 48px;
      line-height: 44px;
      padding: 0 16px;
    }
  }

  /* ---------- Keeps the main card clear of the "At a glance" card on the right ---------- */
  /* short phones: the small card drops its sentence, so both cards fit */
  @media (max-width: 767px) and (max-height: 760px) {
    #bn26-banner .bn26-contact p {
      display: none;
    }

    #bn26-banner .bn26-inner {
      padding-top: 236px;
    }
  }

  /* laptops: a narrower card, still centred */
  @media (min-width: 1200px) and (max-width: 1679px) {
    #bn26-banner .bn26-card {
      max-width: calc(100vw - 600px);
      padding: 0;
    }

    #bn26-banner .bn26-textbox {
      padding: 30px 32px 32px;
    }

    #bn26-banner .bn26-title br,
    #bn26-banner .bn26-text br {
      display: none;
    }

    #bn26-banner .bn26-title {
      text-wrap: balance;
    }

    #bn26-banner .bn26-btn {
      padding: 0 28px;
    }
  }

  /* small laptops and landscape tablets: centred in the space left of it */
  @media (min-width: 992px) and (max-width: 1199px) {
    #bn26-banner .bn26-inner {
      padding-right: 290px;
    }

    #bn26-banner .bn26-title br,
    #bn26-banner .bn26-text br {
      display: none;
    }

    #bn26-banner .bn26-btn {
      padding: 0 20px;
    }
  }

  /* tablets: below it */
  @media (min-width: 768px) and (max-width: 991px) {
    #bn26-banner .bn26-inner {
      align-items: flex-end;
      padding-top: 360px;
    }
  }
</style>

<section class="bn26-banner" id="bn26-banner">
  {{-- no poster image: the banner stays black until the video starts --}}
  <div class="bn26-media">
    <video class="bn26-video" autoplay muted loop playsinline preload="auto">
      <source src="{{ asset($bannerVideo) }}" type="video/mp4">
    </video>
    <div class="bn26-veil"></div>
  </div>

  {{-- Product info card: right corner, sticky on scroll (products come from $promoCards at the top) --}}
  <div class="bn26-contact">
    <div class="bn26-contact-tag"><i></i> At a glance</div>
    <div class="bn26-roll">
      @foreach ($promoCards as $promo)
      <div class="bn26-roll-item {{ $loop->first ? 'is-on' : '' }}">
        <div class="bn26-promo-present">
          <small>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6v12M8 6v12M12 6v12M16 6v12M20 6v12" /></svg>
            <span class="vdp-full">{{ $promo['label'] }}</span>
            <span class="vdp-short">{{ $promo['short'] }}</span>
          </small>
          <strong>{{ $promo['name'] }}</strong>
        </div>
        <p>Questions about {{ $promo['name'] }}? Talk to our experts and learn everything in detail.</p>
      </div>
      @endforeach
    </div>
    <a class="bn26-contact-btn" href="{{ \Illuminate\Support\Facades\Route::has('get_in_touch') ? route('get_in_touch') : route('contact-us') }}">Contact Us</a>
  </div>

  <div class="bn26-inner">
    <div class="bn26-card">
      <!-- <div class="bn26-badge bn26-badge-tr">Print &bull; Verify &bull; Track</div>
      <div class="bn26-badge bn26-badge-bl">Physical + Digital Security</div> -->

      {{-- Soft white card: text and buttons --}}
      <div class="bn26-textbox bn26-in" style="animation-delay:.2s">
      <p class="bn26-eyebrow bn26-in" style="animation-delay:.2s">Secure identification. Connected supply chains.</p>

      <h1 class="bn26-title bn26-in" style="animation-delay:.4s">
        Intelligent <span>Product Security</span>, Industrial Printing <br>&amp; End-to-End <span>Traceability</span>
      </h1>

      <p class="bn26-text bn26-in" style="animation-delay:.6s">
        From high-speed variable data printing to product authentication, serialization<br>
        and supply-chain intelligence, TRACESCI helps organisations strengthen<br>
        product identity and gain greater visibility across operations.
      </p>

      {{-- Buttons --}}
      <div class="bn26-btns bn26-in" style="animation-delay:1s">
        <a class="bn26-btn bn26-btn-dark" href="#printing-systems">Explore Our Solutions &rarr;</a>
        <a class="bn26-btn bn26-btn-light" href="{{ url('/demo-scheduling') }}">Book a Technical Demo</a>
      </div>
      </div>

      {{-- Workflow cards (hidden on phones) --}}
      <!-- <div class="bn26-steps bn26-in" style="animation-delay:.8s">
        <div class="bn26-step" style="--d:0s">
          <span class="bn26-ico" aria-hidden="true"><svg viewBox="0 0 24 24">
              <path d="M4 7V5a1 1 0 0 1 1-1h2M17 4h2a1 1 0 0 1 1 1v2M20 17v2a1 1 0 0 1-1 1h-2M7 20H5a1 1 0 0 1-1-1v-2" />
              <path d="M8 8v8M11 8v8M14 8v8M17 8v8" />
            </svg></span>
          <span><strong><em>01</em>Identify</strong><small>Unique product identity</small></span>
        </div>
        <div class="bn26-link" aria-hidden="true"></div>
        <div class="bn26-step" style="--d:2s">
          <span class="bn26-ico" aria-hidden="true"><svg viewBox="0 0 24 24">
              <path d="M12 3l7 3v5c0 5-3 8-7 10c-4-2-7-5-7-10V6z" />
              <path d="M9 12l2 2l4-4" />
            </svg></span>
          <span><strong><em>02</em>Verify</strong><small>Check code and status</small></span>
        </div>
        <div class="bn26-link" aria-hidden="true"></div>
        <div class="bn26-step" style="--d:4s">
          <span class="bn26-ico" aria-hidden="true"><svg viewBox="0 0 24 24">
              <circle cx="5" cy="6" r="2.5" />
              <circle cx="19" cy="6" r="2.5" />
              <circle cx="12" cy="18" r="2.5" />
              <path d="M7.5 6h9M6.5 8l4.5 8M17.5 8l-4.5 8" />
            </svg></span>
          <span><strong><em>03</em>Trace</strong><small>Follow authorised events</small></span>
        </div>
      </div> -->

      {{-- Pills (hidden on phones) --}}
      <!-- <div class="bn26-pills bn26-in" style="animation-delay:1.2s">
        <span>Industrial printing</span>
        <span>Serialization</span>
        <span>Authentication</span>
        <span>Traceability</span>
      </div> -->
    </div>
  </div>
</section>

<script>
  /* Banner video: make sure it starts (some browsers need an explicit play call) */
  (function() {
    var v = document.querySelector('#bn26-banner .bn26-video');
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
      console.log('Banner video error', v.error && v.error.code, v.currentSrc);
    });
  })();
</script>

<script>
  /* Floating card: shows the next product every 2 seconds */
  (function() {
    var EVERY = 2000; // CHANGE TIME in ms: 2000 = 2 seconds
    var items = document.querySelectorAll('#bn26-banner .bn26-roll-item');
    if (items.length < 2) return;
    var now = 0;

    setInterval(function() {
      if (document.hidden) return;
      var old = items[now];
      now = (now + 1) % items.length;
      items.forEach(function(item) { item.classList.remove('is-out'); }); // back below, ready for its next turn
      old.classList.remove('is-on');
      old.classList.add('is-out');
      items[now].classList.add('is-on');
    }, EVERY);
  })();
</script>

<script>
  /* Sticky promo card: sits below the header over the banner, stays pinned while the page scrolls, and hides at #help26 */
  (function() {
    var banner = document.getElementById('bn26-banner');
    var card = banner && banner.querySelector('.bn26-contact');
    if (!card) return;

    var ticking = false;

    // once the entrance animation ends, release it so the fade-out (opacity) can work
    card.addEventListener('animationend', function(e) {
      if (e.target === card) card.style.animation = 'none';
    });

    function place() {
      var mobile = window.innerWidth <= 767;
      var offset = mobile ? 80 : 130;   // distance below the banner's top edge (clears the header)
      var stick  = mobile ? 70 : 100;   // distance from the top of the screen once the page scrolls (set higher if you have a fixed header)
      var top = Math.max(banner.getBoundingClientRect().top + offset, stick);
      card.style.top = top + 'px';

      // looked up here because the section comes later in the page than this script
      var help = document.getElementById('help26');
      // hide the card once the #help26 section reaches it (and keep it hidden below that)
      if (help) {
        var away = help.getBoundingClientRect().top < top + card.offsetHeight;
        card.classList.toggle('is-away', away);
      }
      ticking = false;
    }

    function onScroll() {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(place);
      }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    place();
  })();
</script>

{{-- Typography: matches the system in index.blade.php --}}
<style>
  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-eyebrow {
    font-size:13px !important;
    font-weight:700 !important;
    letter-spacing:.16em !important;
    text-transform:uppercase !important;
    font-style:normal !important;
    color:#343434 !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-title {
    font-size:var(--ts-h1,44px) !important;
    font-weight:800 !important;
    line-height:1.25 !important;
    color:var(--ts-heading,#14130f) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-title span {
    color:var(--ts-accent,#7a0d7d) !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-text {
    font-size:var(--ts-sub,17px) !important;
    font-weight:500 !important;
    line-height:1.7 !important;
    color:#343434 !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-step strong {
    font-size:16px !important;
    font-weight:700 !important;
    color:var(--ts-heading,#14130f) !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-step small {
    font-size:13px !important;
    font-weight:500 !important;
    line-height:1.5 !important;
    color:var(--ts-body,#5c5a52) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-contact p {
    font-size:13px !important;
    font-weight:500 !important;
    line-height:1.5 !important;
    color:#343434 !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-contact-tag {
    font-size:13px !important;
    font-weight:700 !important;
    letter-spacing:.16em !important;
    text-transform:uppercase !important;
    font-style:normal !important;
    color:var(--ts-heading,#14130f) !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-promo-present small {
    font-size:9px !important;
    font-weight:700 !important;
    color:#fff !important;
    text-transform:uppercase !important;
    letter-spacing:.06em !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-btn,
  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-contact-btn {
    font-size:12px !important;
    font-weight:800 !important;
    letter-spacing:.06em !important;
    text-transform:uppercase !important;
  }

  @media (min-width: 1200px) and (max-width: 1679px) {
  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-title {
    font-size:38px !important;
  }
  }

  @media (min-width: 992px) and (max-width: 1199px) {
  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-title {
    font-size:34px !important;
  }
  }

  @media (max-width: 767px) {
  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-eyebrow {
    font-size:11px !important;
    letter-spacing:.1em !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-title {
    font-size:24px !important;
  }

  body:not(#_):not(#__):not(#___) #bn26-banner .bn26-text {
    font-size:14px !important;
    line-height:1.6 !important;
  }
  }
</style>