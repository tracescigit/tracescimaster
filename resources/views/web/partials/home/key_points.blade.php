{{-- resources/views/integration-section.blade.php (single-file version) --}}
@php
    $total  = 5;
    $spread = [0, 60, 87.5];
    $active = 0;

    $cards = [
        [
            'logo'   => '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M448 192V77.25c0-8.49-3.37-16.62-9.37-22.63L393.37 9.37c-6-6-14.14-9.37-22.63-9.37H96C78.33 0 64 14.33 64 32v160c-35.35 0-64 28.65-64 64v112c0 8.84 7.16 16 16 16h48v96c0 17.67 14.33 32 32 32h320c17.67 0 32-14.33 32-32v-96h48c8.84 0 16-7.16 16-16V256c0-35.35-28.65-64-64-64zm-64 256H128v-96h256v96zm0-224H128V64h192v48c0 8.84 7.16 16 16 16h48v96zm48 72c-13.25 0-24-10.75-24-24 0-13.26 10.75-24 24-24s24 10.74 24 24c0 13.25-10.75 24-24 24z"></path></svg>',
            'title'  => 'Variable Data Printing',
            'text'   => 'Print unique serial numbers, QR codes, barcodes and variable product information directly onto labels and packaging through integrated production workflows.',
            'points' => ['High-Speed Variable Data Printing', 'QR Code and Barcode Printing', 'Unique Serial Number Printing', 'Packaging Line Integration'],
        ],
        [
            'logo'   => '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><path fill-rule="evenodd" d="M20 3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2M10 17H5v-2h5zm0-4H5v-2h5zm0-4H5V7h5zm4.82 6L12 12.16l1.41-1.41 1.41 1.42L17.99 9l1.42 1.42z"></path></svg>',
            'title'  => 'Automated Inspection and Verification',
            'text'   => 'Ensure every printed code meets quality and readability requirements through automated inspection and verification systems.',
            'points' => ['Print Quality Inspection', 'Code Readability Verification', 'Automated Error Detection', 'Real-Time Production Inspection'],
        ],
        [
            'logo'   => '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 640 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M497.941 225.941L286.059 14.059A48 48 0 0 0 252.118 0H48C21.49 0 0 21.49 0 48v204.118a48 48 0 0 0 14.059 33.941l211.882 211.882c18.744 18.745 49.136 18.746 67.882 0l204.118-204.118c18.745-18.745 18.745-49.137 0-67.882zM112 160c-26.51 0-48-21.49-48-48s21.49-48 48-48 48 21.49 48 48-21.49 48-48 48zm513.941 133.823L421.823 497.941c-18.745 18.745-49.137 18.745-67.882 0l-.36-.36L527.64 323.522c16.999-16.999 26.36-39.6 26.36-63.64s-9.362-46.641-26.36-63.64L331.397 0h48.721a48 48 0 0 1 33.941 14.059l211.882 211.882c18.745 18.745 18.745 49.137 0 67.882z"></path></svg>',
            'title'  => 'Smart Labeling and Production Integration',
            'text'   => 'Connect printing and labeling operations with manufacturing workflows to ensure accurate product identification throughout the production process.',
            'points' => ['Automated Label Application', 'Product-Level Code Assignment', 'Production Line Integration', 'Printing and Packaging Synchronization'],
        ],
        [
            'logo'   => '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><path d="M12 1 3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5zm-2 16-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9z"></path></svg>',
            'title'  => 'Product Authentication and Brand Protection',
            'text'   => 'Help businesses protect their products against counterfeiting through unique digital identities, product verification and suspicious scan monitoring.',
            'points' => ['Unique Product Authentication', 'Anti-Counterfeiting Solutions', 'Suspicious Scan Detection', 'Product Verification History'],
        ],
        [
            'logo'   => '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 640 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M624 352h-16V243.9c0-12.7-5.1-24.9-14.1-33.9L494 110.1c-9-9-21.2-14.1-33.9-14.1H416V48c0-26.5-21.5-48-48-48H48C21.5 0 0 21.5 0 48v320c0 26.5 21.5 48 48 48h16c0 53 43 96 96 96s96-43 96-96h128c0 53 43 96 96 96s96-43 96-96h48c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16zM160 464c-26.5 0-48-21.5-48-48s21.5-48 48-48 48 21.5 48 48-21.5 48-48 48zm320 0c-26.5 0-48-21.5-48-48s21.5-48 48-48 48 21.5 48 48-21.5 48-48 48zm80-208H416V144h44.1l99.9 99.9V256z"></path></svg>',
            'title'  => 'Supply Chain Traceability',
            'text'   => 'Track products throughout their journey by connecting manufacturing, packaging, warehousing and distribution events through a centralized platform.',
            'points' => ['Batch and Shipment Tracking', 'Product-to-Pallet Aggregation', 'Real-Time Product Movement Tracking', 'End-to-End Supply Chain Visibility'],
        ],
    ];

    $headerIcon = '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M88.57,35A8,8,0,0,1,103.43,29l8,20A8,8,0,0,1,96.57,55ZM29,103.43l20,8A8,8,0,1,0,55,96.57l-20-8A8,8,0,0,0,29,103.43ZM227,152.57l-20-8A8,8,0,1,0,201,159.43l20,8A8,8,0,0,0,227,152.57ZM159.43,201A8,8,0,0,0,144.57,207l8,20A8,8,0,1,0,167.43,221ZM237.91,18.52a8,8,0,0,0-11.5-.18L174,70.75l-5.38-5.38a32,32,0,0,0-45.28,0L106.14,82.54a4,4,0,0,0,0,5.66l61.7,61.66a4,4,0,0,0,5.66,0l16.74-16.74a32.76,32.76,0,0,0,9.81-22.52,31.82,31.82,0,0,0-9.37-23.17l-5.38-5.37,52.2-52.17A8.22,8.22,0,0,0,237.91,18.52ZM85.64,90.34a8,8,0,0,0-11.49.18,8.22,8.22,0,0,0,.41,11.37L80.67,108,65.34,123.31A31.82,31.82,0,0,0,56,146.47,32.75,32.75,0,0,0,65.77,169l5,4.94L18.49,226.13a8.21,8.21,0,0,0-.61,11.1,8,8,0,0,0,11.72.43L82,185.25l5.37,5.38a32.1,32.1,0,0,0,45.29,0L148,175.31l6.34,6.35a8,8,0,0,0,11.32-11.32Z"></path></svg>';
