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
  body:not(#_) .pl .wrapper > .container > div:first-child,
  body:not(#_) .pl .wrapper > .container > div:first-child > p { margin-top: 0 !important; padding-top: 0 !important; }
  body:not(#_) .pl .wrapper > .container > div:last-child,
  body:not(#_) .pl .wrapper > .container > div:last-child > div:last-child,
  body:not(#_) .pl .wrapper > .container > div:last-child > div:last-child > p { margin-bottom: 0 !important; padding-bottom: 0 !important; }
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

  @media (max-width: 767px) {
    .pl { --h3: 18px; }
    .pl { --side-space: 24px; } /* SIDE SPACE ON PHONES: left and right, for the banner card and the policy text */

    /* headings, text and lists all start and end at the same place */
    body:not(#_):not(#__) .pl .wrapper > .container {
      padding-left: var(--side-space) !important;
      padding-right: var(--side-space) !important;
    }
    body:not(#_):not(#__) .pl .wrapper > .container :is(div, h4, p, li) {
      margin-left: 0 !important;
      margin-right: 0 !important;
      padding-left: 0 !important;
      padding-right: 0 !important;
    }
    body:not(#_):not(#__) .pl .wrapper > .container ul {
      margin-left: 0 !important;
      margin-right: 0 !important;
      padding-left: 18px !important; /* bullets start level with the text above them */
      padding-right: 0 !important;
    }
  }
</style>

<div class="pl">

{{-- BANNER (same design as the other pages) --}}
<section id="ind26-hero">
  <div class="ind26-bg page-title-area shop-area3"></div>
  <div class="ind26-veil"></div>

  <div class="ind26-inner">
    <div class="ind26-card">
      <div class="ind26-textbox ind26-in" style="animation-delay:.2s">
        <h1 class="ind26-title ind26-in" style="animation-delay:.4s">Privacy <span>Policy</span></h1>
        <p class="ind26-text ind26-in" style="animation-delay:.6s">Your privacy matters to us — we are committed to keeping your personal information secure and protected.</p>
      </div>
    </div>
  </div>
</section>

<div id="main" class="wrapper"> 
	<div class="container" style="text-align: justify;">
		<div class="mb-2 mt-4">
			<p class="text-gray-600">We respects any concerns regarding the protection of the security and privacy of personal data.
				<br>
				Therefore, we processes your personal data in compliance with applicable laws on data protection and data security and in accordance with this Privacy Policy.
				<br>
			</p>
		</div>
		<div class="mt-2 mb-4">
			<h4 class="mb-2" style="color: #7a0d7d;font-weight: bold;">Scope of personal data processing</h4>
			<p class="text-gray-600 p-2">As a general rule we do not process our users' personal data unless it is necessary to enable us to present a functioning website and our content and services. As a matter of course, our users' personal data is not processed without the user's consent. One exception would be cases in which it is not possible to obtain the consent beforehand for practical reasons, and/or if processing of the data is permitted by legal provisions.
				<br>
				In particular, your data is processed for the following purposes:
				<br>
				The online services offered on our Websites (e.g., newsletter, contact form, etc.) are specifically designed to help us reach our business objectives. To this end, we need to continuously optimise the services we provide online (customer satisfaction, security, user friendliness, etc.).
				<br>
				The main reason we process data is if it is needed to substantiate the legal relationship, or to design or amend the content thereof.
				<br>
				To send you information, including advertising materials (e.g., the newsletter).
				<br>
				To lend our Websites still greater appeal; to identify points of particular interest and also publicise usage-based online advertising.
				<br>
				To analyse and evaluate visitor access events and also to detect any technical problems and respond to them in good time.
				<br>
			</p>
		</div>
		<div class="mt-2 mb-4">
			<h4 class="mb-2" style="color: #7a0d7d;font-weight: bold;">
				Legal basis for processing personal data
			</h4>
			<p class="text-gray-600 p-2">
				If we obtain consent from the data subject to carry out processing operations on personal data, our activities are governed by GDPR as the legal basis therefor.
				<br>
				If it is necessary to process personal data in order to fulfil a contract to which the data subject is a contracting party, our activities are governed by GDPR as the legal basis. This also applies for processing activities essential for pre-contractual arrangements, in response to enquiries about our products or services, for example.
				<br>
				If we need to process personal data to comply with a legal obligation to which our company is subject, (e.g., tax obligations), the legal basis for this is GDPR.
				<br>
				If it is essential to process personal data to protect the vital interests of the data subject or another natural person, the legal basis therefor is GDPR.
				<br>
				If such processing is essential in order to safeguard the legitimate interests of our company or of a third party and these interests are not outweighed by the interests, basic rights and basic freedoms of the data subject, GDPR serves as the legal basis therefor. This applies e.g. to collections and analyses for statistical purposes, which we carry out to optimise our web offerings.
			</p>
		&emsp;</div>
		<div class="mt-2 mb-4">
			<h4 class="mb-2" style="color: #7a0d7d;font-weight: bold;">
				Retention period and erasure of personal data
			</h4>
			<p class="text-gray-600 p-2">
				We only process and store your personal data for the period necessary to fulfil the purpose for which it is stored. When its purpose has been fulfilled or ceases to exist, your personal data is erased or blocked. It can be stored for longer than this if such provisions appear in the European or national legislatures in legally binding ordinances, laws or other regulations of the European Union to which the controller is subject. The data is also blocked or erased when a retention period stipulated in the aforementioned norms expires, unless there is a pressing need for continued retention of the data to enable the conclusion or fulfilment of a contract.
			</p>
			<div class="mt-2 mb-4">
				<h4 class="mb-2" style="color: #7a0d7d;font-weight: bold;">
					Providing Websites and compiling log files
				</h4>
				<p class="text-gray-600 p-2">
					Every time they are accessed, our Websites automatically capture a range of general data and information, which is stored temporarily in a server's logfiles.
					In this context, the following data may be captured:
				</p>
				<div class="px-6 pb-6 mx-3"> 

					<ul class="text-gray-600">
						<li class="list-style-bullet px-6 p-3">
							Access to the Website (date and time)
						</li>
						<li class="list-style-bullet px-6 p-3">
						How you came to the Website (previous page, hyperlink etc.)</li>
						<li class="list-style-bullet px-6 p-3">
						Quel navigateur (et version) vous utilisez</li>
						<li class="list-style-bullet px-6 p-3">
						The operating system you use</li>
						<li class="list-style-bullet px-6 p-3">
						Which Internet service provider you use</li>
						<li class="list-style-bullet px-6 p-3">
						Your IP address, which is assigned to your computer by your Internet service provider for when you connect to the Internet</li>
					</ul>
				</div>
				<p class="text-gray-600 p-2">
					In rare cases, this (technical) data in the logfiles may be personal data. The temporary storage of the IP address by the system is necessary to enable the Website to be delivered to the user's computer. To allow this, the user's IP address has to remain stored for the duration of the session. As a rule, however, we only use this data if it is absolutely necessary for technical reasons to ensure operation and protect our Websites from attacks and misuse; in pseudonymised or anonymised form it is also used for purposes of advertising, market research and to help us design our services to meet current needs. This is why users' IP addresses are stored as a technical precaution for a period not exceeding 7 days. They may be stored for longer. In this case, the users' IP addresses are erased or masked so that it is no longer possible to make a connection to the accessing client. This data is not stored together with any of the user's personal data.
					The legalbasis for temporary storage of the data and logfiles is GDPR.
					The capture of the data in order to deliver the Website and storage of the data in logfiles are both essential for enabling operation of the Website. Consequently, the user has no right of objection in this case.

				</p>
			</div>
			<div class="mt-2 mb-4">
				<h4 class="mb-2" style="color: #7a0d7d;font-weight: bold;">
					Data security on the Internet
				</h4>
				<p class="text-gray-600 p-2">
					The Worldwide Web is a publicly accessible system. If personal data is divulged online, this data is transmitted at the user's risk. The data can be lost in transit or may fall into the hands of unauthorised third parties. KURZ has adopted measures to guarantee the confidentiality and security of your personal data.
					Your data is protected conscientiously from being lost, destroyed, falsified, manipulated or exposed to unauthorised access or unauthorised disclosure e.g., by the following methods:
				</p>
				<div class="px-6 pb-6 mx-3"> 

					<ul class="text-gray-600">
						<li class="list-style-bullet px-6 p-3">
						If you transmit your personal data to us via our Website or in an email, it will only be used for the purpose stated before.</li>
						<li class="list-style-bullet px-6 p-3">
						Our employees are bound individually to observe a duty to confidentiality and are obliged to observe the principles of data secrecy.</li>
						<li class="list-style-bullet px-6 p-3">
						Our security measures reflect the current state-of-the-art as far as reasonably possible.</li>
						<li class="list-style-bullet px-6 p-3">
						The security of our systems is checked regularly, so that we can permanently protect the data entrusted to us from any damage, loss or access.</li>
						<li class="list-style-bullet px-6 p-3">
						The data protection officer works continuously to ensure that the provisions of the law are maintained.</li>
					</ul>
				</div>
			</div>
			<div class="mt-2 mb-4">
				<h4 class="mb-2" style="color: #7a0d7d;font-weight: bold;">

					Recommendations for improving your personal data security
				</h4>
				<p class="text-gray-600 p-2">
					You can configure your browser so that you are informed as soon as cookies are to be set, so that you can accept them globally or on a case by case basis, or reject them globally 
					You can see whether an Internet connection is secure, among other things, from the address. If the address begins with https, this indicates that the connection is secure (e.g. https://....de). We are making every effort to convert all of our Websites to https where this has not yet been done. Another indicator is the symbol of a locked padlock in the bottom icon tray of your browser.
					We will never ask you to communicate confidential data such as a PIN number or your password by email, over the phone or by SMS, nor will we ask you to return or specify this data or enter access data directly.
				</p>
			</div>
			<div class="mt-2 mb-4">
				<h4 class="mb-2" style="color: #7a0d7d;font-weight: bold;">
					Updating of this Data Protection Statement

				</h4>
				<p class="text-gray-600 p-2">

					It may be necessary (e.g., in the light of changes to the law) to update our Data Protection Statement. We therefore reserve the right to amend or supplement this Data Protection Statement whenever necessary. We will publish the change here. We therefore recommend that you review this Data Protection Statement regularly to ensure that your knowledge is up to date.
				</p>
			</div>
		</div>
	</div>
</div>

</div>{{-- /.pl --}}
@endsection