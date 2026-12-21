{{-- Software section (converted from Next.js). Include it with:  @include('web.partials.software-section')
     Image: put the file at public/development/software_dev2.webp --}}
@php
  // "Explore solution" links for the six cards. Change these to your own pages if you have them.
  $swLinks = [
    'authentication' => '#howitworks',
    'variable'       => '#printing-systems',
    'supply'         => '#howitworks',
    'taxstamp'       => url('/demo-scheduling'),
    'cmyk'           => '#printing-systems',
    'inspection'     => '#printing-systems',
  ];
@endphp
<style>
  /* ===== software.module.css -> plain CSS (classes prefixed with sw- so they cannot clash with your theme) ===== */
  .sw-main {
    width: 100%;
    min-height: 90vh;
    min-height: 90dvh;
    background-color: #f5f5f5;
    color: #000000;
    display: flex;
    flex-direction: column;
    padding: 0px 140px 100px 140px;
    box-sizing: border-box;
  }

  .sw-title {
    color: #7a0d7d;
    font-size: 20px;
    font-weight: 600;
    letter-spacing: 1px;
    display: flex;
    flex-direction: row;
    gap: 15px;
    align-items: center;
  }

  .sw-logo1 {
    font-size: 25px;
    font-weight: 700;
  }

  .sw-section {
    margin-top: 20px;
    align-items: stretch;
    justify-content: space-between;
    gap: 50px;
  }

  .sw-contentsection {
    flex: 1;
  }

  .sw-tagline {
    font-size: 22px;
    line-height: 1.5;
  }

  .sw-card {
    display: grid;
    grid-template-columns: 1fr 1.6fr 1fr;
    /* side cards : image card : side cards */
    grid-template-rows: repeat(3, minmax(260px, 1fr));
    /* equal rows, steady height (260px leaves room for the description and link on hover) */
    grid-auto-flow: column;
    gap: 20px 30px;
    margin-top: 50px;
  }

  .sw-card1 {
    display: contents;
    /* lets each text card sit directly in the grid */
  }

  .sw-imagecard {
    grid-row: span 3;
    /* image spans all three rows */
    position: relative;
    min-height: 320px;
    border-radius: 10px;
    overflow: hidden;
    background-color: #f5f5f5;
  }

  .sw-image {
    /* next/image "fill" behaviour */
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: contain;
    /* shows the whole image, nothing is cropped */
  }

  /* layout stays the same on hover: logo above title, centered */
  .sw-eachcard {
    background: #ffffff;
    color: #000000;
    padding: 10px 20px;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
  }

  .sw-subtitle {
    font-size: 22px;
    font-weight: 600;
    display: flex;
    flex-direction: column;
    /* logo above the title */
    gap: 12px;
    align-items: center;
  }

  .sw-subtitle>:first-child {
    font-size: 52px;
    /* enlarged logo */
    color: #7a0d7d;
    /* logo color */
    transition: font-size 0.35s ease;
  }

  /* description is hidden until hover, then slides open below the title */
  .sw-subdescription {
    max-height: 0;
    opacity: 0;
    overflow: hidden;
    margin-top: 0;
    font-size: 15px;
    line-height: 1.5;
    transition: max-height 0.4s ease, opacity 0.3s ease, margin-top 0.3s ease;
  }

  .sw-eachcard:hover .sw-subtitle>:first-child,
  .sw-eachcard:focus-within .sw-subtitle>:first-child {
    font-size: 36px;
    /* logo shrinks a little to make room */
  }

  .sw-eachcard:hover .sw-subdescription,
  .sw-eachcard:focus-within .sw-subdescription {
    max-height: 220px;
    opacity: 1;
    margin-top: 10px;
  }

  .sw-link {
    display: inline-block;
    margin-top: 10px;
    color: #7a0d7d;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
  }

  .sw-link:hover {
    text-decoration: underline;
  }

  @media (max-width: 1100px) {
    .sw-main {
      padding: 80px 40px;
    }

    .sw-card {
      grid-template-columns: 1fr;
      grid-template-rows: none;
      grid-auto-flow: row;
    }

    .sw-imagecard {
      grid-row: auto;
      aspect-ratio: 4 / 3;
      min-height: 0;
    }
  }

  /* touch screens and the stacked layout have no hover: always show the description */
  @media (hover: none),
  (max-width: 1100px) {
    .sw-subtitle>:first-child {
      font-size: 36px;
    }

    .sw-subdescription {
      max-height: none;
      opacity: 1;
      margin-top: 10px;
    }
  }
