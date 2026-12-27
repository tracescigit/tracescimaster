@extends('web.layouts.app')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  /* ---- wider page area: less empty margin on the left and right ---- */
  .blog-page-container {
    width: 100%;
    max-width: 1400px;          /* raise for even less side margin */
    padding-left: 20px;
    padding-right: 20px;
    padding-top: 40px;
  }

  /* ---- 3-column grid, equal-height cards ---- */
  .blog-grid {
    display: flex;
    flex-wrap: wrap;
    margin-top: 40px;
    margin-left: -10px;          /* matches the column padding below */
    margin-right: -10px;
  }

  .blog-grid > [class*="col-"] {
    display: flex;
    margin-bottom: 20px;
    padding-left: 10px;          /* 20px gap between cards (Bootstrap default is 30px) */
    padding-right: 10px;
  }

  .blog-card {
    display: flex;
    flex-direction: column;
    width: 100%;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
    transition: transform 0.3s ease;
  }

  .blog-card:hover {
    transform: translateY(-6px);
  }

  /* ---- same-size image for every blog ---- */
  .blog-card-img {
    display: block;
    width: calc(100% - 24px);   /* leaves 12px of padding on each side */
    margin: 12px 12px 0;        /* padding around the image inside the card */
    aspect-ratio: 1 / 1;        /* square - change to 4 / 3 or 16 / 9 if preferred */
    overflow: hidden;
    border-radius: 10px;        /* rounded image corners */
  }

  .blog-card-img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    display: block;
  }

  .blog-card-body {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 22px;
  }

  .blog-card-date {
    font-size: 13px;
    color: #999;
    margin: 0 0 8px;
  }

  .blog-card-title {
    font-size: 20px;
    font-weight: 700;
    line-height: 1.4;
    margin: 0 0 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;       /* title max 2 lines */
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .blog-card-title a {
    color: #111;
  }

  .blog-card-title a:hover {
    color: #7a0d7d;
    text-decoration: none;
  }

  /* ---- description: 3 lines then ... ---- */
  .blog-card-desc {
    color: #666;
    font-size: 15px;
    line-height: 1.7;
    margin: 0 0 12px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .blog-card-author {
    font-size: 13px;
    color: #999;
    margin: 0 0 15px;
  }

  .blog-card-author span {
    color: #7a0d7d;
    margin-left: 4px;
  }

  /* ---- Learn More pinned to bottom of the card ---- */
  .blog-card-link {
    margin-top: auto;
    font-weight: 600;
    color: #7a0d7d;
  }

  .blog-card-link:hover {
    color: #111;
    text-decoration: none;
  }

  .blog-card-link i {
    margin-left: 6px;
    transition: margin-left 0.3s ease;
  }

  .blog-card-link:hover i {
    margin-left: 10px;
  } 
  /* =====================================================================
     THEME: same style as the other pages. The page layout is unchanged.
     ===================================================================== */
  .bl {
    --section-space: 110px; /* SECTION SPACING: space above and below the blog cards */
    --radius: 8px;          /* CORNERS: banner card, blog cards and images */
    --h3: 20px;             /* blog titles */
    --card-text: 15px;
  }
  body:not(#_) .bl *:not(i) {
    font-family: 'Raleway', sans-serif !important;
    font-style: normal !important;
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
    /* PHONE BANNER IMAGE: change the file name here (computers and tablets keep the theme's picture) */
    #ind26-hero .ind26-bg { background-image: url('{{ asset('dist/images/blog_banner_mobile.webp') }}') !important; }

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

  /* equal space above and below the cards */
  body:not(#_) .bl .full-intro-area {
    margin: 0 !important;
    padding: var(--section-space) 0 !important;
  }
  body:not(#_) .bl .blog-page-container { padding-top: 0; padding-bottom: 0; }
  body:not(#_) .bl .blog-grid { margin-top: 0; margin-bottom: -20px; }

  /* blog cards */
  .bl .blog-card { border: 0; border-radius: var(--radius); box-shadow: 0 3px 12px rgba(0, 0, 0, .16); transition: transform .3s ease, box-shadow .3s ease; }
  .bl .blog-card:hover { box-shadow: 0 14px 30px rgba(0, 0, 0, .2); }
  .bl .blog-card-img { border-radius: var(--radius); }
  body:not(#_):not(#__) .bl :is(.blog-card-title, .blog-card-title a) {
    font-size: var(--h3) !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
  }
  body:not(#_):not(#__) .bl .blog-card-title a { color: #14130f !important; }
  body:not(#_):not(#__) .bl .blog-card-title a:hover { color: #7a0d7d !important; }
  body:not(#_):not(#__) .bl .blog-card-desc {
    font-size: var(--card-text) !important;
    font-weight: 500 !important;
    line-height: 1.8 !important;
    letter-spacing: 0 !important;
    color: #616161 !important;
  }
  body:not(#_):not(#__) .bl :is(.blog-card-date, .blog-card-author) {
    font-size: 13px !important;
    font-weight: 500 !important;
    color: #767676 !important;
  }
  body:not(#_):not(#__) .bl .blog-card-author span { font-weight: 700 !important; color: #7a0d7d !important; }
  body:not(#_):not(#__) .bl .blog-card-link {
    font-size: 12px !important;
    font-weight: 800 !important;
    letter-spacing: .06em !important;
    text-transform: uppercase !important;
    color: #7a0d7d !important;
  }
  body:not(#_):not(#__) .bl .blog-card-link:hover { color: #14130f !important; }

  @media (max-width: 767px) {
    .bl { --h3: 18px; }
  }
  @media (max-width: 480px) {
    .bl { --card-text: 14px; }
  }
</style>

<div class="bl">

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
        <h1 class="ind26-title ind26-in" style="animation-delay:.4s">Our <span>Blogs</span></h1>
        <p class="ind26-text ind26-in" style="animation-delay:.6s">Tracesci insights & articles, A blog about analytics, marketing & testing</p>
      </div>
    </div>
  </div>
</section>
<!-- =========================
      END PAGE TITLE SECTION
      ============================== -->

<!-- =========================  
        START BLOG GRID
      ============================== -->
@if(!empty($blogs) && count($blogs) > 0)
<section class="full-intro-area">
  <div class="container blog-page-container">
    <div class="row blog-grid">

      @foreach($blogs as $blog)
      @php
        $blogUrl = route('blog-details', ['id' => encrypt($blog->id)]);
        $plainDesc = trim(html_entity_decode(strip_tags($blog->description ?? ''), ENT_QUOTES, 'UTF-8'));
      @endphp

      <div class="col-sm-6 col-md-3">
        <div class="blog-card">

          <a href="{{ $blogUrl }}" class="blog-card-img">
            <img src="{{ asset('storage/' . $blog->image_path) }}" alt="{{ $blog->title ?? 'Blog image' }}">
          </a>

          <div class="blog-card-body">
            <p class="blog-card-date">{{ $blog->publish_date ?? '--' }}</p>

            <h3 class="blog-card-title">
              <a href="{{ $blogUrl }}">{{ $blog->title ?? 'Blog Title' }}</a>
            </h3>

            <p class="blog-card-desc">{{ $plainDesc !== '' ? $plainDesc : 'Blog description' }}</p>

            <p class="blog-card-author">By:<span>{{ $blog->publish_by ?? 'Blog Published By' }}</span></p>

            <a href="{{ $blogUrl }}" class="blog-card-link">Learn More <i class="fa fa-long-arrow-right"></i></a>
          </div>

        </div>
      </div>
      @endforeach

    </div>

    {{--<div class="row">
      <div class="col-md-12 matrics-pagination matrics-blog-pagination text-center clearfix">
        <nav>
          <ul class="pagination">
            <li><a href="#">1</a></li>
            <li><a href="#">2</a></li>
            <li>
              <a href="#" aria-label="Next">
                <i class="fa fa-angle-right"></i>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </div>--}}
  </div>
</section>
@endif
<!-- =========================
        END BLOG GRID
      ============================== -->

</div>{{-- /.bl --}}

@endsection