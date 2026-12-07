{{-- =====================================================================
     INDUSTRY TABS  (resources/views/web/partials/home/industry_tab.blade.php)
     Tab buttons + one full-width image tile per industry.
     The description slides in from the right on hover (or keyboard focus).
     TO ADD / REMOVE A SECTION: edit only the $industryTabs array below.
     ===================================================================== --}}
@php
$industryTabs = [
  [
    'id'          => 'ind-pharma',
    'label'       => 'Pharma',
    'title'       => 'PHARMA SERIALIZATION & TRACEABILITY',
    'image'       => 'dist/images/medicine.webp',
    'description' => 'Give every pack, shipper and pallet a unique identity at line speed. Print and inspect serialized codes, build packaging hierarchies through aggregation, and record each event from production to dispatch. Patients and distributors can verify authenticity by scan, while brand owners get scan intelligence and suspicious-activity alerts to support regulatory reporting and fight counterfeit medicines.',
  ],
  [
    'id'          => 'ind-food',
    'label'       => 'Food & Beverages',
    'title'       => 'FOOD & BEVERAGE TRACEABILITY',
    'image'       => 'dist/images/food.webp',
    'description' => 'Print batch, date and unique codes on labels and packs with high-speed variable data printers, then link every lot to its production and distribution events. Trace products back to the batch in seconds, support recalls, and let consumers scan to check authenticity and connect with your brand.',
  ],
  [
    'id'          => 'ind-agri',
    'label'       => 'Agriculture & Seeds',
    'title'       => 'AGRICULTURE & SEED AUTHENTICATION',
    'image'       => 'dist/images/drink.webp',
    'description' => 'Protect farmers from fake seeds and agrochemicals with unique codes on every bag and bottle. Dealers and farmers verify products with a simple scan, while you follow stock through distributors and retailers and spot diversion or suspicious scans by region.',
  ],
  [
    'id'          => 'ind-tobacco',
    'label'       => 'Tobacco & Tax Stamps',
    'title'       => 'TOBACCO & TAX STAMP MANAGEMENT',
    'image'       => 'dist/images/tobacco.webp',
    'description' => 'Support government tax stamp programmes with regulated code issuance, production monitoring and compliance reporting. Every stamp carries a unique, verifiable identity, helping authorities and enforcement teams check products in the field and reduce illicit trade.',
  ],
  [
    'id'          => 'ind-auto',
    'label'       => 'Automobile',
    'title'       => 'AUTOMOTIVE SPARE PARTS AUTHENTICATION',
    'image'       => 'dist/images/automobile.webp',
    'description' => 'Stop counterfeit spare parts reaching workshops and customers. Serialize each part and its packaging, let mechanics and buyers verify genuine parts by scan, and run loyalty and engagement programmes that reward genuine purchases across your dealer network.',
  ],
  [
    'id'          => 'ind-apparel',
    'label'       => 'Apparel',
    'title'       => 'APPAREL BRAND PROTECTION',
    'image'       => 'dist/images/apprels.webp',
    'description' => 'Add unique, scannable identities to tags and labels so customers can confirm a product is genuine. Track goods from factory to store, detect grey-market diversion, and turn every scan into consumer insight and a direct connection with your brand.',
  ],
];
@endphp

<style>
  /* ---------- Tab buttons ---------- */
  #it26-industries {
    background: #fff;
    padding: 60px 0 0;
  }

  #it26-industries .it26-tabs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    padding: 0 15px 30px;
  }

  #it26-industries .it26-tab {
    background: #fff;
    border: 2px solid #7a0d7d;
    color: #7a0d7d;
    border-radius: 30px;
    padding: 10px 24px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s ease, color .2s ease;
  }

  #it26-industries .it26-tab:hover,
  #it26-industries .it26-tab.is-active {
    background: #7a0d7d;
    color: #fff;
  }

  /* ---------- Image tile ---------- */
  #it26-industries .it26-tile {
    position: relative;
    width: 100%;
    height: 560px;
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

  /* small label shown before hovering (bottom-right) */
  #it26-industries .it26-hint {
    position: absolute;
    right: 30px;
    bottom: 30px;
    z-index: 2;
    background: rgba(255, 255, 255, .92);
    border-left: 4px solid #7a0d7d;
    padding: 12px 18px;
    text-align: right;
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

  #it26-industries .it26-tile:hover .it26-hint,
  #it26-industries .it26-tile:focus .it26-hint {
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
    #it26-industries .it26-tile {
      height: 460px;
    }

    #it26-industries .it26-overlay {
      width: 60%;
    }
  }

  /* phones have no hover: show the image, then the text below it */
  @media (max-width: 767px) {
    #it26-industries .it26-tile {
      height: auto;
    }

    #it26-industries .it26-image {
      position: relative;
      height: 260px;
    }

    #it26-industries .it26-hint {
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
          <div class="main-shadow-heading">
            <h2>Industry <span>Solutions</span></h2>
          </div>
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
        alt="{{ $tab['label'] }} solutions"
        loading="lazy">

      {{-- small label shown before hovering (bottom-right) --}}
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