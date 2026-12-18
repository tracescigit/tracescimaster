@extends('web.layouts.app')
@section('content')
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
</style>
<section class="page-title-area aboout-5-head-area">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="about-head-content">
                    <h2>Who We Are</h2>
                    <p>From the production line to the consumer, we connect printing, serialization and traceability into one complete solution.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========================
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
                    <div class="main-shadow-heading">
                        <h2>Welcome To TRACESCI</h2>
                    </div>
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
                    <div class="main-shadow-heading">
                        <h2>Our Solutions</h2>
                    </div>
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
                <span class="abt26-tag">Printer</span>
                <h3>Hyperloop</h3>
                <h5>Slit. Inspect. Print. All in one loop.</h5>
                <p>Automated digital slitting, 100% online inspection and variable data printing in a single pass. It reads 1D, 2D, QR and security codes and generates inspection reports automatically.</p>
                <a href="{{ route('product-hyperloop') }}">Explore Hyperloop <span>&rarr;</span></a>
            </div>
            <div class="abt26-card wow fadeInUp">
                <span class="abt26-tag">Printer</span>
                <h3>Elite 4</h3>
                <h5>High-speed inkjet for 24&times;7 production.</h5>
                <p>Multicolor variable data printing built for non-stop production, running at up to 200 m/min depending on the substrate. Dependable output with easy operation and quick return on investment.</p>
                <a href="{{ route('product-elite4') }}">Explore Elite 4 <span>&rarr;</span></a>
            </div>
            <div class="abt26-card wow fadeInUp">
                <span class="abt26-tag">Printer</span>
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
                <span class="abt26-tag">Software</span>
                <h3>Cloud</h3>
                <h5>One platform. Every stakeholder. Zero counterfeits.</h5>
                <p>A ready-to-use cloud platform for serialization, authentication and supply chain traceability. Brands, inspectors and authorities share one view of every product, with real-time fraud alerts and GS1-compliant codes.</p>
                <a href="{{ route('cloud-solution') }}">Explore Cloud <span>&rarr;</span></a>
            </div>
            <div class="abt26-card wow fadeInUp">
                <span class="abt26-tag">Software</span>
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
                <h3>Our Story</h3>
                <h2>How It All <span style="color: #7a0d7d;">Began!</span></h2>
            </div>
            <div class="contact-photo reveal">
                <img src="{{asset('web/images/how_started.jpg')}}"
                    alt="Man and woman working together"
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
<section class="client-2-area">
    <!-- MAIN TITLE AREA -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="main-title wow zoomIn">
                    <div class="main-shadow-heading">
                        <h2>Don't Just Take Our Word For It</h2>
                    </div>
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
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>TRACESCI helped us eliminate blind spots in our distribution network. With end-to-end traceability, we can now verify every product movement and quickly identify supply chain issues.</h3>
                            <img src="images/client/client-user-1.png" alt="">
                        </div>
                        <h2>Rajesh Sharma</h2>
                        <h3>Supply Chain Director, FMCG Company</h3>
                    </div>
                    <div class="client-2-slider">
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>The serialization and authentication platform has significantly strengthened our anti-counterfeiting efforts. Our customers can now verify products instantly using a simple scan.</h3>
                            <img src="images/client/client-user-2.png" alt="">
                        </div>
                        <h2>Priya Nair</h2>
                        <h3>Brand Protection Manager, Pharmaceutical Company</h3>
                    </div>
                    <div class="client-2-slider">
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>TRACESCI's tax stamp and track-and-trace solution has improved compliance monitoring and provided greater visibility into product movement across multiple regions and supply chains.</h3>
                            <img src="images/client/client-user-3.png" alt="">
                        </div>
                        <h2>Michael Anderson</h2>
                        <h3>Compliance Officer, Government Revenue Authority</h3>
                    </div>
                    <div class="client-2-slider">
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>The platform enabled us to monitor our agricultural products from production to retail shelves. This transparency has significantly strengthened customer confidence in our brand.</h3>
                            <img src="images/client/client-user-1.png" alt="">
                        </div>
                        <h2>Sophia Williams</h2>
                        <h3>Operations Head, Agro Company</h3>
                    </div>
                    <div class="client-2-slider">
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>Implementing TRACESCI's blockchain-powered traceability system has improved product authentication and helped us build stronger trust with distributors and retailers.</h3>
                            <img src="images/client/client-user-2.png" alt="">
                        </div>
                        <h2>Neha Agarwal</h2>
                        <h3>Quality Assurance Director, Cosmetics Company</h3>
                    </div>
                    <div class="client-2-slider">
                        <div class="client-2-slider-content">
                            <span><i class="fa fa-quote-left"></i></span>
                            <h3>Our manufacturing and logistics teams now have access to real-time product tracking. The insights generated by TRACESCI have improved efficiency and reduced operational risks.</h3>
                            <img src="images/client/client-user-3.png" alt="">
                        </div>
                        <h2>Vikram Reddy</h2>
                        <h3>Logistics Manager, Consumer Electronics Company</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========================
END CLIENT 2 SECTION
============================== -->

@endsection