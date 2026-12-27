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
    --head-gap: 10px;       /* GAP between a heading and its text */
    --topic-gap: 32px;      /* GAP between one topic and the next */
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
  body:not(#_):not(#__) .pl .wrapper :is(p, li) {
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1.8 !important;
    letter-spacing: 0 !important;
    color: #616161 !important;
  }
  /* no extra space before the first line and after the last one */
  body:not(#_) .pl .wrapper > .container > p { margin-top: 0 !important; padding-top: 0 !important; }
  body:not(#_) .pl .wrapper > .container > ul { margin-bottom: 0 !important; }
  body:not(#_) .pl .wrapper > .container > ul > li:last-child { margin-bottom: 0 !important; padding-bottom: 0 !important; }
  body:not(#_):not(#__) .pl .wrapper h4 {
    font-size: var(--h3) !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
    text-align: left;
    color: #7a0d7d !important;
    margin: 0 0 var(--head-gap) !important;
    padding: 0 !important;
  }
  /* same gaps for every topic */
  body:not(#_) .pl .wrapper > .container > p { margin-bottom: var(--topic-gap) !important; padding-bottom: 0 !important; }
  body:not(#_) .pl .wrapper > .container > ul > li { margin: 0 0 var(--topic-gap) !important; padding-top: 0 !important; padding-bottom: 0 !important; }
  body:not(#_) .pl .wrapper > .container > ul > li:last-child { margin-bottom: 0 !important; }
  body:not(#_) .pl .wrapper li > ul { margin-top: 0 !important; margin-bottom: 0 !important; }
  body:not(#_) .pl .wrapper li > ul > li { margin: 0 0 8px !important; padding-top: 0 !important; padding-bottom: 0 !important; }
  body:not(#_) .pl .wrapper li > ul > li:last-child { margin-bottom: 0 !important; }

  @media (max-width: 767px) {
    .pl { --h3: 18px; }
  }
</style>

<div class="pl">

{{-- BANNER (same design as the other pages) --}}
<section id="ind26-hero">
  <div class="ind26-bg page-title-area shop-area2"></div>
  <div class="ind26-veil"></div>

  <div class="ind26-inner">
    <div class="ind26-card">
      <div class="ind26-textbox ind26-in" style="animation-delay:.2s">
        <h1 class="ind26-title ind26-in" style="animation-delay:.4s">Terms <span>of use</span></h1>
        <p class="ind26-text ind26-in" style="animation-delay:.6s">Use of this website implies acceptance of our Terms of Use.</p>
      </div>
    </div>
  </div>
</section>

<div id="main" class="wrapper" > 
	<div class="container" style="text-align: justify;">
		<p class="text-gray-900 mb-4 p-6">Please read the following Terms of Use carefully before using our website. With the beginning of the use of our website, the validity of these Terms of Use in the respective version is accepted:
		</p>
		<ul class="text-gray-600">
			<li class="list-style-bullet px-6 p-3">
				<h4 style="color: #7a0d7d;font-weight: bold;">Scope :</h4>
				The use of the website is subject exclusively to the following conditions. In individual cases, these Terms of Use may be amended, modified or replaced by further conditions, e.g. for the purchase of products and/or services. On the Website we provide users with certain information such as data, texts, logos, layouts, graphics, photos, illustrations, videos, animations, pictures, documents, software and similar material or other information (hereinafter collectively referred to as 'Content') for retrieval or download. 
			</li>
			<li class="list-style-bullet px-6 p-3">
				
				<h4 style="color: #7a0d7d;font-weight: bold;">External Links :</h4>
				The Website may refer directly or indirectly to external website and contain links to other external website that are not maintained by us. These external website contain information from natural and/or legal persons who are legally independent of and are subject to the liability of the respective website operator. We are neither responsible for the content of these external website and the links listed therein, nor are these contents checked, approved, supported, confirmed or made our own. We have no influence whatsoever on the current and future design of the linked website. The use of external links and external website is at the user's own risk. 
			</li>
			<li class="list-style-bullet px-6 p-3">
				<h4 style="color: #7a0d7d;font-weight: bold;">Liability :</h4>
				The Website have been designed with the utmost care and are regularly updated. Nevertheless, we do not accept any liability for the accuracy, up-to-dateness, correctness, completeness, accuracy, usefulness or usability of the Content contained therein or the freedom from intellectual property rights and other rights of third parties. We do not make any representations regarding the suitability of the Contents of the Website for specific purposes and do not make any guarantees or representations regarding any general or specific characteristics. 
				<br>
				Our liability shall be excluded, unless there is a mandatory liability under the applicable law or in case of intent or gross negligence, injury to life, body or health, the assumption of a guarantee of quality, fraudulent concealment of a defect or breach of essential contractual obligations. However, damages for the breach of essential contractual obligations shall be limited to the foreseeable, typically occurring damages, unless in case of intent or gross negligence. A change in the burden of proof to the detriment of the user shall not be implied hereby. The Content of the Website shall not be deemed to be an offer in the legal sense. We make every effort to keep the Website free of viruses. Nevertheless, we accept no liability that Contents obtained from the user via the Website are free of viruses or harmful components. The user is responsible for ensuring that adequate security precautions and checking mechanisms are in place.  
			</li>
			<li class="list-style-bullet px-6 p-3">
				<h4 style="color: #7a0d7d; font-weight: bold;">Trademarks, Copyright and other Rights:</h4>
				The Contents of the Website and their arrangement are subject to trademark protection, copyright protection, intellectual property rights or other rights of their respective owners. The user shall observe these rights. 
			</li> 
			<li class="list-style-bullet px-6 p-3">
				<h4 style="color: #7a0d7d;font-weight: bold;">Right of Use : </h4>
				
				<ul> 
					<li class="list-style-circle px-6 p-1">
						The Contents of the Website may not be changed, reproduced, edited, supplemented or otherwise exploited or used without the prior written consent of the respective owner.  
					</li>
					<li class="list-style-circle px-6 p-1">

						To the extent that we expressly make the Content on the Website available for retrieval or download, no written consent shall be required for its use and we hereby grant the user a revocable, non-exclusive, non-transferable, non-assignable and non-sublicensable license to retrieve and download such Content from the Website in accordance with the following terms and conditions: Use shall only be permitted if the copyright notice '© YYYY', or any other copyright notice or appropriate notices referring to intellectual property, remains unchanged on the Content used; and the use of the Contents exclusively serves the informative purpose of the user and / or the use of the Contents corresponds to the purpose intended by us in making the Content available; and no Contents are changed.  
					</li>
					<li class="list-style-circle px-6 p-1">
						The granting of the right of use shall not apply to the use of the design and/or layout of the Website.  
					</li>
					<li class="list-style-circle px-6 p-1">

						We reserve the right to revoke the granting of the right of use at any time. Any use shall be discontinued immediately upon our written request. 
					</li> 
					<li class="list-style-circle px-6 p-1">
						When using the Website, the user shall not cause any damage to or any third parties and shall not violate any applicable law. In particular, the user shall be obliged to comply with the recognised principles of data security 
						<br>
						(e.g. to keep passwords secret) and to prevent the misuse of its own computer systems by third parties. 
					</li>

					<li class="list-style-circle px-6 p-1">

						The granting of the right of use or the use of the Website does not constitute any rights of ownership, license, reproduction, use, protection or other rights by the user, except for the rights expressly granted to the user within the scope of the Terms of Use, nor can any obligation be derived therefrom to grant such rights, regardless of the existence of any intellectual property rights. 
					</li> 
				</ul>
			</li>
			<li class="list-style-bullet px-6 p-3">
				<h4 style="color: #7a0d7d;font-weight: bold;">Password and Registration :</h4>
				Some pages of the Website may be password protected. There is no entitlement to registration. We are entitled to refuse the use our password-protected services for objective reasons or to delete the registration definitively. Objective reasons include in particular the entry or use of false or misleading data or infringements of applicable law.  
			</li>
			<li class="list-style-bullet px-6 p-3">
				<h4 style="color: #7a0d7d;font-weight: bold;">Modifications and Amendments :</h4>
				We reserve the right to amend the Website in whole or in part at any time and without prior notice or to modify or delete the Content of the Website and to discontinue the provision and availability in whole or in part at any time.  
			</li>

			<li class="list-style-bullet px-6 p-3">
				<h4 style="color: #7a0d7d;font-weight: bold;">Miscellaneous:</h4>
				In these Terms of Use and on the Website, the use of other gender variants is generally waived in order to improve readability. Unless the context otherwise requires, all genders are generally meant and implied. In the event that individual provisions of these Terms of Use are invalid, the validity of the remaining provisions shall remain unaffected. Additional agreements require the written form. If the user is a merchant, the exclusive place of jurisdiction shall be RDC. RDC law shall apply.
			</li>

			{{-- <li class="list-style-bullet px-6 p-3">
				<h4 style="color: #7a0d7d;font-weight: bold;">CANCELLATION AND REFUND POLICY:</h4>
				
				<br>
				Monotech System Ltd. has not have any cancellation or refund policy. Once the payment has been made on the platform no refunds will be processed.
			</li>

			<li class="list-style-bullet px-6 p-3">
				What if I have any concerns related content / services?
				<br>
				You can always reach out to us through chat box or through mail info@tracesci.in and our team will resolve your issues.
			</li> --}}

			
		</ul>
	</div>
</div>

</div>{{-- /.pl --}}
@endsection