@endphp

@verbatim
<style>
.integ-main{
width: 100%;
min-height: 90vh;
min-height: 90dvh;
background-color: #fff;
color: #101010;
display: flex;
flex-direction: column;
padding: 0px 140px 35px 140px;
box-sizing: border-box;
overflow-x: hidden;
}
.integ-title{
color: #85B9E0;
font-size: 20px;
font-weight: 600;
letter-spacing: 1px;
display: flex;
flex-direction: row;
gap: 15px;
align-items: center;
}
.integ-logo1{
font-size: 25px;
font-weight: 700;
}
.integ-section{
margin-top: 20px;
align-items: stretch;
justify-content: space-between;
gap: 50px;
}
.integ-contentsection{
flex: 1;
}
.integ-tagline{
font-size: 22px;
line-height: 1.5;
}
/* ---------- Carousel ---------- */
.integ-crousal{
margin-top: 70px;
display: flex;
flex-direction: column;
align-items: center;
}
.integ-stage{
position: relative;
width: 100%;
height: clamp(320px, 28vw, 460px);
}
.integ-card{
position: absolute;
top: 0;
left: 50%;
width: 40%;
height: 100%;
border-radius: 30px;
border: 1px solid rgba(0, 0, 0, 0.06);
background: #fff;
box-shadow: 0 20px 45px rgba(0, 0, 0, 0.18);
cursor: pointer;
/* outer cards stay white, only smaller */
transform:
translateX(calc(-50% + var(--x)))
scale(calc(1 - var(--abs) * 0.14));
transition:
transform 0.5s ease;
display: flex;
flex-direction: column;
padding: 36px;
box-sizing: border-box;
}

