<div class="right-full-menu">
  <div class="right_menu_item">
    <div class="right_menu_item-content">
      <div class="right-menu-icon">
        <a href="{{ url('/') }}"><img src="images/logo.png" alt=""></a>
      </div>
      <div class="right-menu-list">
        <ul>
          <!-- <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <a href="{{ url('/') }}">Home</a>
          </li>

          <li class="{{ request()->is('about') ? 'active' : '' }}">
            <a href="{{ url('/about') }}">About</a>
          </li> -->

          <li class="{{ request()->is('solutions/*') || request()->is('product/*') ? 'active' : '' }}">
            <a>Solutions</a>
          </li>

          <!-- <li class="{{ request()->routeIs('blog') ? 'active' : '' }}">
            <a href="{{ route('blog') }}">Blogs</a>
          </li> -->

          <li class="{{ request()->routeIs('contact-us') ? 'active' : '' }}">
            <a href="{{ route('contact-us') }}">Get In Touch</a>
          </li>

          <li class="{{ request()->is('login') ? 'active' : '' }}">
            <a href="{{ url(Auth::check() ? myDashboard() : '/login') }}">Login</a>
          </li>
        </ul>
      </div>
      <div class="right-menu-social-box">
        <ul class="cms-social">
          <li class="facebook">
            <a href="https://www.facebook.com/tracesciSolutions/"><i class="fa fa-facebook"></i></a>
          </li>
          <li class="youtube">
            <a href="https://www.youtube.com/@TracesciGlobal"><i class="fa fa-youtube"></i></a>
          </li>
          <li class="linkedin">
            <a href="https://in.linkedin.com/company/tracesci-solutions-pvt-ltd"><i class="fa fa-linkedin"></i></a>
          </li>
        </ul>
        <div class="footer-bottom-right right-menu-copyright">
          <p>© {{$year}}. All Rights Reserved by
            <br>
            <a class="text-white" href="{{route('home')}}">tracesci.</a>
        </div>
      </div>
    </div>
  </div>
  <div class="close_ic"></div>
</div>



