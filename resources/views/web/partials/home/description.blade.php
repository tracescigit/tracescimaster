{{-- resources/views/welcome-section.blade.php --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">

@verbatim
<style>
  .tsci-problem {
    --tsci-accent: #7a0d7d;
    /* change this one value to recolour eyebrow + icons */
    --tsci-accent-soft: rgba(122, 13, 125, 0.06);
    --tsci-heading: #14272b;
    --tsci-text: #4b5759;
    background-color: #fff;
    padding: 50px 20px 70px;
    font-family: "Roboto", Arial, sans-serif;
  }

  .tsci-problem * {
    box-sizing: border-box;
  }

  .tsci-wrap {
    max-width: 1152px;
    margin: 0 auto;
  }

  .tsci-eyebrow {
    margin: 0 0 14px;
    font-family: "Poppins", Arial, sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    color: var(--tsci-accent);
  }

  .tsci-heading {
    margin: 0;
    max-width: 700px;
    font-family: "Poppins", Arial, sans-serif;
    font-size: 38px;
    line-height: 1.1;
    font-weight: 600;
    letter-spacing: -1.4px;
    color: var(--tsci-heading);
  }

  .tsci-lead {
    margin: 22px 0 0;
    max-width: 660px;
    font-size: 17px;
    line-height: 1.62;
    color: var(--tsci-text);
  }

  .tsci-cards {
    margin-top: 42px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    align-items: stretch;
  }

  .tsci-card {
    display: flex;
    flex-direction: column;
    padding: 24px;
    background: #fff;
    border: 1px solid #e8eceb;
    border-radius: 26px;
  }

  .tsci-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e8eceb;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
    color: var(--tsci-accent);
    font-size: 22px;
  }

  .tsci-icon svg {
    width: 22px;
    height: 22px;
    fill: currentColor;
  }

  .tsci-card-title {
    margin: 22px 0 0;
    font-family: "Poppins", Arial, sans-serif;
    font-size: 17.5px;
    line-height: 1.37;
    font-weight: 500;
    letter-spacing: -0.2px;
    color: var(--tsci-heading);
  }

  .tsci-card-text {
    margin: 10px 0 28px;
    font-size: 14.5px;
    line-height: 1.62;
    color: var(--tsci-text);
  }

  .tsci-stat {
    margin-top: auto;
    padding: 18px 18px 16px;
    border-radius: 16px;
    background: var(--tsci-accent-soft);
  }

  .tsci-stat span {
    display: block;
    margin-top: 14px;
    font-size: 12px;
    font-style: italic;
    color: #6b7678;
  }

  @media (max-width: 991px) {
    .tsci-cards {
      grid-template-columns: 1fr;
    }

    .tsci-heading {
      font-size: 32px;
    }
  }

  @media (max-width: 575px) {
    .tsci-problem {
      padding: 40px 16px 50px;
    }

    .tsci-heading {
      font-size: 27px;
      letter-spacing: -1px;
    }

    .tsci-lead {
      font-size: 15.5px;
    }
  }
</style>
@endverbatim

<div class="tsci-problem">
  <div class="tsci-wrap">

    <div class="tsci-eyebrow">Hello, We Are Tracesci</div>

    <div class="main-title wow zoomIn">
      <div class="main-shadow-heading">
        <h2>One-Stop Solution for Printing, Inspection and <span>Traceability</span></h2>
      </div>
      <h2 class="tsci-heading">One-Stop Solution for Printing, Inspection and <span>Traceability</span></h2>
    </div>

    <p class="tsci-lead">
      From variable data printing, inspection solutions and marking &amp; coding to security software and
      end-to-end traceability, Tracesci brings every part of product identification under one roof.
      One partner, one connected system, built to meet complete track and trace requirements.
    </p>

    <div class="tsci-cards">

      {{-- CARD 1: PRINTERS --}}
      <div class="tsci-card">
        <div class="tsci-icon">
          <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
            <path d="M448 192V77.25c0-8.49-3.37-16.62-9.37-22.63L393.37 9.37c-6-6-14.14-9.37-22.63-9.37H96C78.33 0 64 14.33 64 32v160c-35.35 0-64 28.65-64 64v112c0 8.84 7.16 16 16 16h48v96c0 17.67 14.33 32 32 32h320c17.67 0 32-14.33 32-32v-96h48c8.84 0 16-7.16 16-16V256c0-35.35-28.65-64-64-64zm-64 256H128v-96h256v96zm0-224H128V64h192v48c0 8.84 7.16 16 16 16h48v96zm48 72c-13.25 0-24-10.75-24-24 0-13.26 10.75-24 24-24s24 10.74 24 24c0 13.25-10.75 24-24 24z" />
          </svg>
        </div>
        <h3 class="tsci-card-title">Industrial Printers Built for Your Production Line</h3>
        <ul class="tsci-list tsci-points">
          <li>Prints unique serial numbers, QR codes, barcodes and product information</li>
          <li>High-speed variable data and multicolour inkjet systems</li>
          <li>Prints directly onto labels, cartons and packaging</li>
          <li>Runs at full line speed with consistent, scannable quality</li>
          <li>Connects to line controls, so every printed code is the assigned one</li>
        </ul>
        <div class="tsci-stat">
          <p>Integrated Variable Data & Multicolour Inkjet Printing</p>
        </div>
      </div>


      {{-- CARD 2: QR CODE INSPECTION --}}
      <div class="tsci-card">
        <div class="tsci-icon">
          <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M48 48h160v160H48zM72 72v112h112V72zM96 96h64v64H96zM304 48h160v160H304zM328 72v112h112V72zM352 96h64v64h-64zM48 304h160v160H48zM72 328v112h112V328zM96 352h64v64H96zM304 304h64v64h-64zM400 304h64v64h-64zM352 352h64v64h-64zM304 400h64v64h-64zM400 400h64v64h-64zM16 240h480v32H16z" />
          </svg>
        </div>
        <h3 class="tsci-card-title">Precision Inspection for Every QR Code</h3>
        <ul class="tsci-list tsci-points">
          <li>Checks every code as it is printed</li>
          <li>Automated vision inspection, code verification and digital slitting</li>
          <li>Catches defects and code errors early</li>
          <li>Only accurate, scannable output reaches your customers</li>
          <li>Protects your brand and builds lasting customer trust</li>
          <li>Keeps manufacturing operations running with confidence</li>
        </ul>
        <div class="tsci-stat">
          <p>Accurate codes, consistent quality, on every batch</p>
        </div>
      </div>

      {{-- CARD 3: SOFTWARE --}}
      <div class="tsci-card">
        <div class="tsci-icon">
          <svg viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 96C0 60.7 28.7 32 64 32H512c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM128 160c-8.8 0-16 7.2-16 16s7.2 16 16 16H448c8.8 0 16-7.2 16-16s-7.2-16-16-16H128zm-16 80c0 8.8 7.2 16 16 16H320c8.8 0 16-7.2 16-16s-7.2-16-16-16H128c-8.8 0-16 7.2-16 16zm16 64c-8.8 0-16 7.2-16 16s7.2 16 16 16H400c8.8 0 16-7.2 16-16s-7.2-16-16-16H128z" />
          </svg>
        </div>
        <h3 class="tsci-card-title">Traceability Solution That Gives Every Unit an Identity</h3>
        <ul class="tsci-list tsci-points">
          <li>Generates unique codes</li>
          <li>Manages the unit, case and pallet hierarchy</li>
          <li>Verifies authenticity every time a code is scanned</li>
          <li>Flags suspicious scans for investigation</li>
          <li>Records production, packaging, warehouse and distribution events</li>
          <li>Keeps one searchable record of where each product has been</li>
        </ul>
          <div class="tsci-stat">
            <p>Unified Platform for Serialization, Aggregation, Authentication & Analytics</p>
          </div>
      </div>



    </div>
  </div>
</div>

{{-- Typography: matches the system in index.blade.php --}}
<style>
  body:not(#_):not(#__):not(#___) .tsci-problem .tsci-eyebrow {
    font-size:13px !important;
    font-weight:700 !important;
    letter-spacing:.16em !important;
    text-transform:uppercase !important;
    font-style:normal !important;
    color:var(--ts-accent,#7a0d7d) !important;
  }

  body:not(#_):not(#__):not(#___) .tsci-problem .tsci-heading {
    font-size:28px !important;
    font-weight:800 !important;
    line-height:1.25 !important;
    color:var(--ts-heading,#14130f) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) .tsci-problem .tsci-lead {
    font-size:var(--ts-sub,17px) !important;
    font-weight:500 !important;
    line-height:1.7 !important;
    color:var(--ts-body,#5c5a52) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) .tsci-problem .tsci-card-title {
    font-size:var(--ts-card,20px) !important;
    font-weight:700 !important;
    line-height:1.35 !important;
    color:var(--ts-heading,#14130f) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) .tsci-problem .tsci-list li,
  body:not(#_):not(#__):not(#___) .tsci-problem .tsci-stat p {
    font-size:var(--ts-text,15px) !important;
    font-weight:500 !important;
    line-height:1.8 !important;
    color:var(--ts-body,#5c5a52) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) .tsci-problem .tsci-stat span {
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

{{-- Centre alignment and bullet lists --}}
<style>
  .tsci-problem .tsci-eyebrow,
  .tsci-problem .main-title,
  .tsci-problem .tsci-lead,
  .tsci-problem .tsci-card-title {
    text-align: center;
  }

  .tsci-problem .tsci-heading,
  .tsci-problem .tsci-lead {
    max-width: 100%;
    margin-left: auto;
    margin-right: auto;
  }

  .tsci-problem .tsci-lead {
    margin-top: 16px;
  }

  .tsci-problem .tsci-icon {
    margin: 0 auto;
  }

  .tsci-problem .tsci-list {
    list-style: none;
    margin: 0;
    padding: 0;
    text-align: left;
  }

  .tsci-problem .tsci-points {
    margin: 14px 0 24px;
  }

  .tsci-problem .tsci-list li {
    position: relative;
    margin: 0 0 6px;
    padding-left: 18px;
  }

  .tsci-problem .tsci-list li::before {
    content: "";
    position: absolute;
    left: 0;
    top: .7em;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #7a0d7d;
  }
</style>

{{-- No gap between the eyebrow and the title; shadow text sits behind the title --}}
<style>
  .tsci-problem .tsci-eyebrow {
    margin: 0 0 4px;
  }

  .tsci-problem .main-title {
    position: relative;
    margin-top: 0 !important;
    padding-top: 0 !important;
  }

  .tsci-problem .main-shadow-heading {
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    margin: 0 !important;
    padding: 0 !important;
    z-index: 0;
    pointer-events: none;
  }

  .tsci-problem .main-shadow-heading h2 {
    margin: 0 !important;
    padding: 0 !important;
    line-height: 1 !important;
  }

  .tsci-problem .tsci-heading {
    position: relative;
    z-index: 1;
    margin-top: 0 !important;
    padding-top: 0 !important;
  }
</style>