.integ-cardTitle{
margin: 0 0 10px;
font-size: 26px;
font-weight: 600;
color: #101010;
display: flex;
flex-direction: row; /* logo on the left, title on the right */
align-items: center;
gap: 12px;
}
.integ-cardLogo{
display: flex;
align-items: center;
justify-content: center;
flex-shrink: 0;
font-size: 32px;
color: #7a0d7d;
font-weight: 700;
}
.integ-cardText{
padding: 0px 40px;
font-size: 16px;
line-height: 1.6;
color: rgba(0, 0, 0, 0.7);
}
.integ-cardActive{
cursor: default;
}
.integ-pointersection{
margin-top: 10px;
padding: 0 40px
}
.integ-pointer{
margin-top: 10px;
background: #f3f7fb;
border: 1px solid rgba(0, 0, 0, 0.08);
color: #101010;
backdrop-filter: blur(6px);
padding: 10px 20px;
width: 350px;
border-radius: 10px;
font-weight: 600;
box-shadow:
0 6px 16px rgba(0, 0, 0, 0.10), /* soft drop shadow */
inset 0 1px 0 rgba(255, 255, 255, 0.60);
}
/* ---------- Inactive cards: logo + title only ---------- */
.integ-card:not(.integ-cardActive){
align-items: center;
justify-content: center;
text-align: center;
}
.integ-card:not(.integ-cardActive) .integ-cardText,
.integ-card:not(.integ-cardActive) .integ-pointersection{
display: none;
}
.integ-card:not(.integ-cardActive) .integ-cardTitle{
flex-direction: column; /* logo on top, title below */
gap: 20px;
margin: 0;
font-size: 24px;
}
.integ-card:not(.integ-cardActive) .integ-cardLogo{
font-size: 90px; /* enlarged logo */
}
/* BACKGROUND GRAPHICS: a small printing line on the side cards only; it fades out when a card comes to the centre */
.integ-card::before,
.integ-card::after{
content: "";
position: absolute;
z-index: -1; /* behind the logo and title */
pointer-events: none;
opacity: 0;
transition: opacity 0.5s ease;
}
.integ-card::before{ /* left: paper roll and print head; right: barcode labels and finished roll; line: the paper */
inset: 0 16px 16px;
background:
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='190' height='100' viewBox='0 0 190 100'%3E%3Cg fill='none' stroke='%237a0d7d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='36' cy='50' r='34'/%3E%3Ccircle cx='36' cy='50' r='26'/%3E%3Ccircle cx='36' cy='50' r='18'/%3E%3Ccircle cx='36' cy='50' r='7' fill='%237a0d7d' stroke='none'/%3E%3Cpath d='M36 84H190'/%3E%3Ccircle cx='92' cy='91' r='6'/%3E%3Ccircle cx='160' cy='91' r='6'/%3E%3Crect x='104' y='12' width='44' height='32' rx='5'/%3E%3Cpath d='M112 22h28M112 44l5 9h18l5-9'/%3E%3Cg fill='%237a0d7d' stroke='none'%3E%3Ccircle cx='119' cy='62' r='2'/%3E%3Ccircle cx='119' cy='72' r='2'/%3E%3Ccircle cx='126' cy='62' r='2'/%3E%3Ccircle cx='126' cy='72' r='2'/%3E%3Ccircle cx='133' cy='62' r='2'/%3E%3Ccircle cx='133' cy='72' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") left bottom no-repeat,
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='190' height='100' viewBox='0 0 190 100'%3E%3Cg fill='none' stroke='%237a0d7d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='154' cy='50' r='34'/%3E%3Ccircle cx='154' cy='50' r='26'/%3E%3Ccircle cx='154' cy='50' r='18'/%3E%3Ccircle cx='154' cy='50' r='7' fill='%237a0d7d' stroke='none'/%3E%3Cpath d='M0 84H154'/%3E%3Ccircle cx='30' cy='91' r='6'/%3E%3Ccircle cx='98' cy='91' r='6'/%3E%3Crect x='12' y='42' width='36' height='34' rx='3'/%3E%3Cg fill='%237a0d7d' stroke='none'%3E%3Crect x='18' y='49' width='3' height='20'/%3E%3Crect x='23' y='49' width='1.5' height='20'/%3E%3Crect x='27' y='49' width='3' height='20'/%3E%3Crect x='32' y='49' width='1.5' height='20'/%3E%3Crect x='36' y='49' width='1.5' height='20'/%3E%3Crect x='40' y='49' width='3' height='20'/%3E%3C/g%3E%3Crect x='62' y='42' width='36' height='34' rx='3'/%3E%3Cg fill='%237a0d7d' stroke='none'%3E%3Crect x='68' y='49' width='3' height='20'/%3E%3Crect x='73' y='49' width='1.5' height='20'/%3E%3Crect x='77' y='49' width='3' height='20'/%3E%3Crect x='82' y='49' width='1.5' height='20'/%3E%3Crect x='86' y='49' width='1.5' height='20'/%3E%3Crect x='90' y='49' width='3' height='20'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") right bottom no-repeat,
linear-gradient(#7a0d7d, #7a0d7d) center bottom 15px / calc(100% - 378px) 2px no-repeat;
}
.integ-card::after{ /* print registration marks in the top corners */
inset: 22px;
background:
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3E%3Cg fill='none' stroke='%237a0d7d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='15' cy='15' r='8'/%3E%3Cpath d='M15 1v28M1 15h28'/%3E%3C/g%3E%3C/svg%3E") left top no-repeat,
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3E%3Cg fill='none' stroke='%237a0d7d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='15' cy='15' r='8'/%3E%3Cpath d='M15 1v28M1 15h28'/%3E%3C/g%3E%3C/svg%3E") right top no-repeat;
}
.integ-card:not(.integ-cardActive)::before,
.integ-card:not(.integ-cardActive)::after{ opacity: 0.3; } /* GRAPHICS STRENGTH: higher = darker */
@media (max-width: 1330px){ /* narrower cards: the drawing gets smaller to fit */
.integ-card::before{ background-size: 50% auto, 50% auto, 0 0; }
}
@media (max-width: 700px){
.integ-card::after{ display: none; }
}
/* active card's text fades in when the card comes to the centre */
.integ-cardActive .integ-cardText,
.integ-cardActive .integ-pointersection{
animation: integFadeIn 0.5s ease;
}
@keyframes integFadeIn{
from { opacity: 0; transform: translateY(8px); }
to { opacity: 1; transform: translateY(0); }
}
/* ---------- Controls ---------- */
.integ-controls{
display: flex;
gap: 16px;
margin-top: 40px;
}
.integ-arrow{
width: 56px;
height: 56px;
border-radius: 50%;
border: 1px solid rgba(0, 0, 0, 0.06);
background: #fff;
box-shadow: 0 6px 16px rgba(0, 0, 0, 0.18);
color: #101010;
font-size: 22px;
cursor: pointer;
display: flex;
align-items: center;
justify-content: center;
transition: transform 0.2s ease, background 0.2s ease;
}
.integ-arrow:hover{
transform: scale(1.08);
background: #85B9E0;
}
/* ---------- TABLETS AND PHONES: one full card at a time; the card grows with its text ---------- */
@media (max-width: 1100px){
.integ-main{
min-height: 0;
padding: 20px 40px 80px 40px;
}
.integ-stage{
display: grid; /* all cards share one space, so the height always fits the longest text */
justify-items: center;
height: auto;
}
.integ-card{
grid-area: 1 / 1;
position: relative;
left: auto;
width: 100%;
max-width: 620px; /* CARD WIDTH on tablets */
height: auto;
transform:
translateX(calc(var(--x) * 0.3)) /* how far the side cards look out */
scale(calc(1 - var(--abs) * 0.08));
}
.integ-cardText,
.integ-pointersection{
padding: 0;
}
.integ-pointer{
width: 100%;
box-sizing: border-box;
margin: 10px 0 0;
}
/* side cards: same layout as the open card, with the text hidden */
.integ-card:not(.integ-cardActive){
align-items: stretch;
justify-content: flex-start;
text-align: left;
}
.integ-card:not(.integ-cardActive) .integ-cardTitle{
flex-direction: row;
gap: 12px;
margin: 0 0 10px;
visibility: hidden;
}
.integ-card:not(.integ-cardActive) .integ-cardLogo{
font-size: 32px;
}
.integ-card:not(.integ-cardActive) .integ-cardText,
.integ-card:not(.integ-cardActive) .integ-pointersection{
display: block;
visibility: hidden;
}
}
@media (max-width: 767px){
.integ-main{
padding: 0 30px 50px 30px;
}
.integ-crousal{
margin-top: 40px;
}
.integ-card{
padding: 24px 20px;
border-radius: 20px;
transform:
translateX(calc(var(--x) * 0.12))
scale(calc(1 - var(--abs) * 0.06));
}
.integ-card:not(.integ-cardActive){
box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); /* softer, because the cards sit close together */
}
.integ-cardActive{
box-shadow: 0 10px 24px rgba(0, 0, 0, 0.14);
}
.integ-card::before,
.integ-card::after{
display: none; /* only a thin edge of the side cards shows, so no drawing on phones */
}
.integ-controls{
margin-top: 30px;
}
.integ-arrow{
width: 48px;
height: 48px;
}
}
</style>
@endverbatim

