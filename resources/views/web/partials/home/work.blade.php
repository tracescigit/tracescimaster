{{-- =====================================================================
     WORK SECTION  (resources/views/web/partials/home/work.blade.php)
     Vertical tabs on the left (Machine / Software / Govt) and flip cards
     on the right. Machine is the default tab. Styled to match the rest of
     the home page (light grey background, white cards, purple accents).
     Flip cards: front = image, name, tagline; back = description, tags, link.
     - Mouse: hovering flips the card and it stays flipped.
     - Click / tap / Enter key: flips it back and forth.
     TO EDIT TABS OR CARDS: edit only the $workTabs array below.
     A card with an empty 'image' shows an "Image coming soon" box;
     a card with an empty 'title' shows "Coming soon".
     'link' is optional: leave it '' to hide the "Know more" link.
     ===================================================================== --}}
@php
$blankCard = [
'title' => '',
'subtitle' => '',
'image' => '',
'description' => '',
'tags' => [],
'link' => '',
];

$workTabs = [
[
'id' => 'wk-machine',
'label' => 'Systems',
'cards' => [
[
'title' => 'Hyperloop',
'subtitle' => 'Print. Inspect. Finish. All in one loop.',
'image' => 'dist/images/hyperloop_mobile_banner.png',
'description' => 'Print, inspect and finish in one pass with sharp monochrome and CMYK variable data printing. 100% online inspection checks every print and code as it is produced, while automatic reports help increase production speed and reduce errors on every production run.',
'tags' => [
'VDP in Monochrome and CMYK',
'100% Online Inspection',
'Automated Digital Finishing',
'Reads 1D, 2D, QR and Security Codes',
],
'link' => route('product-hyperloop'),
],
[
'title' => 'Elite 4',
'subtitle' => 'High-speed inkjet for 24×7 production.',
'image' => 'dist/images/elite4_section.webp',
'description' => 'Deliver high-speed multicolor variable data printing for continuous 24×7 production at speeds up to 200 m/min, depending on substrate. Engineered for dependable output, it combines easy operation, consistent performance and quick return on investment.',
'tags' => [
'Multicolor Variable Data Printing',
'Built for Non-Stop 24×7 Production',
'Up to 200 m/min (Subject to Substrate)',
'Easy Operation and Quick ROI',
],
'link' => route('product-elite4'),
],
[
'title' => 'Razor 6',
'subtitle' => 'Sharp, high-resolution variable data printing.',
'image' => 'dist/images/Razor6_small5.webp',
'description' => 'UV-curable and aqueous ink systems enable high-speed printing at 600×600 and 600×300 dpi, delivering sharp, consistent print quality. Designed for simple operation and reliable performance, they help improve productivity while ensuring a quick return on your investment.',
'tags' => [
'UV-Curable and Aqueous Inks',
'600×600 and 600×300 dpi and More',
'Sharp, Consistent Print Quality',
'Simple to Operate, Quick ROI',
],
'link' => route('product-razor6'),
],
],
],
[
'id' => 'wk-software',
'label' => 'Software',
'cards' => [
[
'title' => 'Cloud',
'subtitle' => 'One platform. Every stakeholder. Zero counterfeits.',
'image' => 'dist/images/cloud2.webp',
'description' => 'Serialize every product unit with a unique QR code and track its complete journey from manufacturer to end consumer. Accessible by brands, inspectors and governments, with real-time fraud alerts and blockchain-backed traceability on one unified platform.',
'tags' => [
'Anti-Counterfeiting and Verification',
'Real-Time Supply Chain Visibility',
'Real-Time Fraud Alerts',
'GS1 Compliant',
],
'link' => route('cloud-solution'),
],
[
'title' => 'Enterprise',
'subtitle' => 'Full control. Every stakeholder. Zero counterfeits.',
'image' => 'dist/images/analytics2.webp',
'description' => 'A fully customized, large-scale serialization and authentication platform for governments, large brands and enterprises. Hosted, on-premise or dedicated portal, with role-based access and support for unlimited brands, SKUs and product volumes.',
'tags' => [
'Fully Customized Platform',
'Multi-Stakeholder Integration',
'Hosted, On-Premise or Dedicated Portal',
'Scalable to Unlimited SKUs and Volumes',
],
'link' => route('enterprise-solution'),
],
],
],

];
@endphp