</style>

<div class="sw-main" id="software-development">
  <!-- <div class="sw-title">
    <div class="sw-logo1"><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M1 0 0 1l2.2 3.081a1 1 0 0 0 .815.419h.07a1 1 0 0 1 .708.293l2.675 2.675-2.617 2.654A3.003 3.003 0 0 0 0 13a3 3 0 1 0 5.878-.851l2.654-2.617.968.968-.305.914a1 1 0 0 0 .242 1.023l3.27 3.27a.997.997 0 0 0 1.414 0l1.586-1.586a.997.997 0 0 0 0-1.414l-3.27-3.27a1 1 0 0 0-1.023-.242L10.5 9.5l-.96-.96 2.68-2.643A3.005 3.005 0 0 0 16 3q0-.405-.102-.777l-2.14 2.141L12 4l-.364-1.757L13.777.102a3 3 0 0 0-3.675 3.68L7.462 6.46 4.793 3.793a1 1 0 0 1-.293-.707v-.071a1 1 0 0 0-.419-.814zm9.646 10.646a.5.5 0 0 1 .708 0l2.914 2.915a.5.5 0 0 1-.707.707l-2.915-2.914a.5.5 0 0 1 0-.708M3 11l.471.242.529.026.287.445.445.287.026.529L5 13l-.242.471-.026.529-.445.287-.287.445-.529.026L3 15l-.471-.242L2 14.732l-.287-.445L1.268 14l-.026-.529L1 13l.242-.471.026-.529.445-.287.287-.445.529-.026z"></path></svg></div>
    <div>CUSTOM SOFTWARE BUILT AROUND YOUR BUSINESS</div>
  </div>
  <div class="sw-section">
    <div class="sw-contentsection">
      <div class="sw-tagline">
        We are a custom software development company building SaaS
        platforms, web portals, mobile apps and enterprise solutions that
        streamline operations and help your business grow.
      </div>
    </div>
  </div> -->

  <div class="sw-card">
    <div class="sw-card1">
      <div class="sw-eachcard">
        <div class="sw-subtitle">
          <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><path d="M12 1 3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5zm7 10c0 4.52-2.98 8.69-7 9.93-4.02-1.24-7-5.41-7-9.93V6.3l7-3.11 7 3.11zm-11.59.59L6 13l4 4 8-8-1.41-1.42L10 14.17z"></path></svg></div>
          <div>Product Authentication</div>
        </div>
        <div class="sw-subdescription">
          Support verification journeys and suspicious-scan investigation with product identity and status information.
          <br><a class="sw-link" href="{{ $swLinks['authentication'] }}">Explore solution &rarr;</a>
        </div>
      </div>

      <div class="sw-eachcard">
        <div class="sw-subtitle">
          <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><path d="M15 21h-2v-2h2zm-2-7h-2v5h2zm8-2h-2v4h2zm-2-2h-2v2h2zM7 12H5v2h2zm-2-2H3v2h2zm7-5h2V3h-2zm-7.5-.5v3h3v-3zM9 9H3V3h6zm-4.5 7.5v3h3v-3zM9 21H3v-6h6zm7.5-16.5v3h3v-3zM21 9h-6V3h6zm-2 10v-3h-4v2h2v3h4v-2zm-2-7h-4v2h4zm-4-2H7v2h2v2h2v-2h2zm1-1V7h-2V5h-2v4zM6.75 5.25h-1.5v1.5h1.5zm0 12h-1.5v1.5h1.5zm12-12h-1.5v1.5h1.5z"></path></svg></div>
          <div>Industrial Variable Data</div>
        </div>
        <div class="sw-subdescription">
          Print unique codes, barcodes, QR codes and other variable content within configured workflows.
          <br><a class="sw-link" href="{{ $swLinks['variable'] }}">Explore solution &rarr;</a>
        </div>
      </div>

      <div class="sw-eachcard">
        <div class="sw-subtitle">
          <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5zm-.5 1.5 1.96 2.5H17V9.5zM6 18c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1m2.22-3c-.55-.61-1.33-1-2.22-1s-1.67.39-2.22 1H3V6h12v9zM18 18c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1"></path></svg></div>
          <div>Supply-Chain Visibility</div>
        </div>
        <div class="sw-subdescription">
          Connect production and distribution events to support traceability and reporting.
          <br><a class="sw-link" href="{{ $swLinks['supply'] }}">Explore solution &rarr;</a>
        </div>
      </div>
    </div>

    <div class="sw-imagecard">
      <img class="sw-image"
        src="{{ asset('development/software_dev2.webp') }}"
        alt="Custom software development platform architecture"
        loading="lazy" decoding="async">
    </div>

    <div class="sw-card1">
      <div class="sw-eachcard">
        <div class="sw-subtitle">
          <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><path d="M19.5 3.5 18 2l-1.5 1.5L15 2l-1.5 1.5L12 2l-1.5 1.5L9 2 7.5 3.5 6 2v14H3v3c0 1.66 1.34 3 3 3h12c1.66 0 3-1.34 3-3V2zM15 20H6c-.55 0-1-.45-1-1v-1h10zm4-1c0 .55-.45 1-1 1s-1-.45-1-1v-3H8V5h11z"></path><path d="M9 7h6v2H9zM16 7h2v2h-2zM9 10h6v2H9zM16 10h2v2h-2z"></path></svg></div>
          <div>Tax Stamp Management</div>
        </div>
        <div class="sw-subdescription">
          Support regulated code issuance, production monitoring and compliance reporting workflows.
          <br><a class="sw-link" href="{{ $swLinks['taxstamp'] }}">Explore solution &rarr;</a>
        </div>
      </div>

      <div class="sw-eachcard">
        <div class="sw-subtitle">
          <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><path d="M19 8h-1V3H6v5H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3M8 5h8v3H8zm8 12v2H8v-4h8zm2-2v-2H6v2H4v-4c0-.55.45-1 1-1h14c.55 0 1 .45 1 1v4z"></path><circle cx="18" cy="11.5" r="1"></circle></svg></div>
          <div>CMYK Inkjet Printing</div>
        </div>
        <div class="sw-subdescription">
          Explore multicolour production printing and compatible application configurations.
          <br><a class="sw-link" href="{{ $swLinks['cmyk'] }}">Explore solution &rarr;</a>
        </div>
      </div>

      <div class="sw-eachcard">
        <div class="sw-subtitle">
          <div><svg aria-hidden="true" focusable="false" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><g fill-rule="evenodd"><path d="M20 3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2m0 16H4V5h16z"></path><path d="M19.41 10.42 17.99 9l-3.17 3.17-1.41-1.42L12 12.16 14.82 15zM5 7h5v2H5zM5 11h5v2H5zM5 15h5v2H5z"></path></g></svg></div>
          <div>Inspection and Finishing</div>
        </div>
        <div class="sw-subdescription">
          Explore vision inspection, slitting and related production-line options.
          <br><a class="sw-link" href="{{ $swLinks['inspection'] }}">Explore solution &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Typography: matches the system in index.blade.php --}}
<style>
  body:not(#_):not(#__):not(#___) #software-development .sw-subtitle > div:last-child {
    font-size:var(--ts-card,20px) !important;
    font-weight:700 !important;
    line-height:1.35 !important;
    color:var(--ts-heading,#14130f) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #software-development .sw-subdescription {
    font-size:var(--ts-text,15px) !important;
    font-weight:500 !important;
    line-height:1.8 !important;
    color:var(--ts-body,#5c5a52) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #software-development .sw-link {
    font-size:12px !important;
    font-weight:800 !important;
    letter-spacing:.06em !important;
    text-transform:uppercase !important;
    color:var(--ts-accent,#7a0d7d) !important;
  }
</style>