<div class="integ-main" id="custom-software-integration">
    {{--
    <div class="integ-title">
        <div class="integ-logo1">{!! $headerIcon !!}</div>
        <div>ONE CONNECTED PLATFORM FOR YOUR BUSINESS</div>
    </div>

    <div class="integ-section">
        <div class="integ-contentsection">
            <div class="integ-tagline">
                We connect your CRM, ERP, payment systems and third-party tools
                into one seamless platform. Our integration experts remove manual
                data entry, keep your systems in sync in real time and make your
                software work together the way your business does.
            </div>
        </div>
    </div>
    --}}

    <div class="integ-crousal">
        <div class="integ-stage" data-total="{{ $total }}" data-spread='@json($spread)'>
            @foreach ($cards as $i => $card)
                @php
                    $offset = (($i - $active + 2 + $total) % $total) - 2;
                    $abs    = abs($offset);
                    $x      = ($offset <=> 0) * $spread[$abs];
                @endphp
                <div class="integ-card {{ $offset === 0 ? 'integ-cardActive' : '' }}"
                     data-index="{{ $i }}"
                     style="--x: {{ $x }}%; --abs: {{ $abs }}; z-index: {{ 10 - $abs }};">
                    <div class="integ-cardTitle">
                        <span class="integ-cardLogo">{!! $card['logo'] !!}</span>
                        <span>{{ $card['title'] }}</span>
                    </div>
                    <p class="integ-cardText">{{ $card['text'] }}</p>
                    <div class="integ-pointersection">
                        @foreach ($card['points'] as $point)
                            <p class="integ-pointer">{{ $point }}</p>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="integ-controls">
            <button type="button" class="integ-arrow" id="integ-prev" aria-label="Previous">&larr;</button>
            <button type="button" class="integ-arrow" id="integ-next" aria-label="Next">&rarr;</button>
        </div>
    </div>
