{{-- resources/views/welcome-section.blade.php --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Roboto:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">

@verbatim
<style>
.tsci-problem{
  --tsci-accent: #7a0d7d;          /* change this one value to recolour eyebrow + icons */
  --tsci-accent-soft: rgba(122, 13, 125, 0.06);
  --tsci-heading: #14272b;
  --tsci-text: #4b5759;
  background-color: #fff;
  padding: 50px 20px 70px;
  font-family: "Roboto", Arial, sans-serif;
}
.tsci-problem *{ box-sizing: border-box; }
.tsci-wrap{ max-width: 1152px; margin: 0 auto; }

.tsci-eyebrow{
  margin: 0 0 14px;
  font-family: "Poppins", Arial, sans-serif;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.6px;
  text-transform: uppercase;
  color: var(--tsci-accent);
}
.tsci-heading{
  margin: 0;
  max-width: 700px;
  font-family: "Poppins", Arial, sans-serif;
  font-size: 38px;
  line-height: 1.1;
  font-weight: 600;
  letter-spacing: -1.4px;
  color: var(--tsci-heading);
}
.tsci-lead{
  margin: 22px 0 0;
  max-width: 660px;
  font-size: 17px;
  line-height: 1.62;
  color: var(--tsci-text);
}

.tsci-cards{
  margin-top: 42px;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  align-items: stretch;
}
.tsci-card{
  display: flex;
  flex-direction: column;
  padding: 24px;
  background: #fff;
  border: 1px solid #e8eceb;
  border-radius: 26px;
}
.tsci-icon{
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
.tsci-icon svg{ width: 22px; height: 22px; fill: currentColor; }
.tsci-card-title{
  margin: 22px 0 0;
  font-family: "Poppins", Arial, sans-serif;
  font-size: 17.5px;
  line-height: 1.37;
  font-weight: 500;
  letter-spacing: -0.2px;
  color: var(--tsci-heading);
}
.tsci-card-text{
  margin: 10px 0 28px;
  font-size: 14.5px;
  line-height: 1.62;
  color: var(--tsci-text);
}
.tsci-stat{
  margin-top: auto;
  padding: 18px 18px 16px;
  border-radius: 16px;
  background: var(--tsci-accent-soft);
}
.tsci-stat p{
  margin: 0;
  font-size: 13.5px;
  line-height: 1.55;
  color: #1f2f33;
}
.tsci-stat span{
  display: block;
  margin-top: 14px;
  font-size: 12px;
  font-style: italic;
  color: #6b7678;
}

@media (max-width: 991px){
  .tsci-cards{ grid-template-columns: 1fr; }
  .tsci-heading{ font-size: 32px; }
}
@media (max-width: 575px){
  .tsci-problem{ padding: 40px 16px 50px; }
  .tsci-heading{ font-size: 27px; letter-spacing: -1px; }
  .tsci-lead{ font-size: 15.5px; }
}
</style>
@endverbatim

<div class="tsci-problem">
  <div class="tsci-wrap">

    <div class="tsci-eyebrow">Hello, We Are Tracesci</div>
    <h2 class="tsci-heading">One partner for your printers, software and government platforms</h2>
    <p class="tsci-lead">
      Printing a code is only the first step. To protect your products and stay compliant, that code has to be
      printed right on the line, managed in software, and reported to the platforms regulators rely on.
      Tracesci brings all three together, from printing to traceability.
    </p>

    <div class="tsci-cards">

      {{-- CARD 1: PRINTERS --}}
      <div class="tsci-card">
        <div class="tsci-icon">
          <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M448 192V77.25c0-8.49-3.37-16.62-9.37-22.63L393.37 9.37c-6-6-14.14-9.37-22.63-9.37H96C78.33 0 64 14.33 64 32v160c-35.35 0-64 28.65-64 64v112c0 8.84 7.16 16 16 16h48v96c0 17.67 14.33 32 32 32h320c17.67 0 32-14.33 32-32v-96h48c8.84 0 16-7.16 16-16V256c0-35.35-28.65-64-64-64zm-64 256H128v-96h256v96zm0-224H128V64h192v48c0 8.84 7.16 16 16 16h48v96zm48 72c-13.25 0-24-10.75-24-24 0-13.26 10.75-24 24-24s24 10.74 24 24c0 13.25-10.75 24-24 24z"/></svg>
        </div>
        <h3 class="tsci-card-title">Industrial printers built for your production line</h3>
        <p class="tsci-card-text">
          High-speed variable data and multicolour inkjet systems print unique serial numbers, QR codes,
          barcodes and product information directly onto labels, cartons and packaging. They run at full line
          speed with consistent, scannable quality, and connect to your line controls so every code printed is
          the code that was assigned.
        </p>
        <div class="tsci-stat">
          <p>Variable data and multicolour inkjet printing, integrated with your packaging line</p>
          <span>— Printing systems</span>
        </div>
      </div>

      {{-- CARD 2: SOFTWARE --}}
      <div class="tsci-card">
        <div class="tsci-icon">
          <svg viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg"><path d="M0 96C0 60.7 28.7 32 64 32H512c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM128 160c-8.8 0-16 7.2-16 16s7.2 16 16 16H448c8.8 0 16-7.2 16-16s-7.2-16-16-16H128zm-16 80c0 8.8 7.2 16 16 16H320c8.8 0 16-7.2 16-16s-7.2-16-16-16H128c-8.8 0-16 7.2-16 16zm16 64c-8.8 0-16 7.2-16 16s7.2 16 16 16H400c8.8 0 16-7.2 16-16s-7.2-16-16-16H128z"/></svg>
        </div>
        <h3 class="tsci-card-title">Traceability software that gives every unit an identity</h3>
        <p class="tsci-card-text">
          Generate unique codes, manage the unit, case and pallet hierarchy, and verify authenticity every time
          a code is scanned. Suspicious scans are flagged for investigation, while production, packaging,
          warehouse and distribution events flow into one searchable record of where each product has been.
        </p>
        <div class="tsci-stat">
          <p>Serialization, aggregation, authentication and scan analytics on a single platform</p>
          <span>— Traceability software</span>
        </div>
      </div>

      {{-- CARD 3: GOVERNMENT PLATFORMS --}}
      <div class="tsci-card">
        <div class="tsci-icon">
          <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M243.4 2.6l-224 96c-14 6-21.8 21-18.7 35.8S16.8 160 32 160v8c0 13.3 10.7 24 24 24H456c13.3 0 24-10.7 24-24v-8c15.2 0 28.3-10.7 31.3-25.6s-4.8-29.9-18.7-35.8l-224-96c-8-3.4-17.2-3.4-25.2 0zM128 224H64V420.3c-.6 .3-1.2 .7-1.8 1.1l-48 32c-11.7 7.8-17 22.4-12.9 35.9S17.9 512 32 512H480c14.1 0 26.5-9.2 30.6-22.7s-1.1-28.1-12.9-35.9l-48-32c-.6-.4-1.2-.7-1.8-1.1V224H384V416H344V224H280V416H232V224H168V416H128V224zm128-96a32 32 0 1 1 0-64 32 32 0 1 1 0 64z"/></svg>
        </div>
        <h3 class="tsci-card-title">Connected to government and regulatory platforms</h3>
        <p class="tsci-card-text">
          Where regulations require product codes or movement data to be reported, we connect your production
          and dispatch records to the relevant government portals. Data is formatted, uploaded and reconciled
          for you, so what you report matches what actually left your line, with a clear audit trail behind it.
        </p>
        <div class="tsci-stat">
          <p>Authorised product and movement data reported to the platforms your market requires</p>
          <span>— Government platforms</span>
        </div>
      </div>

    </div>
  </div>
</div>