@extends('web.layouts.app')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .blog-split {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
  }

  .blog-split-img {
    --blog-img-size: 40vh;            /* square size - change to 4vh if needed */
    width: var(--blog-img-size);
    max-width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    margin: 0 auto;
    border-radius: 12px;
  }

  .blog-split-img img {
    width: 100%;
    object-fit: contain;
    object-position: center;
    display: block;
  }

  .blog-split .full-intro-head h2 {
    margin-top: 0;
  }
  .full-intro-area {
  padding-top: 60px !important;
  padding-bottom: 60px;
}

  /* ---- shift image 20% further left on desktop ---- */
  @media (min-width: 992px) {
    .blog-split-img {
      transform: translateX(-20%);
    }
  }

  /* ---- description wrapped in big faded inverted commas ---- */
  .blog-quote {
    margin: 10px 0 30px;
  }

  /* text at full strength - only the quote marks are faded */
  .blog-quote,
  .blog-quote p,
  .blog-quote li,
  .blog-quote span:not(.quote-mark) {
    color: #222 !important;
    opacity: 1 !important;
  }

  .blog-quote .quote-mark {
    font-family: Georgia, "Times New Roman", serif;
    font-size: 4em;
    line-height: 0;              /* stops the mark from pushing lines apart */
    font-style: normal;
    color: #7a0d7d;
    opacity: 0.25;
    vertical-align: -0.4em;
    user-select: none;
  }

  .blog-quote .quote-open {
    margin-right: 6px;
  }

  .blog-quote .quote-close {
    margin-left: 4px;
  }

  @media (max-width: 991px) {
    .blog-split-img {
      margin-bottom: 30px;
    }
  }

  /* =====================================================================
     THEME: same style as the other pages. The page layout is unchanged.
     ===================================================================== */
  .bd {
    --section-space: 110px; /* SECTION SPACING: space above and below the article */
    --radius: 8px;          /* CORNERS: banner card and blog image */
    --h2: 28px;             /* BLOG TITLE SIZE */
  }
  /* the big quote marks keep their own font */
  body:not(#_) .bd *:not(i):not(.quote-mark) {
    font-family: 'Raleway', sans-serif !important;
    font-variant-numeric: lining-nums;
  }

  /* BANNER: same design as the other pages */
  #ind26-hero {
    position: relative;
    width: 100%;
    min-height: 95vh; /* BANNER HEIGHT: 95% of the screen, same as the other pages */
    display: flex;
    margin: 0;
    padding: 0;
    overflow: hidden;
    background: #000;
    /* clips the fixed image to this section, so the next one slides over it */
    -webkit-clip-path: inset(0);
    clip-path: inset(0);
  }

  /* FIXED IMAGE. The picture itself comes from the class blog-standard-area in the theme CSS */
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
    /* PHONE POSITION: center = middle of the screen; flex-end = near the bottom */
    #ind26-hero .ind26-inner { align-items: center; padding: 84px 15px calc(84px - 5vh); } /* top space keeps the card clear of the menu */
    #ind26-hero .ind26-card { padding: 10px 0; }
    #ind26-hero .ind26-textbox { padding: 22px 18px; }
    body:not(#_) #ind26-hero .ind26-title { font-size: 30px !important; margin-bottom: 14px !important; }
    body:not(#_) #ind26-hero .ind26-text { font-size: 16px !important; }
    #ind26-hero .ind26-text br { display: none; }
  }

  @media (max-width: 480px) {
    body:not(#_) #ind26-hero .ind26-title { font-size: 26px !important; }
  }
  body:not(#_) #ind26-hero .ind26-title:last-child { margin-bottom: 0 !important; }

  /* equal space above and below the article */
  body:not(#_) .bd .full-intro-area {
    margin: 0 !important;
    padding-top: var(--section-space) !important;
    padding-bottom: var(--section-space) !important;
  }
  .bd :is(.blog-split-img, .blog-split-img img) { border-radius: var(--radius); }

  /* blog title */
  body:not(#_):not(#__) .bd .full-intro-head h2 {
    font-size: var(--h2) !important;
    font-weight: 700 !important;
    line-height: 1.25 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
    color: var(--ts-heading, #14130f) !important;
    margin: 0 0 14px !important;
    padding: 0 !important;
  }

  /* date and author */
  body:not(#_):not(#__) .bd .full-intro-head p {
    font-size: 13px !important;
    font-weight: 500 !important;
    line-height: 1.8 !important;
    color: #767676 !important;
  }
  body:not(#_):not(#__) .bd .full-intro-head p span { font: inherit !important; font-weight: 700 !important; color: #7a0d7d !important; }

  /* article text */
  body:not(#_):not(#__) .bd :is(.blog-quote, .blog-quote p, .blog-quote li) {
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1.8 !important;
    letter-spacing: 0 !important;
  }
  body:not(#_):not(#__) .bd .blog-quote :is(h1, h2, h3, h4, h5, h6) {
    font-size: 20px !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
    color: #14130f !important;
  }

  /* share line */
  body:not(#_):not(#__) .bd .blog-social p { margin-bottom: 0 !important; }
  body:not(#_):not(#__) .bd .blog-social p > span { font-size: 15px !important; font-weight: 700 !important; color: #14130f !important; }
</style>

<div class="bd">

<!-- =========================
      START PAGE TITLE SECTION
      ============================== -->
{{-- BANNER (same design as the other pages) --}}
<section id="ind26-hero">
  <div class="ind26-bg page-title-area blog-standard-area"></div>
  <div class="ind26-veil"></div>

  <div class="ind26-inner">
    <div class="ind26-card">
      <div class="ind26-textbox ind26-in" style="animation-delay:.2s">
        <h1 class="ind26-title ind26-in" style="animation-delay:.4s">Blog <span>Details</span></h1>
      </div>
    </div>
  </div>
</section>
<!-- =========================
      END PAGE TITLE SECTION
      ============================== -->

<!-- =========================
        START FULL INTRO SECTION
      ============================== -->
<section class="full-intro-area">
  <div class="container">
    @if(!empty($blog))
    <div class="row blog-split">

      <!-- LEFT: IMAGE -->
      <div class="col-md-6 col-sm-12">
        <div class="blog-split-img">
          <img src="{{ asset('storage/' . $blog->image_path) }}" alt="{{ $blog->title }}">
        </div>
      </div>

      <!-- RIGHT: CONTENT -->
      <div class="col-md-6 col-sm-12">
        <div class="blog-single">
          <div class="full-intro-head text-left">
            <h2>{{ $blog->title }}</h2>
            <p>
              {{ $blog->publish_date ?? '--' }}. By: <span>{{ $blog->publish_by ?? 'Blog Published By' }}</span>
            </p>
          </div>

          <div class="full-intro-content text-left">
            @php
              $openMark  = '<span class="quote-mark quote-open">&ldquo;</span>';
              $closeMark = '<span class="quote-mark quote-close">&rdquo;</span>';
              $desc = trim($blog->description ?? 'Blog description');

              // put the opening mark right before the first word
              if (preg_match('/^\s*<(p|div|h[1-6])\b[^>]*>/i', $desc, $m)) {
                  $desc = substr_replace($desc, $m[0] . $openMark, 0, strlen($m[0]));
              } else {
                  $desc = $openMark . $desc;
              }

              // put the closing mark right after the last word
              if (preg_match('/<\/(p|div|h[1-6])>\s*$/i', $desc, $m, PREG_OFFSET_CAPTURE)) {
                  $desc = substr_replace($desc, $closeMark, $m[0][1], 0);
              } else {
                  $desc = $desc . $closeMark;
              } 
            @endphp

            <div class="blog-quote">
              {!! $desc !!}
            </div>

            <div class="blog-social text-left">
              <p>
                <span>Share This Article : </span>
                <a href="https://www.facebook.com/tracesciSolutions/"><i class="fa fa-facebook"></i></a>
                <a href="https://in.linkedin.com/company/tracesci-solutions-pvt-ltd"><i class="fa fa-linkedin"></i></a>
                <a href="https://www.youtube.com/@TracesciGlobal"><i class="fa fa-youtube-play"></i></a>
              </p>
            </div>
          </div>
        </div>
      </div>

    </div>
    @endif
  </div>
</section>
<!-- =========================
        END FULL INTRO SECTION
      ============================== -->

</div>{{-- /.bd --}}

@endsection