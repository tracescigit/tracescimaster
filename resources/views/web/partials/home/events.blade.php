{{-- resources/views/events-scroll-section.blade.php --}}
@if($events->count() > 0)

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

@verbatim
<style>
/* ===== Pinned scroll-driven events section ===== */
.evp{ position: relative; width: 100%; background: #fff; }
.evp-pin{ position: relative; width: 100%; }            /* height is set inline: N x 100vh */
.evp-stage{
  position: sticky; top: 0;
  height: 100vh; height: 100svh;
  overflow: hidden;
  display: flex; align-items: center; justify-content: center;
  background: #ece6da;
}
/* frozen, blurred background that changes with the active event */
.evp-bg{ position: absolute; inset: 0; }
.evp-bg i{
  position: absolute; inset: -30px;
  background-size: cover; background-position: center;
  filter: blur(22px) saturate(.8);
  opacity: 0; transition: opacity .8s ease;
}
.evp-bg i.is-active{ opacity: 1; }
.evp-bg:after{ content:""; position:absolute; inset:0; background: rgba(240,234,222,.55); }

/* cards */
.evp-cards{ position: relative; width: min(960px, 92vw); height: clamp(340px, 54vh, 430px); }
.evp-card{
  position: absolute; inset: 0;
  display: grid; grid-template-columns: 1.05fr 1fr;
  background: #f4efe4;
  box-shadow: 0 25px 60px rgba(40,35,25,.28);
  opacity: 0; pointer-events: none;
  transform: translateY(70px) scale(.96);
  transition: opacity .7s ease, transform .8s cubic-bezier(.2,.7,.2,1);
  font-family: "Lato", Arial, sans-serif;
  color: #3a3935;
}
.evp-card.is-active{ opacity: 1; pointer-events: auto; transform: none; }
.evp-card.is-past{ opacity: 0; transform: translateY(-70px) scale(.96); }

/* image side */
.evp-media{ position: relative; overflow: hidden; background: #cfc8b8; }
.evp-media img{
  width: 100%; height: 100%; object-fit: cover; display: block;
  transform: scale(1.22); filter: grayscale(.25) sepia(.12);
  transition: transform 1.4s cubic-bezier(.2,.7,.2,1);
}
.evp-card.is-active .evp-media img{ transform: scale(1); }
.evp-media:after{ content:""; position:absolute; inset:0; background: linear-gradient(180deg, rgba(255,255,255,.18), rgba(0,0,0,.12)); }
.evp-date{
  position: absolute; left: 28px; top: 28px; z-index: 2;
  width: 60px; padding: 8px 0 7px; text-align: center; line-height: 1;
  background: rgba(150,145,130,.65); color: #fff; backdrop-filter: blur(3px);
}
.evp-date b{ display: block; font-size: 30px; font-weight: 300; }
.evp-date span{ display: block; margin-top: 3px; font-size: 15px; font-weight: 300; text-transform: uppercase; }

/* content side */
.evp-panel{ display: flex; flex-direction: column; min-width: 0; }
.evp-body{ flex: 1; padding: 30px 30px 18px; display: flex; flex-direction: column; min-height: 0; }
.evp-body > *{ opacity: 0; transform: translateY(18px); transition: opacity .6s ease, transform .6s ease; }
.evp-card.is-active .evp-body > *{ opacity: 1; transform: none; }
.evp-card.is-active .evp-body > :nth-child(1){ transition-delay: .25s; }
.evp-card.is-active .evp-body > :nth-child(2){ transition-delay: .35s; }
.evp-card.is-active .evp-body > :nth-child(3){ transition-delay: .45s; }
.evp-card.is-active .evp-body > :nth-child(4){ transition-delay: .55s; }
.evp-title{
  margin: 0 0 12px; font-family: "Playfair Display", Georgia, serif;
  font-size: 25px; line-height: 1.22; font-weight: 500; color: #1e1d1a;
}
.evp-desc{ margin: 0 0 16px; font-size: 14px; line-height: 1.55; color: #5c5a52; }

.evp-count{ display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 16px; }
.evp-box{ box-shadow: 0 2px 5px rgba(60,50,30,.18); text-align: center; background: #eee8da; }
.evp-box b{ display: block; padding: 6px 0 2px; font-size: 44px; line-height: 1.15; font-weight: 300; color: #3b3a36; }
.evp-box span{ display: block; padding: 8px 0; background: #e3dccb; font-size: 13px; letter-spacing: .5px; text-transform: uppercase; color: #5d5a50; }

.evp-info{ margin-top: auto; display: flex; flex-direction: column; gap: 6px; font-family: "Playfair Display", Georgia, serif; font-style: italic; font-size: 13.5px; color: #5d5a50; }
.evp-info div{ display: flex; gap: 8px; align-items: flex-start; }
.evp-info svg{ width: 13px; height: 13px; flex-shrink: 0; margin-top: 3px; fill: #7a0d7d; }

.evp-foot{
  display: flex; justify-content: space-between; align-items: center;
  padding: 13px 30px; border-top: 1px solid #e0d9c8; background: #f1ecdf;
  font-size: 12px; font-weight: 700; letter-spacing: .3px; text-transform: uppercase;
}
.evp-foot a{ color: #1e1d1a; text-decoration: none; }
.evp-foot a:hover{ color: #7a0d7d; }
.evp-foot span{ color: #8d8977; font-weight: 400; }

/* progress dots (click to jump) */
.evp-dots{ position: absolute; right: 22px; top: 50%; transform: translateY(-50%); display: flex; flex-direction: column; gap: 10px; z-index: 5; }
.evp-dots button{ width: 10px; height: 10px; padding: 0; border-radius: 50%; border: 0; background: rgba(60,55,40,.35); cursor: pointer; transition: transform .3s, background .3s; }
.evp-dots button.is-active{ background: #7a0d7d; transform: scale(1.5); }
.evp-hint{ position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); font: 700 11px "Lato", Arial, sans-serif; letter-spacing: 1.6px; text-transform: uppercase; color: #6d6a5c; transition: opacity .4s; }

@media (max-width: 760px){
  .evp-cards{ height: min(84vh, 640px); }
  .evp-card{ grid-template-columns: 1fr; grid-template-rows: 34% 1fr; }
  .evp-body{ padding: 18px 18px 10px; }
  .evp-title{ font-size: 20px; margin-bottom: 8px; }
  .evp-desc{ font-size: 13px; margin-bottom: 12px; }
  .evp-count{ gap: 10px; margin-bottom: 12px; }
  .evp-box b{ font-size: 30px; }
  .evp-box span{ font-size: 11px; padding: 6px 0; }
  .evp-foot{ padding: 11px 18px; }
  .evp-date{ left: 16px; top: 16px; }
  .evp-dots{ right: 8px; }
}
@media (prefers-reduced-motion: reduce){
  .evp-card, .evp-media img, .evp-body > *, .evp-bg i{ transition: none !important; }
}
</style>
@endverbatim

<div id="event_calendar" class="evp">

  {{-- heading: scrolls away normally, then the cards pin --}}
  <div class="container" style="padding-top:60px;padding-bottom:30px;">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="riven-heading text-center main-title wow zoomIn" style="margin-top:0;" data-sr="enter bottom wait 0.3s">
          <div class="main-shadow-heading">
            <h2>Events <span>Calendar</span></h2>
          </div>
          <h2>Events<span style="color:#7a0d7d"> Calendar</span></h2>
          <p class="text">Save the dates. We would love to see you..</p>
        </div>
      </div>
    </div>
  </div>

  {{-- pinned area: height = number of events x 100vh --}}
  <div class="evp-pin" id="evpPin" data-total="{{ $events->count() }}" style="height: calc({{ $events->count() }} * 100vh);">
    <div class="evp-stage">

      {{-- frozen background (changes with the active event) --}}
      <div class="evp-bg">
        @foreach($events as $event)
          <i class="{{ $loop->first ? 'is-active' : '' }}" style="background-image:url('{{ Storage::url($event->image_path) }}')"></i>
        @endforeach
      </div>

      <div class="evp-cards">
        @foreach($events as $event)
          @php
              $start   = $event->start_date ? \Carbon\Carbon::parse($event->start_date) : null;
              $end     = $event->end_date ? \Carbon\Carbon::parse($event->end_date) : null;
              $address = trim(($event->address ?? '') . ', ' . ($event->city ?? ''), ', ');
              $plain   = trim(strip_tags($event->description ?? ''));
              $desc    = $plain !== ''
                  ? \Illuminate\Support\Str::words($plain, 30, '...')
                  : 'Join us at ' . $event->name . ($event->city ? ' in ' . $event->city : '') . ' to see our latest printing and traceability solutions and speak with our team.';
          @endphp

          <article class="evp-card {{ $loop->first ? 'is-active' : '' }}" data-start="{{ $start ? $start->toIso8601String() : '' }}">
            <div class="evp-media">
              <img src="{{ Storage::url($event->image_path) }}" alt="{{ $event->name }}">
              @if($start)
                <div class="evp-date"><b>{{ $start->format('d') }}</b><span>{{ $start->format('M') }}</span></div>
              @endif
            </div>

            <div class="evp-panel">
              <div class="evp-body">
                <h3 class="evp-title">{{ $event->name }}</h3>
                <p class="evp-desc">{{ $desc }}</p>

                <div class="evp-count">
                  <div class="evp-box"><b data-u="d">0</b><span>Days</span></div>
                  <div class="evp-box"><b data-u="h">0</b><span>Hours</span></div>
                  <div class="evp-box"><b data-u="m">0</b><span>Minutes</span></div>
                </div>

                <div class="evp-info">
                  <div>
                    <svg viewBox="0 0 24 24"><path d="M12 2C8.1 2 5 5.1 5 9c0 5.2 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
                    <span>{{ $address }}</span>
                  </div>
                  @if($start)
                  <div>
                    <svg viewBox="0 0 24 24"><path d="M7 2v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7zm12 8v10H5V10h14z"/></svg>
                    <span>{{ $start->format('d M Y') }}@if($end) &ndash; {{ $end->format('d M Y') }}@endif</span>
                  </div>
                  @endif
                </div>
              </div>

              <div class="evp-foot">
                <a href="{{ url('/contact') }}">Book a meeting</a>
                <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($events->count(), 2, '0', STR_PAD_LEFT) }}</span>
              </div>
            </div>
          </article>
        @endforeach
      </div>

      <div class="evp-dots">
        @foreach($events as $event)
          <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" aria-label="Go to {{ $event->name }}"></button>
        @endforeach
      </div>
      <div class="evp-hint" id="evpHint">Scroll</div>
    </div>
  </div>
</div>

@verbatim
<script>
(function () {
  var pin = document.getElementById("evpPin");
  if (!pin) return;

  var stage = pin.querySelector(".evp-stage");
  var cards = pin.querySelectorAll(".evp-card");
  var bgs   = pin.querySelectorAll(".evp-bg i");
  var dots  = pin.querySelectorAll(".evp-dots button");
  var hint  = document.getElementById("evpHint");
  var N = cards.length, current = -1, ticking = false;

  function setActive(i) {
    if (i === current) return;
    current = i;
    cards.forEach(function (c, k) {
      c.classList.toggle("is-active", k === i);
      c.classList.toggle("is-past", k < i);
    });
    bgs.forEach(function (b, k) { b.classList.toggle("is-active", k === i); });
    dots.forEach(function (d, k) { d.classList.toggle("is-active", k === i); });
    if (hint) hint.style.opacity = i === N - 1 ? 0 : 1;
  }

  function onScroll() {
    var step = stage.offsetHeight;
    var scrolled = -pin.getBoundingClientRect().top;
    var i = Math.floor((scrolled + step * 0.001) / step);
    setActive(Math.max(0, Math.min(N - 1, i)));
    ticking = false;
  }
  window.addEventListener("scroll", function () {
    if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
  }, { passive: true });
  window.addEventListener("resize", onScroll);

  // dots jump to a card
  dots.forEach(function (d, k) {
    d.addEventListener("click", function () {
      var top = pin.getBoundingClientRect().top + window.pageYOffset;
      window.scrollTo({ top: top + k * stage.offsetHeight + 2, behavior: "smooth" });
    });
  });

  // countdowns
  function tick() {
    var now = Date.now();
    cards.forEach(function (c) {
      var s = c.getAttribute("data-start");
      var diff = s ? Math.max(0, new Date(s).getTime() - now) : 0;
      var d = Math.floor(diff / 864e5),
          h = Math.floor(diff % 864e5 / 36e5),
          m = Math.floor(diff % 36e5 / 6e4);
      c.querySelector('[data-u="d"]').textContent = d;
      c.querySelector('[data-u="h"]').textContent = h;
      c.querySelector('[data-u="m"]').textContent = m;
    });
  }
  tick();
  setInterval(tick, 30000);
  onScroll();
})();
</script>
@endverbatim

@endif
<div class="spacer-100"></div>