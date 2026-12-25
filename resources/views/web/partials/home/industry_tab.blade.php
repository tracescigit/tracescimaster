{{-- =====================================================================
     INDUSTRY TABS  (resources/views/web/partials/home/industry_tab.blade.php)
     Tab buttons + one full-width image tile per industry.
     The description slides in from the right on hover (or keyboard focus).
     TO ADD / REMOVE A SECTION: edit only the $industryTabs array below.
     OPTIONAL 'position' per tab: which part of the image to keep if it gets
     cropped, e.g. 'center top', 'center bottom', 'center 30%'. Default: center.
     ===================================================================== --}}
@php
$industryTabs = [
  [
    'id'          => 'ind-pharma',
    'label'       => 'Pharma',
    'title'       => 'Pharma Serialization & Traceability',
    'image'       => 'dist/images/med4.webp',
    'description' => 'Give every pack, shipper and pallet a unique identity at line speed. Print and inspect serialized codes, build packaging hierarchies through aggregation, and record each event from production to dispatch. Patients and distributors can verify authenticity by scan, while brand owners get scan intelligence and suspicious-activity alerts to support regulatory reporting and fight counterfeit medicines.',
  ],
  [
    'id'          => 'ind-food',
    'label'       => 'Food & Beverages',
    'title'       => 'Food & Beverage Traceability',
    'image'       => 'dist/images/food22.webp',
    'description' => 'Print batch, date and unique codes on labels and packs with high-speed variable data printers, then link every lot to its production and distribution events. Trace products back to the batch in seconds, support recalls, and let consumers scan to check authenticity and connect with your brand.',
  ],
  [
    'id'          => 'ind-tobacco',
    'label'       => 'Tobacco & Tax Stamps',
    'title'       => 'Tobacco & Tax Stamp Management',
    'image'       => 'dist/images/cig2.webp',
    'description' => 'Support government tax stamp programmes with regulated code issuance, production monitoring and compliance reporting. Every stamp carries a unique, verifiable identity, helping authorities and enforcement teams check products in the field and reduce illicit trade.',
  ],
  [
    'id'          => 'ind-auto',
    'label'       => 'Automobile',
    'title'       => 'Automotive Spare Parts Authentication',
    'image'       => 'dist/images/auto2.webp',
    'description' => 'Stop counterfeit spare parts reaching workshops and customers. Serialize each part and its packaging, let mechanics and buyers verify genuine parts by scan, and run loyalty and engagement programmes that reward genuine purchases across your dealer network.',
  ],
  [
    'id'          => 'ind-apparel',
    'label'       => 'Apparel',
    'title'       => 'Apparel Brand Protection',
    'image'       => 'dist/images/apparel2.webp',
    'description' => 'Add unique, scannable identities to tags and labels so customers can confirm a product is genuine. Track goods from factory to store, detect grey-market diversion, and turn every scan into consumer insight and a direct connection with your brand.',
  ],
];
@endphp