<style>
  /* ---------- Section ---------- */
  #wk26-work {
    background: #f5f5f5;
    padding: 0px 0 100px;
  }

  /* ---------- Layout: vertical tabs on the left, cards on the right ---------- */
  /* WIDTH: wider than the normal container so the cards get more room.
     Raise or lower 1500px to change the overall width. */
  #wk26-work .wk26-wrap {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 0 30px;
    box-sizing: border-box;
  }

  #wk26-work .wk26-body {
    display: flex;
    gap: 30px;
    align-items: flex-start;
  }

  #wk26-work .wk26-tabs {
    flex: 0 0 150px;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  /* TAB COLOURS: white with black text and a shadow; the open tab is purple */
  #wk26-work .wk26-tab {
    width: 100%;
    text-align: center;
    padding: 16px 22px;
    border: 0;
    border-radius: 30px;
    background: #fff;
    color: #000;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
    transition: background .2s ease, color .2s ease, box-shadow .2s ease, transform .2s ease;
  }

  #wk26-work .wk26-tab:hover {
    box-shadow: 0 8px 18px rgba(0, 0, 0, .18);
    transform: translateX(3px);
  }

  #wk26-work .wk26-tab.is-active,
  #wk26-work .wk26-tab.is-active:hover {
    background: #7a0d7d;
    color: #fff;
  } 

  #wk26-work .wk26-tab:focus-visible {
    outline: 2px solid #7a0d7d;
    outline-offset: 3px;
  }

  #wk26-work .wk26-panels {
    flex: 1;
    min-width: 0;
  }

  #wk26-work .wk26-cards {
    display: flex;
    gap: 28px;
  }

  /* ---------- Flip card ---------- */
  #wk26-work .wk26-card {
    flex: 1 1 0;
    min-width: 0;
    height: 500px;
    perspective: 1200px;
    outline: none;
    cursor: pointer;
  }

  #wk26-work .wk26-card:focus-visible .wk26-face {
    box-shadow: 0 0 0 3px #7a0d7d;
  }

  #wk26-work .wk26-inner {
    position: relative;
    width: 100%;
    height: 100%;
    transition: transform .7s ease;
    transform-style: preserve-3d;
  }

  #wk26-work .wk26-card.is-flipped .wk26-inner {
    transform: rotateY(180deg);
  }

  #wk26-work .wk26-face {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    border-radius: 14px;
    overflow: hidden;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    /* SHADOW: raise the last value (.16) for a darker shadow */
    box-shadow: 0 10px 30px rgba(0, 0, 0, .16);
  }

  /* Front: white card, image on top, name and tagline below */
  #wk26-work .wk26-front {
    background: #fff;
    padding: 12px;
    text-align: center;
  }

  #wk26-work .wk26-image-box {
    flex: 1;
    min-height: 0;
    border-radius: 10px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
  }

  #wk26-work .wk26-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
  }

  #wk26-work .wk26-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eee;
    color: #999;
    font-size: 14px;
  }

  #wk26-work .wk26-front-text {
    padding: 18px 10px 14px;
  }

  #wk26-work .wk26-card-title {
    font-size: 28px;
    line-height: 1.2;
    font-weight: 400;
    color: #000;
    /* front (image side) title: black; the back title stays purple */
    margin: 0;
  }

  #wk26-work .wk26-card-title.is-blank {
    color: #aaa;
  }

  #wk26-work .wk26-subtitle {
    color: #7a0d7d;
    font-weight: 600;
    font-size: 15px;
    margin: 8px 0 0;
  }

  #wk26-work .wk26-flip-hint {
    display: block;
    margin-top: 8px;
    font-size: 12px;
    color: #999;
  }

  /* Back: white card with the full details */
  #wk26-work .wk26-back {
    transform: rotateY(180deg);
    background: #fff;
    border-top: 4px solid #b9b9b9;
    color: #333;
    padding: 26px 28px 22px;
    overflow: hidden;
    /* no scrollbar */
  }

  #wk26-work .wk26-back .wk26-card-title {
    color: #7a0d7d;
    font-size: 24px;
    font-weight: 700;
  }

  #wk26-work .wk26-description {
    font-size: 14px;
    line-height: 1.7;
    color: #555;
    margin: 14px 0 0;
  }

  #wk26-work .wk26-tags {
    margin: 12px 0 0;
    padding: 0;
    list-style: none;
  }

  #wk26-work .wk26-tag {
    padding: 6px 14px;
    background: #f3f7fb;
    border-left: 3px solid #b9b9b9;
    border-radius: 8px;
    margin-top: 8px;
    font-size: 13px;
    color: #333;
  }

  #wk26-work .wk26-link {
    display: inline-block;
    margin-top: auto;
    padding-top: 16px;
    color: #7a0d7d;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
  }

  #wk26-work .wk26-link:hover {
    text-decoration: underline;
    color: #7a0d7d;
  }

  @media (prefers-reduced-motion: reduce) {
    #wk26-work .wk26-inner {
      transition: none;
    }
  }

  /* ---------- Smaller screens ---------- */
  @media (max-width: 1199px) {
    #wk26-work .wk26-wrap {
      padding: 0 20px;
    }

    #wk26-work .wk26-tabs {
      flex-basis: 130px;
    }

    #wk26-work .wk26-cards {
      gap: 18px;
    }

    #wk26-work .wk26-card {
      height: 540px;
    }

    #wk26-work .wk26-card-title {
      font-size: 24px;
    }
  }

  /* tablets and phones: tabs become a row on top, cards stack */
  @media (max-width: 991px) {
    #wk26-work .wk26-body {
      flex-direction: column;
      align-items: stretch;
    }

    #wk26-work .wk26-tabs {
      flex: none;
      flex-direction: row;
      justify-content: center;
      flex-wrap: wrap;
      gap: 10px;
    }

    #wk26-work .wk26-tab {
      width: auto;
      text-align: center;
      padding: 10px 24px;
    }

    #wk26-work .wk26-tab:hover {
      transform: translateY(-2px);
    }

    #wk26-work .wk26-cards {
      flex-direction: column;
      align-items: center;
    }

    #wk26-work .wk26-card {
      width: 100%;
      max-width: 620px;
      flex: none;
      height: 500px;
    }
  }

  @media (max-width: 767px) {
    #wk26-work {
      padding: 60px 0 70px;
    }

    #wk26-work .wk26-tab {
      padding: 8px 18px;
      font-size: 13px;
    }

    #wk26-work .wk26-wrap {
      padding: 0 15px;
    }

    #wk26-work .wk26-card {
      height: 540px;
    }

    #wk26-work .wk26-back {
      padding: 20px 18px 16px;
    }
  }