<style>
  /* ---- top nav: white at 20% opacity ONLY while the page is at the top ---- */
  .header-area.navbar-fixed-top.at-top {
    background: rgba(255, 255, 255, 0.2) !important;
    /* 0.2 = 20% */
    transition: background 0.3s ease;
  }

  .header-area.navbar-fixed-top.at-top .menuzord,
  .header-area.navbar-fixed-top.at-top .menuzord-menu-bg {
    background: transparent !important;
  }

  /* once scrolled, .at-top is removed and the theme's own nav style applies */

  /* ---- "Schedule Demo" button: keep it visible after scrolling ----
     The theme hides/whitens it on the scrolled header; these rules keep it shown. */
  .header-area.navbar-fixed-top .header-contact,
  .header-area.navbar-fixed-top .header-contact ul,
  .header-area.navbar-fixed-top .header-contact li {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
  }

  .header-area.navbar-fixed-top .header-contact li {
    display: inline-block !important;
  }

  /* scrolled state: solid purple button with white text, so it stands out on the white header */
  .header-area.navbar-fixed-top:not(.at-top) .header-contact .consult-search a {
    display: inline-block !important;
    visibility: visible !important;
    opacity: 1 !important;
    background: #7a0d7d !important;
    border-color: #7a0d7d !important;
    color: #fff !important;
  }

  .header-area.navbar-fixed-top:not(.at-top) .header-contact .consult-search a:hover {
    background: #5a0a5c !important;
    border-color: #5a0a5c !important;
    color: #fff !important;
  }

  /* ---- PHONES: smaller logo; logo, "Schedule Demo" and menu icon on one line ---- */
  @media (max-width: 767px) {
    /* STICKY HEADER: stays at the top while the page scrolls */
    body .header-area.navbar-fixed-top {
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      right: 0 !important;
      width: 100% !important;
      margin: 0 !important;
      transform: none !important;
      z-index: 1030 !important; /* above the page, below picture pop-ups */
    }

    /* once scrolled: white background, so the logo and button stay easy to read over the page */
    body .header-area.navbar-fixed-top:not(.at-top) {
      background: #fff !important;
      box-shadow: 0 2px 10px rgba(0, 0, 0, .12);
    }

    /* long menu: scrolls inside itself, because the header no longer moves with the page */
    .header-area.navbar-fixed-top #menuzord > .menuzord-menu {
      max-height: calc(100vh - 70px);
      max-height: calc(100dvh - 70px); /* the part of the screen really visible on phones */
      overflow-y: auto;
    }

    /* OPEN MENU AND DROPDOWNS: same white as the header, on top of the page, never dark or see-through */
    body .header-area.navbar-fixed-top.menu-open {
      background: #fff !important;
      opacity: 1 !important;
      box-shadow: 0 2px 10px rgba(0, 0, 0, .12);
    }

    body .header-area.navbar-fixed-top #menuzord > .menuzord-menu,
    body .header-area.navbar-fixed-top #menuzord > .menuzord-menu .dropdown {
      background: #fff !important;
      opacity: 1 !important;
    }

    /* no dark boxes: every item keeps the white background, also when tapped, open or active */
    body .header-area.navbar-fixed-top #menuzord > .menuzord-menu li,
    body .header-area.navbar-fixed-top #menuzord > .menuzord-menu li > a,
    body .header-area.navbar-fixed-top #menuzord > .menuzord-menu .indicator {
      background: transparent !important;
      opacity: 1 !important;
      text-shadow: none !important;
    }

    body .header-area.navbar-fixed-top #menuzord > .menuzord-menu li > a,
    body .header-area.navbar-fixed-top #menuzord > .menuzord-menu li > a .indicator {
      color: #14130f !important;
    }

    body .header-area.navbar-fixed-top #menuzord > .menuzord-menu li:is(.active, :hover) > a,
    body .header-area.navbar-fixed-top #menuzord > .menuzord-menu li:is(.active, :hover) > a .indicator {
      color: #7a0d7d !important;
    }

    .header-area.navbar-fixed-top #menuzord {
      display: flex;
      flex-wrap: wrap; /* the opened menu goes on its own line below */
      align-items: center;
      padding: 10px 15px !important;
    }

    /* clear the theme's own positions, so all three line up */
    .header-area.navbar-fixed-top #menuzord > .menuzord-brand,
    .header-area.navbar-fixed-top #menuzord > .header-contact,
    .header-area.navbar-fixed-top #menuzord > .showhide {
      position: static !important;
      float: none !important;
      transform: none !important;
      width: auto !important;
      min-width: 0 !important;
      height: 36px !important;
      min-height: 0 !important;
      margin: 0 !important;
      padding: 0 !important;
      line-height: 1 !important;
    }

    /* 1. logo, on the left */
    .header-area.navbar-fixed-top #menuzord > .menuzord-brand {
      order: 1;
      margin-right: auto !important;
    }

    .header-area.navbar-fixed-top #menuzord > .menuzord-brand img {
      width: auto !important;
      height: 36px !important;
      max-width: 115px !important; /* LOGO SIZE on phones */
      margin: 0 !important;
      object-fit: contain; /* never stretched */
      object-position: left center;
    }

    /* 2. Schedule Demo button */
    .header-area.navbar-fixed-top #menuzord > .header-contact {
      order: 2;
    }

    .header-area.navbar-fixed-top #menuzord > .header-contact :is(ul, li) {
      float: none !important;
      height: 36px !important;
      margin: 0 !important;
      padding: 0 !important;
      line-height: 1 !important;
    }

    .header-area.navbar-fixed-top #menuzord > .header-contact li {
      display: block !important;
    }

    .header-area.navbar-fixed-top #menuzord > .header-contact .consult-search a {
      display: flex !important;
      align-items: center;
      justify-content: center;
      box-sizing: border-box;
      height: 36px !important;
      margin: 0 !important;
      padding: 0 12px !important;
      font-size: 12px !important;
      line-height: 1 !important;
      white-space: nowrap;
    }

    /* 3. menu icon, on the right */
    .header-area.navbar-fixed-top #menuzord > .showhide {
      order: 3;
      display: flex !important;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 4px;
      width: 36px !important;
      margin-left: 8px !important;
    }

    .header-area.navbar-fixed-top #menuzord > .showhide em {
      float: none !important;
      margin: 0 !important;
    }

    /* 4. the menu list, full width below */
    .header-area.navbar-fixed-top #menuzord > .menuzord-menu {
      order: 4;
      flex: 0 0 100%;
    }
  }
</style>

