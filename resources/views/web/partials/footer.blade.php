@if (request()->route()->uri!='p/{code}')
<a target="_blank" href="https://wa.me/+919999585324" class="whatsapp-button" title="Connect on whatsapp">
  <img src="{{asset('web/images/wa.png')}}" alt="">
</a>
@endif
<!--Footer-->
<style>
  /* ===== FOOTER (all classes start with ft26-) ===== */
  body:not(#_) .footer-area.ft26 {
    margin: 0;
    padding: 56px 0 0;
    background: #e9e9e9; /* FOOTER BACKGROUND */
    border: 0;
  }

  body:not(#_) .ft26 *:not(i) {
    font-family: 'Raleway', sans-serif;
    letter-spacing: 0;
    text-transform: none;
    font-variant-numeric: lining-nums;
  }

  /* ---------- newsletter card ---------- */
  .ft26 .ft26-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px 50px;
    padding: 36px 40px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 6px 22px rgba(0, 0, 0, .12);
  }

  body:not(#_) .ft26 .ft26-card h2 {
    margin: 0 0 6px;
    padding: 0;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.25;
    color: #14130f;
  }

  body:not(#_) .ft26 .ft26-card h2 span { color: #7a0d7d; }

  body:not(#_) .ft26 .ft26-card p {
    margin: 0;
    font-size: 15px;
    font-weight: 500;
    line-height: 1.8;
    color: #616161;
  }

  .ft26 .ft26-formwrap { flex: 0 1 540px; min-width: 0; }

  .ft26 .newsletter-form {
    display: flex;
    gap: 12px;
    margin: 0;
  }

  body:not(#_) .ft26 .newsletter-input {
    flex: 1;
    min-width: 0;
    width: 100%;
    height: 52px;
    margin: 0;
    padding: 0 20px;
    border: 0;
    border-radius: 8px;
    background: #f0f0f0;
    box-shadow: none;
    font-size: 15px;
    font-weight: 500;
    color: #14130f;
    outline: 2px solid transparent;
    transition: outline-color .2s ease;
  }

  body:not(#_) .ft26 .newsletter-input:focus { outline-color: #7a0d7d; }
  .ft26 .newsletter-input::placeholder { color: #6b6b6b; opacity: 1; }

  body:not(#_) .ft26 .newsletter-btn {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 52px;
    margin: 0;
    padding: 0 30px;
    border: 0;
    border-radius: 8px;
    background: #7a0d7d;
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: .06em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background .2s ease;
  }

  body:not(#_) .ft26 .newsletter-btn:hover,
  body:not(#_) .ft26 .newsletter-btn:focus { background: #14130f; color: #fff; }
  .ft26 .newsletter-btn i { font-size: 16px; }

  /* message shown after subscribing */
  body:not(#_) .ft26 #subsmessage {
    margin: 8px 0 0 !important;
    background: transparent !important;
    font-size: 14px;
    font-weight: 600;
    color: #14130f !important;
    text-align: left;
  }

  /* ---------- links row ---------- */
  .ft26 .ft26-links {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px 40px;
    padding: 34px 0 28px;
  }

  body:not(#_) .ft26 .ft26-links ul {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 32px;
    margin: 0;
    padding: 0;
    list-style: none;
  }

  body:not(#_) .ft26 .ft26-links li { margin: 0; padding: 0; border: 0; list-style: none; }

  body:not(#_) .ft26 .ft26-links a {
    border: 0;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.8;
    color: #4a4a4a;
    text-decoration: none;
    transition: color .2s ease;
  }

  body:not(#_) .ft26 .ft26-links .ft26-main a { font-size: 15px; font-weight: 700; color: #14130f; }

  body:not(#_) .ft26 .ft26-links a:hover,
  body:not(#_) .ft26 .ft26-copy a:hover { color: #7a0d7d; }

  /* ---------- copyright ---------- */
  body:not(#_) .ft26 .ft26-copy {
    margin: 0;
    padding: 18px 0 20px;
    border-top: 1px solid rgba(0, 0, 0, .12);
    font-size: 13px;
    font-weight: 500;
    line-height: 1.8;
    color: #4a4a4a;
    text-align: center;
  }

  body:not(#_) .ft26 .ft26-copy a { font-weight: 700; color: #7a0d7d; text-decoration: none; }

  /* tablets */
  @media (max-width: 991px) {
    .ft26 .ft26-card { flex-direction: column; align-items: stretch; padding: 32px 30px; text-align: center; }
    .ft26 .ft26-formwrap { flex: none; width: 100%; max-width: 560px; margin: 0 auto; }
    body:not(#_) .ft26 #subsmessage { text-align: center; }
    .ft26 .ft26-links { flex-direction: column; justify-content: center; }
    body:not(#_) .ft26 .ft26-links ul { justify-content: center; }
  }

  /* phones */
  @media (max-width: 575px) {
    body:not(#_) .footer-area.ft26 { padding-top: 40px; }
    .ft26 .ft26-card { padding: 28px 20px; }
    .ft26 .newsletter-form { flex-direction: column; }
    body:not(#_) .ft26 .newsletter-input { flex: none; font-size: 16px; }
    body:not(#_) .ft26 .newsletter-btn { width: 100%; }
    body:not(#_) .ft26 .ft26-links ul { gap: 6px 22px; }
  }
</style>

<div class="footer-area ft26">
  <div class="container">

    {{-- Newsletter (hidden on the public product page) --}}
    @if (request()->route()->uri!='p/{code}')
    <div class="ft26-card">
      <div class="ft26-text">
        <h2>Join Our <span>Newsletter</span></h2>
        <p>Get latest news and updates from us</p>
      </div>

      <div class="ft26-formwrap">
        <form class="newsletter-form">
          <input type="email"
            placeholder="Enter your email"
            aria-label="Enter your email"
            name="email"
            class="newsletter-input"
            id="email">

          <button type="submit" class="newsletter-btn">
            Subscribe <i class="fa fa-angle-right"></i>
          </button>
        </form>

        <div id="subsmessage" class="text-white mt-3"></div>
      </div>
    </div>
    @endif

    {{-- Links --}}
    <div class="ft26-links">
      {{-- Quick links (hidden on the public product page, like the newsletter form) --}}
      @if (request()->route()->uri!='p/{code}')
      <ul class="ft26-main">
        <!-- <li><a href="{{ route('home') }}">Home</a></li> -->
        <li><a href="{{ url('/about') }}">About</a></li>
        <li><a href="{{ route('blog') }}">Blogs</a></li>
        <li><a href="{{ route('contact-us') }}">Get In Touch</a></li>
      </ul>
      @endif

      <ul>
        <li><a href="{{ url('/privacy-policy') }}">Privacy Policy</a></li>
        <li><a href="{{ url('/terms-of-use') }}">Terms of Use</a></li>
        <li><a href="{{ url('/cancellation-or-refund-policy') }}">Cancellation/Refund Policy</a></li>
      </ul>
    </div>

    <p class="ft26-copy">© {{$year}}. All rights reserved by <a href="{{route('home')}}">tracesci.in</a></p>

  </div>
</div>