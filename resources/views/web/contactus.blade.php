@extends('web.layouts.app')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    /* =====================================================================
       PAGE LAYOUT: same as the other pages. Change these values to restyle it.
       ===================================================================== */
    .ct {
        --section-space: 110px; /* SECTION SPACING: space above and below the contact section */
        --radius: 8px;          /* CORNERS: banner card, form boxes and button */
        --h2: 28px;             /* SECTION HEADING SIZE */
        --h3: 18px;             /* Head Office, Phone, Email... */
    }
    body:not(#_) .ct *:not(i) { font-family: 'Raleway', sans-serif !important; font-variant-numeric: lining-nums; }

    /* banner picture on phones */
    @media (max-width: 767px) {
        .aboout-1-head-area {
            background-image: url('/dist/images/contactus_mobile.webp');
        }
    }

    /* =====================================================================
       BANNER: same design as the other pages
       ===================================================================== */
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

    /* FIXED IMAGE. The picture itself comes from the class aboout-1-head-area
       (theme CSS on desktop, the mobile rule above on phones) */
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
        margin: 0 0 16px !important;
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

    /* =====================================================================
       PARTNER WITH US
       ===================================================================== */
    .ct .pw {
        padding: var(--section-space) 0;
        background: #e6e6e6; /* SECTION BACKGROUND: a little darker than Get In Touch */
    }
    body:not(#_):not(#__) .ct .pw .riven-heading p { color: #343434 !important; } /* darker text on the grey */
    .ct .pw-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }
    .ct .pw-card {
        padding: 32px 24px;
        text-align: center;
        background: #fff; /* CARD BACKGROUND */
        border-radius: var(--radius);
        box-shadow: 0 10px 28px rgba(122, 13, 125, .20); /* CARD SHADOW: brand purple; raise .20 for a stronger shadow */
        transition: transform .3s ease;
    }
    .ct .pw-card i {
        display: block;
        margin-bottom: 18px;
        font-size: 34px;
        line-height: 1;
        color: #7a0d7d;
    }
    body:not(#_):not(#__) .ct .pw-card h3 {
        font-size: 20px !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: #343434 !important;
        margin: 0 0 12px !important;
        padding: 0 !important;
    }
    body:not(#_):not(#__) .ct .pw :is(.pw-card p, .pw-end p) {
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: #5c5a52 !important;
        margin: 0 !important;
    }
    .ct .pw-card:hover { transform: translateY(-6px); } /* HOVER: the card moves up a little */
    .ct .pw-end { margin-top: 36px; text-align: center; }
    body:not(#_):not(#__) .ct .pw .pw-end p { color: #343434 !important; margin: 0 0 22px !important; }
    body:not(#_):not(#__) .ct .pw-btn {
        display: inline-block;
        height: 52px;
        padding: 0 40px;
        line-height: 48px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        letter-spacing: .06em !important;
        text-transform: uppercase !important;
        text-decoration: none !important;
        color: #fff !important;
        background: #7a0d7d;
        border: 2px solid #7a0d7d;
        border-radius: var(--radius);
        transition: all .2s ease;
    }
    body:not(#_):not(#__) .ct .pw-btn:hover { background: #14130f; border-color: #14130f; }
    @media (max-width: 1199px) {
        .ct .pw-cards { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 767px) {
        .ct .pw-cards { grid-template-columns: 1fr; gap: 16px; }
        body:not(#_):not(#__) .ct .pw-card h3 { font-size: 18px !important; }
    }

    /* =====================================================================
       GET IN TOUCH
       ===================================================================== */
    body:not(#_) .ct .contact-box {
        margin: 0 !important;
        padding-top: var(--section-space) !important;
        padding-bottom: var(--section-space) !important;
    }
    .ct .contact-box > .spacer-90 { display: none; }

    /* heading and subheading */
    body:not(#_) .ct .riven-heading { margin: 0 0 30px !important; padding: 0 !important; }
    body:not(#_):not(#__) .ct .riven-heading h2 {
        font-size: var(--h2) !important;
        font-weight: 700 !important;
        line-height: 1.25 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: var(--ts-heading, #14130f) !important;
        margin: 0 0 14px !important;
        padding: 0 !important;
    }
    body:not(#_):not(#__) .ct .riven-heading h2 span { font: inherit !important; color: #7a0d7d !important; }
    body:not(#_):not(#__) .ct .riven-heading p {
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: #616161 !important;
        margin: 0 !important;
    }

    /* address list */
    body:not(#_) .ct .contact-info h5 {
        font-size: var(--h3) !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: #14130f !important;
    }
    body:not(#_) .ct .contact-info h5 i { color: #7a0d7d !important; }
    body:not(#_) .ct .contact-info :is(b, .icon_list_item > a) {
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        color: #616161 !important;
    }
    body:not(#_) .ct .contact-info .icon_list_item > a:hover { color: #7a0d7d !important; }

    /* form */
    body:not(#_) .ct .contact-form label {
        font-size: 13px !important;
        font-weight: 700 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: #343434 !important;
    }
    body:not(#_) .ct .contact__input {
        border-radius: var(--radius) !important;
        font-size: 15px !important;
        font-weight: 500 !important;
    }
    body:not(#_) .ct .contact-submit { margin-top: 24px !important; margin-bottom: 0 !important; } /* GAP between the captcha and the Submit button */
    body:not(#_) .ct #btn-contact {
        height: 52px;
        padding: 0 40px;
        line-height: 48px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        letter-spacing: .06em !important;
        text-transform: uppercase !important;
        color: #fff !important;
        background: #7a0d7d !important;
        border: 2px solid #7a0d7d !important;
        border-radius: var(--radius) !important;
        transition: all .2s ease;
    }
    body:not(#_) .ct #btn-contact:hover { background: #14130f !important; border-color: #14130f !important; }
</style>

<div class="ct">

{{-- BANNER (same design as the other pages) --}}
<section id="ind26-hero">
    <div class="ind26-bg page-title-area aboout-1-head-area"></div>
    <div class="ind26-veil"></div>

    <div class="ind26-inner">
        <div class="ind26-card">
            <div class="ind26-textbox ind26-in" style="animation-delay:.2s">
                <h1 class="ind26-title ind26-in" style="animation-delay:.4s">Contact <span>Us</span></h1>
                <p class="ind26-text ind26-in" style="animation-delay:.6s">Feel free to contact us any time, we wanna hear from you!</p>
            </div>
        </div>
    </div>
</section>

{{-- PARTNER WITH US --}}
<section id="partner_with_us" class="pw">
    <div class="container">
        <div class="riven-heading text-center">
            <h2><span>Partner</span> With Us</h2>
            <p class="text">Join Tracesci to bring secure printing, product authentication and traceability to more businesses.</p>
        </div>
        <div class="pw-cards">
            <div class="pw-card">
                <i class="fa fa-users" aria-hidden="true"></i>
                <h3>Resellers and Distributors</h3>
                <p>Offer our printing systems and traceability software to customers in your region.</p>
            </div>
            <div class="pw-card">
                <i class="fa fa-cogs" aria-hidden="true"></i>
                <h3>System Integrators</h3>
                <p>Connect our platform with ERP, warehouse and production systems for your clients.</p>
            </div>
            <div class="pw-card">
                <i class="fa fa-print" aria-hidden="true"></i>
                <h3>Printers and Converters</h3>
                <p>Add serialized QR codes, barcodes and security printing to the labels and packaging you already produce.</p>
            </div>
            <div class="pw-card">
                <i class="fa fa-plug" aria-hidden="true"></i>
                <h3>Technology Partners</h3>
                <p>Combine your hardware or software with our authentication and traceability platform.</p>
            </div>
        </div>
        <div class="pw-end">
            <p>Have a market, a customer or an idea in mind? Tell us about your business, and our team will contact you.</p>
            <a class="pw-btn" href="#get_in_touch">Become a Partner</a>
        </div>
    </div>
</section>

<div id="get_in_touch" class="contact-box padding-content content-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="riven-heading text-center" data-sr="enter bottom wait 0.3s">
                    <h2><span>Get In</span> Touch</h2>
                    <p class="text">Feel free to discuss your project with us, we assure you best of support...</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="contact-info">
                    <ul>

                        <li class="icon_list_item">
                            <div class="icon_list_icon">
                                <h5><i class="fa fa-map-marker" aria-hidden="true"></i> Head Office </h5>
                            </div>
                            <b>Tracesci Global Pvt Ltd.,<br>
                                8B, "Chaitanya Exotica", 24 Venkatnarayana Road,<br>
                                T. Nagar, Chennai, Tamil Nadu, India</b>
                        </li>
                        <li class="icon_list_item">
                            <div class="icon_list_icon">
                                <h5><i class="fa fa-building" aria-hidden="true"></i> Branch Offices</h5>
                            </div>
                            <ul style="margin:0; padding-left:20px;">
                                <li><b>Gurugram</b></li>
                                <li><b>Mumbai</b></li>
                            </ul>
                        </li>
                        <li class="icon_list_item">
                            <div class="icon_list_icon">
                                <h5><i class="fa fa-phone" aria-hidden="true"></i> Phone</h5>
                            </div>
                            <a href="callto:+911244226771">+91-44-28115-7928</a>
                        </li>
                        <li class="icon_list_item">
                            <div class="icon_list_icon">
                                <h5><i class="fa fa-envelope" aria-hidden="true"> </i> Email</h5>
                            </div>

                            <a href="mailto:wecare@tracesci.in">wecare@tracesci.in</a>

                        </li>
                        <li>
                            <h5>Find us elsewhere</h5>
                            <ul class="social-networks">
                                <li class="social-fb first"><a href="https://www.facebook.com/tracesciSolutions/"><i class="fa fa-facebook"></i></a></li>
                                <li class="social-linkedin"><a href="https://in.linkedin.com/company/tracesci-solutions-pvt-ltd"><i class="fa fa-linkedin"></i></a></li>
                                <li class="social-youtube"><a href="https://www.youtube.com/@TracesciGlobal"><i class="fa fa-youtube-play"></i></a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-8 col-sm-8 col-xs-12">
                <div class="wpcf7">
                    <form id="contact_form" class="wpcf7-form">
                        @csrf
                        <div class="contact-form">
                            <p class="inner-input mb-0">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-first-name">
                                    Name
                                </label>
                                <span class="your-name">
                                    <input
                                        type="text"
                                        id="name"
                                        class="contact__input"
                                        name="name"
                                        required
                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s.']/g, '')">
                                </span>
                            <div id="error-name" class="text-danger contact__input-error mb-3"></div>

                            </p>

                            <p class="inner-input mb-0">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-email">
                                    Email
                                </label>
                                <span class="your-email"><input type="email" id="email" class="contact__input" name="email" required></span>
                            <div id="error-email" class="text-danger contact__input-error mb-3"></div>
                            </p>


                            <p class="inner-input mb-0">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-mobile">
                                    Mobile
                                </label>
                                <span class="your-mobile">
                                    <input
                                        type="number"
                                        id="mobile"
                                        name="mobile"
                                        class="contact__input"
                                        required
                                        oninput="if(this.value.length > 10) this.value = this.value.slice(0,10)">
                                </span>
                            <div id="error-mobile" class="text-danger contact__input-error mb-3"></div>
                            </p>

                            <p class="inner-input mb-0">
                                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-message">
                                    Message
                                </label>
                                <span class="textarea"><textarea id="message" class="area contact__input" name="message" required></textarea></span>
                            <div id="error-message" class="text-danger contact__input-error mb-3"></div>

                            </p>
                            <div class="mb-3">
                                <div class="g-recaptcha"
                                    data-sitekey="{{ config('services.recaptcha.site_key') }}">
                                </div>

                                <div id="error-captcha" class="text-danger"></div>
                            </div>
                            <p class="contact-submit"><button id="btn-contact" type="button" class="btn btn-default button" data-loading-text="Loading...">Submit</button></p>
                        </div>
                    </form>
                    <div class="alert alert-warning hidden" id="contactwait">
                        <strong>Please Wait!</strong>
                    </div>
                    <div class="alert alert-success hidden" id="contactSuccess">
                        <strong>Success!</strong> Your message has been sent to us.
                    </div>

                    <div class="alert alert-error p-0 hidden" id="contactError">
                        <strong>Error!</strong> There was an error sending your message.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="spacer-90"></div>
</div>



<!-- Map -->
<div class="map-info map-contact">
    <div class="container-fluid no-padding">
        <div class="row">
            <div class="col-md-12 col-xs-12 col-sm-12">

                <div id="tracesci-map"
                    style="width:100%; height:450px; border:0;">
                </div>

            </div>
        </div>
    </div>
</div>
</div>{{-- /.ct --}}
@endsection
@section('script')

<!-- Leaflet CSS -->
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- MapLibre CSS -->
<link
    rel="stylesheet"
    href="https://unpkg.com/maplibre-gl@5.6.2/dist/maplibre-gl.css" />

<!-- Leaflet JS -->
<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
</script>

<!-- MapLibre JS -->
<script
    src="https://unpkg.com/maplibre-gl@5.6.2/dist/maplibre-gl.js">
</script>

<!-- Leaflet ↔ MapLibre bridge -->
<script
    src="https://unpkg.com/@maplibre/maplibre-gl-leaflet@0.0.22/leaflet-maplibre-gl.js">
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        /*
         * Create Leaflet map
         */
        const map = L.map('tracesci-map', {
            scrollWheelZoom: false
        });


        /*
         * OpenFreeMap
         *
         * No API key required.
         * No registration required.
         *
         * Liberty style
         */
        L.maplibreGL({
            style: 'https://tiles.openfreemap.org/styles/liberty'
        }).addTo(map);


        /*
         * Company locations
         */
        const locations = [{
                name: 'Tracesci Global Pvt Ltd - Gurugram',
                lat: 28.430362,
                lng: 77.010435,
                address: 'B-15, Infocity 1, Sector 34, Gurugram, Haryana, India'
            },
            {
                name: 'Tracesci Global Pvt Ltd - Chennai',
                lat: 13.0827,
                lng: 80.2707,
                address: '8B, Chaitanya Exotica, 24 Venkatnarayana Road, T. Nagar, Chennai, Tamil Nadu, India'
            },
            {
                name: 'Tracesci Global Pvt Ltd - Mumbai',
                lat: 19.0760,
                lng: 72.8777,
                address: 'Mumbai, Maharashtra, India'
            }
        ];


        /*
         * Add markers
         */
        const markers = [];

        locations.forEach(function(location) {

            const marker = L.marker([
                location.lat,
                location.lng
            ]).addTo(map);


            /*
             * Popup
             */
            marker.bindPopup(`
            <div style="
                min-width: 240px;
                font-family: Arial, sans-serif;
                line-height: 1.5;
            ">
                <strong style="font-size: 15px;">
                    ${location.name}
                </strong>

                <br>

                <span style="font-size: 13px;">
                    ${location.address}
                </span>
            </div>
        `);


            markers.push(marker);
        });


        /*
         * Automatically fit map around all locations
         */
        const group = L.featureGroup(markers);

        map.fitBounds(group.getBounds(), {
            padding: [50, 50]
        });

    });
</script>



<!-- Your existing contact form JavaScript -->
<script type="text/javascript">
    cash(function() {

        async function contact() {

            cash('.contact__input').removeClass('border-theme-6');
            cash('.contact__input-error').html('');
            cash('#contactError').addClass('hidden');
            cash('#error-captcha').html('');

            let name = cash('#name').val();
            let email = cash('#email').val();
            let mobile = cash('#mobile').val();
            let message = cash('#message').val();

            // Get a fresh CAPTCHA response
            let captcha = grecaptcha.getResponse();

            if (!captcha) {
                cash('#error-captcha').html(
                    'Please verify that you are not a robot.'
                );
                return;
            }

            cash('#contactwait').removeClass('hidden');
            cash('#btn-contact').prop('disabled', true);

            try {

                const res = await axios.post("{{ url('send_inquiry') }}", {
                    name,
                    email,
                    mobile,
                    message,
                    'g-recaptcha-response': captcha
                });

                cash('#contactSuccess').removeClass('hidden');
                cash('#contactError').addClass('hidden');

                setTimeout(() => {
                    window.location.reload();
                }, 3000);

            } catch (err) {

                grecaptcha.reset();

                cash('#contactError').removeClass('hidden');
                cash('#contactSuccess').addClass('hidden');

                if (err.response?.data?.errors) {

                    for (const [key, val] of Object.entries(
                            err.response.data.errors
                        )) {

                        if (key === 'g-recaptcha-response') {
                            cash('#error-captcha').html(val.join('<br>'));
                        } else {
                            cash(`#${key}`).addClass('border-theme-6');
                            cash(`#error-${key}`).html(val.join('<br>'));
                        }
                    }
                }

            } finally {

                cash('#contactwait').addClass('hidden');
                cash('#btn-contact').prop('disabled', false);

            }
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

    $('#mobile').on('input', function() {

        this.value = this.value
            .replace(/\D/g, '')
            .slice(0, 10);

    });
</script>

<script
    src="https://www.google.com/recaptcha/api.js"
    async
    defer>
</script>

@endsection