</div>

@verbatim
<script>
document.addEventListener("DOMContentLoaded", function () {
  var stage = document.querySelector(".integ-stage");
  if (!stage) return;

  var TOTAL = parseInt(stage.dataset.total, 10);
  var SPREAD = JSON.parse(stage.dataset.spread);
  var cards = stage.querySelectorAll(".integ-card");
  var active = 0;

  function render() {
    cards.forEach(function (card, i) {
      // offset from the active card, wrapped to -2..2
      var offset = ((i - active + 2 + TOTAL) % TOTAL) - 2;
      var abs = Math.abs(offset);
      var x = Math.sign(offset) * SPREAD[abs];
      var wasActive = card.classList.contains("integ-cardActive");
      var isActive = offset === 0;

      card.style.setProperty("--x", x + "%");
      card.style.setProperty("--abs", abs);
      card.style.zIndex = 10 - abs;
      card.classList.toggle("integ-cardActive", isActive);

      // re-trigger the fade-in animation when a card becomes active
      if (isActive && !wasActive) {
        card.querySelectorAll(".integ-cardText, .integ-pointersection").forEach(function (el) {
          el.style.animation = "none";
          void el.offsetWidth;
          el.style.animation = "";
        });
      }
    });
  }

  var AUTO_DELAY = 4000; // ms between automatic slides
  var hovering = false;
  var timer = null;

  function startAuto() {
    stopAuto();
    if (hovering) return; // stay paused while a card is hovered
    timer = setInterval(function () { active = (active + 1) % TOTAL; render(); }, AUTO_DELAY);
  }
  function stopAuto() {
    if (timer) { clearInterval(timer); timer = null; }
  }

  // manual controls: act, then restart the 2s timer so it doesn't jump right after a click
  function next() { active = (active + 1) % TOTAL; render(); startAuto(); }
  function prev() { active = (active - 1 + TOTAL) % TOTAL; render(); startAuto(); }

  cards.forEach(function (card, i) {
    card.addEventListener("click", function () { active = i; render(); startAuto(); });
  });
  // pause while hovering a card, resume when the pointer leaves
  cards.forEach(function (card) {
    card.addEventListener("mouseenter", function () { hovering = true; stopAuto(); });
    card.addEventListener("mouseleave", function () { hovering = false; startAuto(); });
  });
  document.getElementById("integ-next").addEventListener("click", next);
  document.getElementById("integ-prev").addEventListener("click", prev);

  startAuto();
});
</script>
@endverbatim

{{-- Typography: matches the system in index.blade.php --}}
<style>
  body:not(#_):not(#__):not(#___) #custom-software-integration .integ-cardTitle,
  body:not(#_):not(#__):not(#___) #custom-software-integration .integ-cardTitle span:not(.integ-cardLogo) {
    font-size:var(--ts-card,20px) !important;
    font-weight:700 !important;
    line-height:1.35 !important;
    color:var(--ts-heading,#14130f) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #custom-software-integration .integ-cardText {
    font-size:var(--ts-text,15px) !important;
    font-weight:500 !important;
    line-height:1.8 !important;
    color:var(--ts-body,#5c5a52) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #custom-software-integration .integ-pointer {
    font-size:13px !important;
    font-weight:500 !important;
    line-height:1.5 !important;
    color:var(--ts-heading,#14130f) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }
</style>