<style>
  /* ---------- Tab buttons ---------- */
  #it26-industries {
    background: #f5f5f5;
    padding: 0px 0 0;
  }

  #it26-industries .it26-tabs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    padding: 0 15px 30px;
  }

  /* TAB COLOURS: white with black text (no outline); the open tab is purple */
  #it26-industries .it26-tab,
  #it26-industries .it26-tab:hover,
  #it26-industries .it26-tab:focus {
    background: #fff;
    border: 2px solid transparent; /* keeps the size equal to the open tab */
    color: #000;
    outline: none;
  }

  #it26-industries .it26-tab.is-active,
  #it26-industries .it26-tab.is-active:hover,
  #it26-industries .it26-tab.is-active:focus {
    background: #7a0d7d;
    border-color: #7a0d7d;
    color: #fff;
  }

  #it26-industries .it26-tab {
    border-radius: 30px;
    padding: 10px 24px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    /* SHADOW: raise the last value (.18) for a darker shadow */
    box-shadow: 0 4px 12px rgba(0, 0, 0, .18);
    transition: background .2s ease, border-color .2s ease, color .2s ease, box-shadow .2s ease, transform .2s ease;
  }

  /* hover: lift slightly with a deeper shadow */
  #it26-industries .it26-tab:hover {
    box-shadow: 0 8px 18px rgba(0, 0, 0, .22);
    transform: translateY(-2px);
  }

  /* ---------- Image tile ---------- */
  /* TILE SHAPE: matches the image's shape so the whole image shows.
     Use 21 / 9 for uncropped Kling 21:9 images, or 3 / 1 if you crop them to 1920x640. */
  #it26-industries .it26-tile {
    position: relative;
    width: 100%;
    aspect-ratio: 21 / 9;
    min-height: 420px; /* room for the description text on smaller screens */
    overflow: hidden;
    outline: none;
  }

  #it26-industries .it26-image {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
  }

  /* title label: top-left corner, always visible (also while hovering) */
  #it26-industries .it26-hint {
    position: absolute;
    left: 30px;
    top: 30px;
    z-index: 4; /* above the description panel */
    max-width: calc(55% - 60px); /* stays clear of the panel that slides in from the right */
    background: rgba(255, 255, 255, .92);
    border-left: 4px solid #7a0d7d;
    padding: 12px 18px;
    text-align: left;
  }

  #it26-industries .it26-hint-action {
    transition: opacity .3s ease;
  }

  #it26-industries .it26-hint-label {
    display: block;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #111;
  }

  #it26-industries .it26-hint-action {
    display: block;
    font-size: 12px;
    color: #7a0d7d;
    margin-top: 2px;
  }

  /* description panel: always in the HTML (good for SEO), slides in from the right */
  #it26-industries .it26-overlay {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    z-index: 3;
    width: 45%;
    min-width: 320px;
    display: flex;
    align-items: center;
    background: rgba(122, 13, 125, .92);
    color: #fff;
    padding: 40px;
    transform: translateX(100%);
    transition: transform .45s ease;
  }

  #it26-industries .it26-tile:hover .it26-overlay,
  #it26-industries .it26-tile:focus .it26-overlay,
  #it26-industries .it26-tile:focus-within .it26-overlay {
    transform: translateX(0);
  }

  /* while the panel is open, the title stays; only "Hover to learn more" fades */
  #it26-industries .it26-tile:hover .it26-hint-action,
  #it26-industries .it26-tile:focus .it26-hint-action {
    opacity: 0;
  }

  #it26-industries .it26-label {
    font-size: 22px;
    line-height: 30px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #fff;
    margin: 0 0 16px;
  }

  #it26-industries .it26-description {
    font-size: 15px;
    line-height: 1.8;
    color: #fff;
    margin: 0;
  }

  @media (prefers-reduced-motion: reduce) {
    #it26-industries .it26-overlay {
      transition: none;
    }
  }

  @media (max-width: 991px) {
    #it26-industries .it26-overlay {
      width: 60%;
    }

    #it26-industries .it26-hint {
      left: 20px;
      top: 20px;
      max-width: calc(40% - 30px);
      padding: 10px 14px;
    }

    #it26-industries .it26-hint-label {
      font-size: 12px;
    }
  }

  /* phones have no hover: show the image, then the text below it */
  @media (max-width: 767px) {
    #it26-industries .it26-tile {
      height: auto;
      aspect-ratio: auto;
      min-height: 0;
    }

    /* phones: the whole image, no cropping, text below it */
    #it26-industries .it26-image {
      position: relative;
      height: auto;
    }

    /* phones: title stays on the image's top-left; no "hover" text (no hover on phones) */
    #it26-industries .it26-hint {
      left: 12px;
      top: 12px;
      max-width: calc(100% - 24px);
      padding: 6px 10px;
      border-left-width: 3px;
    }

    #it26-industries .it26-hint-label {
      font-size: 11px;
      letter-spacing: .5px;
    }

    #it26-industries .it26-hint-action {
      display: none;
    }

    #it26-industries .it26-overlay {
      position: static;
      width: 100%;
      min-width: 0;
      transform: none;
      padding: 25px 20px;
    }

    #it26-industries .it26-label {
      font-size: 18px;
      line-height: 26px;
    }

    #it26-industries .it26-tab {
      padding: 8px 16px;
      font-size: 13px;
    }
  }
</style>