<header class="header-area navbar-fixed-top at-top">
  <div class="container custom-header">
    <div class="row">

      <div id="menuzord" class="menuzord">

        <!-- LOGO -->
        <a href="{{ url('/') }}" class="menuzord-brand">
          @if (request()->route()->uri!='p/{code}')
          <img src="{{ asset('dist/images/tracesci_New_Logo_2026_Dec.png') }}" alt="Tracesci" style="height:65px; width:auto; display:block;">
        </a>
        @else
        <a href="#" class="menuzord-brand" style="display: none;">
          <span class="text-white">{{ $brand }}</span>
        </a>
        @endif
        @if (request()->route()->uri!='p/{code}')
        <div class="header-contact">
          <ul>
            <li class="consult-search {{ request()->is('demo-scheduling') ? 'active' : '' }}"><a href="{{ route('demo-schedule-create') }}">Schedule Demo</a></li>
          </ul>
        </div>
        @endif

        <!-- SEARCH + ICON -->



        <!-- MAIN MENU -->
        @if (request()->route()->uri!='p/{code}')
        <ul class="menuzord-menu menuzord-menu-bg">

          <!-- <li class="{{ request()->is('/') ? 'active' : '' }}">
            <a href="{{ url('/') }}">Home</a>
          </li> -->

          <!-- <li class="{{ request()->is('about') ? 'active' : '' }}">
            <a href="{{ url('/about') }}">About</a>
          </li> -->

          <!-- <li class="{{ request()->is('Industries') ? 'active' : '' }}">
            <a href="{{ route('industry') }}">Industry</a>
          </li> -->
          <li class="{{ request()->routeIs('industry') ? 'active' : '' }}">
            <a href="{{ route('industry') }}">Industry</a>
            <ul class="dropdown">
              <li>
                <a href="{{ route('industry') }}#wood">Wood &amp; Interior</a>
              </li>
              <li>
                <a href="{{ route('industry') }}#pharmaceutical">Pharmaceutical</a>
              </li>
              <li>
                <a href="{{ route('industry') }}#foam">Foam &amp; Industrial</a>
              </li>
              <li>
                <a href="{{ route('industry') }}#other-industries">Other Industries</a>
              </li>
            </ul>
          </li>





          <li class="{{ request()->is('solutions/*') || request()->is('product/*') ? 'active' : '' }}">
            <a>Solutions</a>
            <ul class="dropdown">

              <!-- 1) SOFTWARE -->
              <li class="{{ request()->is('solutions/*') ? 'active' : '' }}">
                <a href="{{ route('cloud-solution') }}">Software</a>
                <ul class="dropdown">
                  <li>
                    <a href="{{ route('cloud-solution') }}">Cloud</a>
                  </li>
                  <li>
                    <a href="{{ route('enterprise-solution') }}">Enterprise</a>
                  </li>
                  <!-- <li>
                    <a href="{{ url('/') }}#application">Customise</a>
                  </li> -->
                </ul>
              </li>

              <!-- 2) EQUIPMENTS -->
              <li class="{{ request()->is('product/*') ? 'active' : '' }}">
                <a href="{{ route('product-hyperloop') }}">Equipments</a>
                <ul class="dropdown">
                  <li>
                    <a href="{{ route('product-hyperloop') }}">Hyperloop</a>
                  </li>
                  <li>
                    <a href="{{ route('product-razor6') }}">Razor 6</a>
                  </li>
                  <li>
                    <a href="{{ route('product-elite4') }}">Elite 4</a>
                  </li>
                </ul>
              </li>

            </ul>
          </li>

          <li class="{{ request()->is('blog') ? 'active' : '' }}">
            <a href="{{ route('blog') }}">Blogs</a>
          </li>

          <li class="{{ request()->is('get_in_touch') ? 'active' : '' }}">
            <a href="{{ route('contact-us') }}">Get In Touch</a>
          </li>

          <li class="{{ request()->is('login') ? 'active' : '' }}">
            <a href="{{ url(Auth::check() ? myDashboard() : '/login') }}">
              {{ Auth::check() ? 'Dashboard' : 'Cloud Login' }}
            </a>
          </li>

          <!-- <li class="right_menu">
            <a href="#"><i class="fa fa-bars"></i></a>
          </li> -->
        </ul>
        @endif

      </div>
    </div>
  </div>
</header>

<script>
  // white 20% background only at the top of the page; theme style after scrolling
  (function() {
    var header = document.querySelector('.header-area.navbar-fixed-top');
    if (!header) return;

    function updateHeader() {
      if (window.pageYOffset <= 10) {
        header.classList.add('at-top');
      } else {
        header.classList.remove('at-top');
      }
    }

    updateHeader();
    window.addEventListener('scroll', updateHeader, {
      passive: true
    });

    // phones: solid white header while the menu is open
    var menu = header.querySelector('.menuzord-menu');
    if (menu && window.MutationObserver) {
      var checkMenu = function() {
        header.classList.toggle('menu-open', window.innerWidth <= 767 && menu.offsetHeight > 0);
      };
      new MutationObserver(checkMenu).observe(menu, { attributes: true, attributeFilter: ['style', 'class'] });
      window.addEventListener('resize', checkMenu);
    }
  })();
</script>