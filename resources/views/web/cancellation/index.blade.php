@extends('web.layouts.app')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  /* =====================================================================
     THEME: same style as the other pages. The page layout is unchanged.
     ===================================================================== */
  .pl {
    --section-space: 110px; /* SECTION SPACING: space above and below the policy text */
    --radius: 8px;          /* CORNERS: banner card */
    --h3: 20px;             /* titles */
  }
  body:not(#_) .pl *:not(i) {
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

  /* FIXED IMAGE. The picture itself comes from the class shop-area in the theme CSS */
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

  /* policy text */
  body:not(#_) .pl .wrapper > .container {
    padding-top: var(--section-space) !important;
    padding-bottom: var(--section-space) !important;
  }
  body:not(#_) .pl .wrapper ul { margin-top: 0; margin-bottom: 0; }
  body:not(#_):not(#__) .pl .wrapper li {
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1.8 !important;
    letter-spacing: 0 !important;
    color: #616161 !important;
  }
  body:not(#_) .pl .wrapper li:first-child { padding-top: 0 !important; }
  body:not(#_) .pl .wrapper li:last-child { padding-bottom: 0 !important; margin-bottom: 0 !important; }
  body:not(#_):not(#__) .pl .wrapper h4 {
    font-size: var(--h3) !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
    text-align: left;
    color: #7a0d7d !important;
    margin-top: 0 !important;
  }
  /* GAP between a heading and its text (the empty line after each heading is hidden) */
  body:not(#_):not(#__) .pl .wrapper h4 { margin-bottom: 10px !important; padding-bottom: 0 !important; }
  body:not(#_) .pl .wrapper li > br { display: none; }
  body:not(#_):not(#__) .pl .wrapper li a { font-weight: 700 !important; color: #7a0d7d !important; }
  body:not(#_):not(#__) .pl .wrapper li a:hover { color: #14130f !important; }

  @media (max-width: 767px) {
    .pl { --h3: 18px; }
  }
</style>

<div class="pl">

{{-- BANNER (same design as the other pages) --}}
<section id="ind26-hero">
  <div class="ind26-bg page-title-area shop-area"></div>
  <div class="ind26-veil"></div>

  <div class="ind26-inner">
    <div class="ind26-card">
      <div class="ind26-textbox ind26-in" style="animation-delay:.2s">
        <h1 class="ind26-title ind26-in" style="animation-delay:.4s">Cancellation and <span>refund policy</span></h1>
        <p class="ind26-text ind26-in" style="animation-delay:.6s">Understand our cancellation terms and refund process before making a booking.</p>
      </div>
    </div>
  </div>
</section>

<div id="main" class="wrapper">
	<div class="container" style="text-align: justify;">
		
		<ul class="text-gray-600">

			<li class="list-style-bullet px-6 p-3">
				<h4 style="color: #7a0d7d;font-weight: bold;">Cancellation and Refund Policy :</h4>
				<strong></strong>
				<br>
				Tracesci Pvt Ltd. has not have any cancellation or refund policy. Once the payment has been made on the platform no refunds will be processed.
			</li>

			<li class="list-style-bullet px-6 p-3">
				<h4 style="color: #7a0d7d;font-weight: bold;">What if I have any concerns related content / services ?</h4>
	
				<br>
				You can always reach out to us through chat box or through mail  <a href="mailto:wecare@tracesci.in"> wecare@tracesci.in </a> and our team will resolve your issues.
			</li>

			
		</ul>
	</div>
</div>

</div>{{-- /.pl --}}
@endsection