</style>

<section id="wk26-work">
  {{-- ===== Title (same style as the other home page sections) ===== --}}
  <div class="container">
    <!-- <div class="row">
       <div class="col-md-12 text-center">
        <div class="main-title wow zoomIn">
          <div class="main-shadow-heading">
            <h2>From Production Line to <span>Verification</span></h2>
          </div>
          <h2>From Production Line to <span style="color:#7a0d7d;">Verification</span></h2>
          <h3>Industrial printing, serialization, authentication and traceability, together in one solution</h3>
        </div>
      </div> 
    </div> -->
  </div>

  <div class="wk26-wrap">
    <div class="wk26-body">

      {{-- ===== Vertical tabs (left) ===== --}}
      <div class="wk26-tabs" role="tablist" aria-label="Solution areas" aria-orientation="vertical">
        @foreach($workTabs as $i => $tab)
        <button type="button"
          class="wk26-tab {{ $i === 0 ? 'is-active' : '' }}"
          role="tab"
          id="tab-{{ $tab['id'] }}"
          data-tab="{{ $tab['id'] }}"
          aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
          aria-controls="panel-{{ $tab['id'] }}"
          tabindex="{{ $i === 0 ? '0' : '-1' }}">
          {{ $tab['label'] }}
        </button>
        @endforeach
      </div>

      {{-- ===== Card panels (right): only the open tab's cards are shown ===== --}}
      <div class="wk26-panels">
        @foreach($workTabs as $i => $tab)
        <div class="wk26-panel"
          role="tabpanel"
          id="panel-{{ $tab['id'] }}"
          aria-labelledby="tab-{{ $tab['id'] }}"
          @if($i !==0) hidden @endif>

          <div class="wk26-cards">
            @foreach($tab['cards'] as $card)
            @php
            $isBlank = $card['title'] === '';
            $cardTitle = $isBlank ? 'Coming soon' : $card['title'];
            @endphp
            <div class="wk26-card" tabindex="0" role="button" aria-pressed="false"
              aria-label="{{ $cardTitle }}: show details">
              <div class="wk26-inner">

                {{-- ===== Front: image, name, tagline ===== --}}
                <div class="wk26-face wk26-front">
                  <div class="wk26-image-box">
                    @if(!empty($card['image']))
                    <img class="wk26-image" src="{{ asset($card['image']) }}" alt="{{ $cardTitle }}" loading="lazy">
                    @else
                    <span class="wk26-placeholder">Image coming soon</span>
                    @endif
                  </div>
                  <div class="wk26-front-text">
                    <h3 class="wk26-card-title {{ $isBlank ? 'is-blank' : '' }}">{{ $cardTitle }}</h3>
                    @if(!empty($card['subtitle']))
                    <p class="wk26-subtitle">{{ $card['subtitle'] }}</p>
                    @endif
                    @if(!$isBlank)
                    <span class="wk26-flip-hint">Hover or tap for details</span>
                    @endif
                  </div>
                </div>

                {{-- ===== Back: description, tags, link ===== --}}
                <div class="wk26-face wk26-back">
                  <h3 class="wk26-card-title">{{ $cardTitle }}</h3>
                  @if(!empty($card['subtitle']))
                  <p class="wk26-subtitle">{{ $card['subtitle'] }}</p>
                  @endif
                  @if(!empty($card['description']))
                  <p class="wk26-description">{{ $card['description'] }}</p>
                  @endif
                  @if(!empty($card['tags']))
                  <ul class="wk26-tags">
                    @foreach($card['tags'] as $tag)
                    <li class="wk26-tag">{{ $tag }}</li>
                    @endforeach
                  </ul>
                  @endif
                  @if(!empty($card['link']))
                  <a class="wk26-link" href="{{ $card['link'] }}">Know more &rarr;</a>
                  @endif
                </div>

              </div>
            </div>
            @endforeach
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<script>
  (function() {
    var root = document.getElementById('wk26-work');
    if (!root) return;

    /* ---------- Vertical tabs ---------- */
    var tabs = Array.prototype.slice.call(root.querySelectorAll('.wk26-tab'));
    var panels = root.querySelectorAll('.wk26-panel');

    function openTab(tab, focus) {
      var id = tab.getAttribute('data-tab');
      tabs.forEach(function(t) {
        var on = t === tab;
        t.classList.toggle('is-active', on);
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.setAttribute('tabindex', on ? '0' : '-1');
      });
      panels.forEach(function(p) {
        p.hidden = p.id !== 'panel-' + id;
      });
      if (focus) tab.focus();
    }

    tabs.forEach(function(tab, i) {
      tab.addEventListener('click', function() {
        openTab(tab, false);
      });

      // Arrow keys move between tabs
      tab.addEventListener('keydown', function(e) {
        var next = null;
        if (e.key === 'ArrowDown' || e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
        if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
        if (next) {
          e.preventDefault();
          openTab(next, true);
        }
      });
    });

    /* ---------- Flip cards ---------- */
    root.querySelectorAll('.wk26-card').forEach(function(card) {
      function setFlipped(on) {
        card.classList.toggle('is-flipped', on);
        card.setAttribute('aria-pressed', on ? 'true' : 'false');
      }

      // Only a real mouse flips on hover, and the card stays flipped after the cursor leaves
      card.addEventListener('pointerenter', function(e) {
        if (e.pointerType === 'mouse') setFlipped(true);
      });

      // Click or tap flips it back and forth (but "Know more" opens its page)
      card.addEventListener('click', function(e) {
        if (e.target.closest('.wk26-link')) return;
        setFlipped(!card.classList.contains('is-flipped'));
      });

      // Keyboard: Enter or Space flips it
      card.addEventListener('keydown', function(e) {
        if (e.target !== card) return; // let Enter work normally on the "Know more" link
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          setFlipped(!card.classList.contains('is-flipped'));
        }
      });
    });
  })();
</script>

{{-- Typography: matches the system in index.blade.php --}}
<style>
  body:not(#_):not(#__):not(#___) #wk26-work .wk26-tab,
  body:not(#_):not(#__):not(#___) #wk26-work .wk26-link {
    font-size:12px !important;
    font-weight:800 !important;
    letter-spacing:.06em !important;
    text-transform:uppercase !important;
  }

  body:not(#_):not(#__):not(#___) #wk26-work .wk26-link {
    color:var(--ts-accent,#7a0d7d) !important;
  }

  body:not(#_):not(#__):not(#___) #wk26-work .wk26-card-title {
    font-size:var(--ts-card,20px) !important;
    font-weight:700 !important;
    line-height:1.35 !important;
    color:var(--ts-heading,#14130f) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #wk26-work .wk26-subtitle {
    font-size:var(--ts-text,15px) !important;
    font-weight:500 !important;
    line-height:1.8 !important;
    color:var(--ts-accent,#7a0d7d) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #wk26-work .wk26-description {
    font-size:var(--ts-text,15px) !important;
    font-weight:500 !important;
    line-height:1.8 !important;
    color:var(--ts-body,#5c5a52) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #wk26-work .wk26-tag,
  body:not(#_):not(#__):not(#___) #wk26-work .wk26-flip-hint {
    font-size:13px !important;
    font-weight:500 !important;
    line-height:1.5 !important;
    color:var(--ts-body,#5c5a52) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }
</style>