<section id="it26-industries">
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <div class="main-title wow zoomIn">
          <h2>Industry <span style="color:#7a0d7d;">Solutions</span></h2>
          <h3>Choose your industry to see how Tracesci fits your products</h3>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Tab buttons ===== --}}
  <div class="it26-tabs" role="tablist" aria-label="Industry solutions">
    @foreach($industryTabs as $i => $tab)
    <button type="button"
      class="it26-tab {{ $i === 0 ? 'is-active' : '' }}"
      role="tab"
      id="tab-{{ $tab['id'] }}"
      data-tab="{{ $tab['id'] }}"
      aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
      aria-controls="panel-{{ $tab['id'] }}">
      {{ $tab['label'] }}
    </button>
    @endforeach
  </div>

  {{-- ===== Panels: all stay in the page for SEO, only the open one is shown ===== --}}
  @foreach($industryTabs as $i => $tab)
  <div class="it26-panel"
    role="tabpanel"
    id="panel-{{ $tab['id'] }}"
    aria-labelledby="tab-{{ $tab['id'] }}"
    @if($i !== 0) hidden @endif>

    <div class="it26-tile" id="{{ $tab['id'] }}" tabindex="0">
      <img class="it26-image"
        src="{{ asset($tab['image']) }}"
        style="object-position: {{ $tab['position'] ?? 'center center' }};"
        alt="{{ $tab['label'] }} solutions"
        loading="lazy">

      {{-- title label: top-left, always visible --}}
      <div class="it26-hint">
        <span class="it26-hint-label">{{ $tab['title'] }}</span>
        <span class="it26-hint-action">Hover to learn more</span>
      </div>

      {{-- description panel --}}
      <div class="it26-overlay">
        <div class="it26-text">
          <h2 class="it26-label">{{ $tab['title'] }}</h2>
          <p class="it26-description">{{ $tab['description'] }}</p>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</section>

<script>
  (function() {
    var root = document.getElementById('it26-industries');
    if (!root) return;

    var buttons = root.querySelectorAll('.it26-tab');
    var panels = root.querySelectorAll('.it26-panel');

    function hasTab(id) {
      return !!root.querySelector('.it26-tab[data-tab="' + id + '"]');
    }

    function show(id) {
      buttons.forEach(function(btn) {
        var on = btn.getAttribute('data-tab') === id;
        btn.classList.toggle('is-active', on);
        btn.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      panels.forEach(function(panel) {
        panel.hidden = panel.id !== 'panel-' + id;
      });
    }

    buttons.forEach(function(btn) {
      btn.addEventListener('click', function() {
        var id = btn.getAttribute('data-tab');
        show(id);
        // update the URL without jumping the page, so the open tab can be shared
        history.replaceState(null, '', '#' + id);
      });
    });

    // open the tab named in the URL (e.g. /#ind-pharma), also when the hash changes later
    function openFromHash() {
      var id = window.location.hash.slice(1);
      if (hasTab(id)) {
        show(id);
        root.scrollIntoView();
      }
    }
    openFromHash();
    window.addEventListener('hashchange', openFromHash);
  })();
</script>

{{-- Typography: matches the system in index.blade.php --}}
<style>
  /* Section heading: same look as the other sections, no shadow behind it */
  body:not(#_):not(#__):not(#___) #it26-industries .main-title {
    margin:0 !important;
    padding:60px 0 30px !important;
  }

  body:not(#_):not(#__):not(#___) #it26-industries .main-title > h2 {
    position:relative !important;
    top:auto !important;
    margin:0 0 14px !important;
    padding:0 !important;
    font-size:28px !important; /* HEADING SIZE */
    font-weight:700 !important;
    line-height:1.25 !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    color:var(--ts-heading,#14130f) !important;
    text-shadow:none !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  /* "Solutions" in the theme purple */
  body:not(#_):not(#__):not(#___) #it26-industries .main-title > h2 span {
    font:inherit !important;
    color:#7a0d7d !important;
  }

  body:not(#_):not(#__):not(#___) #it26-industries .main-title > h3 {
    max-width:1152px;
    margin:0 auto !important;
    font-size:15px !important;
    font-weight:500 !important;
    line-height:1.8 !important;
    color:#616161 !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    text-shadow:none !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #it26-industries .it26-tab {
    font-size:12px !important;
    font-weight:800 !important;
    letter-spacing:.06em !important;
    text-transform:uppercase !important;
  }

  body:not(#_):not(#__):not(#___) #it26-industries .it26-hint-label {
    font-size:14px !important;
    font-weight:700 !important;
    color:var(--ts-heading,#14130f) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #it26-industries .it26-hint-action {
    font-size:13px !important;
    font-weight:500 !important;
    line-height:1.5 !important;
    color:var(--ts-accent,#7a0d7d) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #it26-industries .it26-label {
    font-size:var(--ts-card,20px) !important;
    font-weight:700 !important;
    line-height:1.35 !important;
    color:#fff !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #it26-industries .it26-description {
    font-size:var(--ts-text,15px) !important;
    font-weight:500 !important;
    line-height:1.8 !important;
    color:#fff !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  @media (max-width: 767px) {
  body:not(#_):not(#__):not(#___) #it26-industries .main-title {
    padding:40px 0 20px !important;
  }

  body:not(#_):not(#__):not(#___) #it26-industries .it26-hint-label {
    font-size:11px !important;
  }

  }
</style>