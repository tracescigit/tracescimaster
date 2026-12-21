{{-- resources/views/events-scroll-section.blade.php --}}
@if($events->count() > 0)

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,500;1,600;1,700&display=swap" rel="stylesheet">

@verbatim
<style>
/* ===== Pinned scroll-driven events section ===== */
#event_calendar, #event_calendar h2, #event_calendar h3, #event_calendar p, #event_calendar a, #event_calendar button, #event_calendar span{ font-family: "Raleway", Arial, sans-serif; }
/* whole section (heading + cards) sits on the blurred event image; no grey background */
.evp{ position: relative; width: 100%; height: 100vh; height: 100svh; background: transparent; overflow: hidden; display: flex; flex-direction: column; }
.evp-pin{ position: relative; z-index: 2; width: 100%; flex: 1 1 auto; min-height: 0; }
.evp-stage{
  position: relative;
  height: 100%;
  overflow: hidden;
  display: flex; align-items: center; justify-content: center;
  background: transparent;
}
/* blurred, opaque background image: fills the heading area AND the stage, changes with the active event */
.evp-bg{ position: absolute; inset: 0; z-index: 0; overflow: hidden; }
.evp-bg i{
  position: absolute; inset: -30px;
  background-size: cover; background-position: center;
  filter: blur(22px) saturate(.8);
  opacity: 0; transition: opacity .8s ease;
}
.evp-bg i.is-active{ opacity: 1; }
.evp-bg:after{ content:""; position:absolute; inset:0; background: rgba(240,234,222,.55); }

/* heading sits above the background image */
.evp-heading{ position: relative; z-index: 2; flex: 0 0 auto; }
#event_calendar .evp-heading .main-title{ margin-bottom: 0; padding-bottom: 0; }
#event_calendar .evp-heading .text{ margin-bottom: 0; }
#event_calendar .evp-heading h2{ color: #14130f; }
#event_calendar .evp-heading .text{ color: #4a483f; font-weight: 600; }

/* layout: event list on the left, cards on the right */
.evp-layout{
  position: relative; z-index: 2;
  display: flex; align-items: center; gap: 28px;
  width: min(1240px, 94vw);
}

/* left list: 5 events at a time, arrows page through the rest */
.evp-list{
  position: relative; flex: 0 0 270px;
  height: 384px;                       /* same height as the card, so list and card line up */
  display: flex; flex-direction: column; align-items: stretch; gap: 8px;
}
.evp-items{
  position: relative; flex: 1; min-height: 0;
  display: flex; flex-direction: column; justify-content: center; gap: 8px;
  padding-right: 12px;
}
.evp-items button{
  position: relative; flex: 1 1 0; min-height: 0; max-height: 74px;
  display: flex; align-items: center; gap: 12px;
  width: 100%; text-align: left; cursor: pointer;
  padding: 6px 14px 6px 10px;
  border: 1px solid rgba(255,255,255,.75); border-radius: 14px;
  background: rgba(255,255,255,.55); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);
  color: #3d3b34;
  box-shadow: 0 4px 14px rgba(40,35,25,.12);
  transition: transform .35s ease, background .35s ease, box-shadow .35s ease, color .35s ease;
}
.evp-items button:hover{ transform: translateX(4px); background: rgba(255,255,255,.88); }
.evp-items button small{
  flex: 0 0 30px; width: 30px; height: 30px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font: 700 11px "Raleway", Arial, sans-serif; letter-spacing: .4px;
  color: #7a0d7d; background: rgba(122,13,125,.12);
  transition: background .35s, color .35s;
}
.evp-items button span{ display: block; min-width: 0; }
.evp-items button strong{
  display: block; overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
  font: 700 14.5px/1.25 "Raleway", Arial, sans-serif; color: inherit;
}
.evp-items button em{ display: block; margin-top: 2px; font: italic 600 12px "Raleway", Arial, sans-serif; color: #7b7867; transition: color .35s; }
.evp-items button.is-active{
  transform: translateX(10px); color: #fff; border-color: transparent;
  background: linear-gradient(135deg, #8f1a92, #6a0a6c);
  box-shadow: 0 12px 26px rgba(122,13,125,.42);
}
.evp-items button.is-active small{ background: #fff; color: #7a0d7d; }
.evp-items button.is-active em{ color: rgba(255,255,255,.82); }
.evp-items button.is-active:after{
  content: ""; position: absolute; right: -6px; top: 50%;
  width: 13px; height: 13px; border-radius: 2px;
  background: #6a0a6c; transform: translateY(-50%) rotate(45deg);
}
.evp-items button.is-off{ display: none; }

.evp-arrow{
  flex: 0 0 auto; align-self: center; width: 32px; height: 28px; padding: 0;
  display: flex; align-items: center; justify-content: center;
  border: 0; border-radius: 999px; cursor: pointer;
  background: #fff; color: #7a0d7d; box-shadow: 0 5px 14px rgba(40,35,25,.25);
  transition: background .3s, color .3s, transform .3s, opacity .3s;
}
.evp-arrow:hover{ background: #7a0d7d; color: #fff; transform: scale(1.1); }
.evp-arrow.is-dim{ opacity: 0; pointer-events: none; }

/* cards: height is exactly 384px, the same as the event image */
.evp-cards{ position: relative; flex: 1; min-width: 0; height: 384px; }
.evp-card{
  position: absolute; inset: 0;
  display: grid; grid-template-columns: 455px 1fr;
  background: #f4efe4;
  box-shadow: 0 34px 80px rgba(25,18,8,.42), 0 10px 24px rgba(25,18,8,.26);
  opacity: 0; pointer-events: none;
  transform: translateY(70px) scale(.96);
  transition: opacity .7s ease, transform .8s cubic-bezier(.2,.7,.2,1);
  font-family: "Raleway", Arial, sans-serif;
  color: #3a3935;
}
.evp-card.is-active{ opacity: 1; pointer-events: auto; transform: none; }
.evp-card.is-past{ opacity: 0; transform: translateY(-70px) scale(.96); }

/* image side: the image is 455 x 384 and fills the whole left side of the card, edge to edge, same height as the content */
.evp-media{ position: relative; overflow: hidden; background: #cfc8b8; display: flex; align-items: center; justify-content: center; }
.evp-media-bg{                       /* soft blurred copy (only visible if the column is ever wider than the image) */
  position: absolute; inset: -20px; background-size: cover; background-position: center;
  filter: blur(18px) saturate(.9); transform: scale(1.1);
}
.evp-media-bg:after{ content:""; position:absolute; inset:0; background: rgba(240,234,222,.35); }
.evp-frame{
  position: relative; z-index: 1; overflow: hidden;
  width: 455px; height: 384px; flex: 0 0 auto;
}
.evp-frame img{
  display: block; width: 100%; height: 100%;
  object-fit: cover;                 /* a 455 x 384 image fills the box exactly; nothing is cropped or letterboxed */
  transform: none;                   /* no zoom, so the image is never enlarged/cropped */
}
.evp-date{
  position: absolute; left: 14px; top: 14px; z-index: 2;
  width: 60px; padding: 8px 0 7px; text-align: center; line-height: 1;
  background: rgba(150,145,130,.65); color: #fff; backdrop-filter: blur(3px);
}
.evp-date b{ display: block; font-size: 30px; font-weight: 700; }
.evp-date span{ display: block; margin-top: 3px; font-size: 15px; font-weight: 700; text-transform: uppercase; }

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
  margin: 0 0 12px; font-family: "Raleway", Arial, sans-serif;
  font-size: 25px; line-height: 1.22; font-weight: 700; color: #14130f;
}
.evp-desc{
  flex: 1 1 auto; min-height: 0; margin: 0 0 14px;
  overflow: hidden; white-space: pre-line;      /* the script below trims the words so the text always fits the card */
  font-size: 14.5px; line-height: 1.65; font-weight: 600; color: #4a483f;
}

.evp-info{ margin-top: auto; display: flex; flex-direction: column; gap: 6px; font-family: "Raleway", Arial, sans-serif; font-style: italic; font-size: 13.5px; font-weight: 600; color: #4a483f; }
.evp-info div{ display: flex; gap: 8px; align-items: flex-start; }
.evp-info svg{ width: 13px; height: 13px; flex-shrink: 0; margin-top: 3px; fill: #7a0d7d; }

.evp-foot{
  display: flex; justify-content: space-between; align-items: center;
  padding: 13px 30px; border-top: 1px solid #e0d9c8; background: #f1ecdf;
  font-size: 12px; font-weight: 700; letter-spacing: .3px; text-transform: uppercase;
}
.evp-foot a{ color: #1e1d1a; text-decoration: none; }
.evp-foot a:hover{ color: #7a0d7d; }
.evp-foot span{ color: #77735f; font-weight: 700; }

.evp-hint{ position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); font: 700 11px "Raleway", Arial, sans-serif; letter-spacing: 1.6px; text-transform: uppercase; color: #6d6a5c; transition: opacity .4s; z-index: 2; }

/* tablet: image column shrinks, image still fills the full card height */
@media (max-width: 1100px){
  .evp-card{ grid-template-columns: min(455px, 46%) 1fr; }
  .evp-frame{ width: 100%; height: 384px; }
}
@media (max-width: 1000px){
  .evp-list{ flex-basis: 220px; }
}
@media (max-width: 760px){
  /* list becomes a horizontal strip above the card */
  .evp-layout{ flex-direction: column; align-items: stretch; gap: 12px; }
  .evp-list{ flex: none; width: 100%; height: auto; flex-direction: row; align-items: center; gap: 6px; }
  .evp-items{ flex-direction: row; justify-content: flex-start; gap: 8px; padding: 4px 4px 12px; overflow-x: auto; overflow-y: hidden; scrollbar-width: none; }
  .evp-items::-webkit-scrollbar{ display: none; }
  .evp-items button{ flex: 0 0 168px; width: 168px; height: 56px; max-height: none; }
  .evp-items button.is-active{ transform: none; }
  .evp-items button.is-active:after{ display: none; }
  .evp-arrow{ width: 28px; height: 32px; flex: 0 0 auto; }
  .evp-arrow svg{ transform: rotate(-90deg); }

  .evp-cards{ flex: none; width: 100%; height: min(70vh, 600px); }
  .evp-heading{ padding-top: 20px !important; }
  .evp-card{ grid-template-columns: 1fr; grid-template-rows: auto 1fr; }
  .evp-frame{ width: 100%; max-width: none; height: auto; aspect-ratio: 455 / 384; }
  .evp-body{ padding: 16px 16px 8px; }
  .evp-title{ font-size: 19px; margin-bottom: 6px; }
  .evp-desc{ font-size: 12.5px; margin-bottom: 10px; }
  .evp-foot{ padding: 10px 16px; }
  .evp-date{ left: 10px; top: 10px; width: 52px; }
  .evp-hint{ display: none; }
}
@media (prefers-reduced-motion: reduce){
  .evp-card, .evp-frame img, .evp-body > *, .evp-bg i, .evp-items button{ transition: none !important; }
}
</style>
@endverbatim

<div id="event_calendar" class="evp">

  {{-- blurred event image: now behind the heading AND the cards (changes with the active event) --}}
  <div class="evp-bg">
    @foreach($events as $event)
      <i class="{{ $loop->first ? 'is-active' : '' }}" style="background-image:url('{{ Storage::url($event->image_path) }}')"></i>
    @endforeach
  </div>

  {{-- heading: scrolls away normally, then the cards pin --}}
  <div class="container evp-heading" style="padding-top:100px;padding-bottom:6px;">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="riven-heading text-center main-title wow zoomIn" style="margin-top:0;" data-sr="enter bottom wait 0.3s">
          <!-- <div class="main-shadow-heading">
            <h2>Events <span>Calendar</span></h2>
          </div> -->
          <h2>Events<span style="color:#7a0d7d"> Calendar</span></h2>
          <p class="text">Save the dates. We would love to see you.</p>
        </div>
      </div>
    </div>
  </div>

  {{-- full-screen stage: the page locks here while the cards change, then releases --}}
  <div class="evp-pin" id="evpPin">
    <div class="evp-stage">

      <div class="evp-layout">

        {{-- LEFT LIST: click an event to open its card --}}
        <nav class="evp-list" id="evpList" aria-label="Events">
          @if($events->count() > 5)
            <button type="button" class="evp-arrow is-dim" id="evpUp" aria-label="Show previous events">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M6 15l6-6 6 6"/></svg>
            </button>
          @endif

          <div class="evp-items" id="evpItems">
            @foreach($events as $event)
              @php $ls = $event->start_date ? \Carbon\Carbon::parse($event->start_date) : null; @endphp
              <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" data-i="{{ $loop->index }}" title="{{ $event->name }}">
                <small>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</small>
                <span>
                  <strong>{{ $event->name }}</strong>
                  @if($ls)<em>{{ $ls->format('d M Y') }}</em>@endif
                </span>
              </button>
            @endforeach
          </div>

          @if($events->count() > 5)
            <button type="button" class="evp-arrow" id="evpDown" aria-label="Show more events">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
            </button>
          @endif
        </nav>

        <div class="evp-cards">
          @foreach($events as $event)
            @php
                $start   = $event->start_date ? \Carbon\Carbon::parse($event->start_date) : null;
                $end     = $event->end_date ? \Carbon\Carbon::parse($event->end_date) : null;
                $address = trim(($event->address ?? '') . ', ' . ($event->city ?? ''), ', ');
                $plain   = trim(strip_tags($event->description ?? ''));
                $desc    = $plain !== ''
                    ? \Illuminate\Support\Str::words($plain, 50, '...')   // max 50 words (change 50 to adjust)
                    : 'Join us at ' . $event->name . ($event->city ? ' in ' . $event->city : '') . ' to see our latest printing and traceability solutions and speak with our team.';
            @endphp

            <article class="evp-card {{ $loop->first ? 'is-active' : '' }}" data-start="{{ $start ? $start->toIso8601String() : '' }}">
              <div class="evp-media">
                <div class="evp-media-bg" style="background-image:url('{{ Storage::url($event->image_path) }}')"></div>
                <div class="evp-frame">
                  <img src="{{ Storage::url($event->image_path) }}" width="455" height="384" alt="{{ $event->name }}">
                  @if($start)
                    <div class="evp-date"><b>{{ $start->format('d') }}</b><span>{{ $start->format('M') }}</span></div>
                  @endif
                </div>
              </div>

              <div class="evp-panel">
                <div class="evp-body">
                  <h3 class="evp-title">{{ $event->name }}</h3>
                  <p class="evp-desc" data-full="{{ $desc }}">{{ $desc }}</p>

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

                <!-- <div class="evp-foot">
                   <a href="{{ url('/contact') }}">Book a meeting</a> -->
                  <!-- <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($events->count(), 2, '0', STR_PAD_LEFT) }}</span> 
                </div> -->
              </div>
            </article>
          @endforeach
        </div>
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

  var stage = document.getElementById("event_calendar");   // lock the whole section (heading + cards) as one frame
  var cards = pin.querySelectorAll(".evp-card");
  var bgs   = document.querySelectorAll("#event_calendar .evp-bg i");   // background now sits outside the pinned stage
  var box   = document.getElementById("evpItems");
  var items = box.querySelectorAll("button");
  var upBtn = document.getElementById("evpUp");
  var dnBtn = document.getElementById("evpDown");
  var PER = 5, start = 0;
  var hint  = document.getElementById("evpHint");

  var N = cards.length, idx = 0;
  var locked = false, busy = false, lockY = 0;
  var prevTop = null, prevBottom = null;
  var prevAbs = 0, prevTime = 0, touchY = null, touchDone = false;
  var STEP_MS = 950;

  function jump(y) { window.scrollTo({ top: y, left: 0, behavior: "instant" }); }

  // show only 5 list items at a time; arrows page through the rest
  function paintList() {
    items.forEach(function (it, k) { it.classList.toggle("is-off", k < start || k >= start + PER); });
    if (upBtn) upBtn.classList.toggle("is-dim", start <= 0);
    if (dnBtn) dnBtn.classList.toggle("is-dim", start + PER >= N);
    var it = items[idx];
    if (it) box.scrollTo({ left: it.offsetLeft - (box.clientWidth - it.offsetWidth) / 2, behavior: "smooth" }); // mobile strip only
  }

  function render() {
    cards.forEach(function (c, k) {
      c.classList.toggle("is-active", k === idx);
      c.classList.toggle("is-past", k < idx);
    });
    bgs.forEach(function (b, k) { b.classList.toggle("is-active", k === idx); });
    items.forEach(function (d, k) {
      d.classList.toggle("is-active", k === idx);
      if (k === idx) d.setAttribute("aria-current", "true"); else d.removeAttribute("aria-current");
    });
    // keep the active event inside the visible window of 5
    if (idx < start) start = idx;
    else if (idx >= start + PER) start = idx - PER + 1;
    paintList();
    if (hint) hint.style.opacity = idx === N - 1 ? 0 : 1;
  }

  function page(dir) {
    start = Math.max(0, Math.min(Math.max(0, N - PER), start + dir * PER));
    paintList();
  }
  if (upBtn) upBtn.addEventListener("click", function () { page(-1); });
  if (dnBtn) dnBtn.addEventListener("click", function () { page(1); });

  function hold(ms) { busy = true; setTimeout(function () { busy = false; }, ms); }

  function go(i) { idx = i; render(); hold(STEP_MS); }

  function lock(i) {
    var r = stage.getBoundingClientRect();
    lockY = window.pageYOffset + r.top;
    jump(lockY);
    locked = true;
    idx = i;
    render();
    hold(600);
  }

  function unlock() {
    locked = false;
    var r = stage.getBoundingClientRect();
    prevTop = r.top; prevBottom = r.bottom;
  }

  // lock the page when the stage reaches the top (coming from above)
  // or the bottom (coming back up from below)
  function onScroll() {
    if (locked) {
      if (Math.abs(window.pageYOffset - lockY) > 1) jump(lockY);
      return;
    }
    var r = stage.getBoundingClientRect(), vh = window.innerHeight;
    if (prevTop !== null) {
      if (prevTop > 1 && r.top <= 1 && r.top > -vh * 0.6) { lock(0); return; }
      if (prevBottom < vh - 1 && r.bottom >= vh - 1 && r.bottom < vh * 1.6) { lock(N - 1); return; }
    }
    prevTop = r.top; prevBottom = r.bottom;
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  window.addEventListener("resize", function () {
    if (locked) { lockY = window.pageYOffset + stage.getBoundingClientRect().top; }
  });

  // mouse wheel / trackpad: one gesture = one card
  window.addEventListener("wheel", function (e) {
    if (!locked) return;
    var dy = e.deltaY * (e.deltaMode === 1 ? 16 : 1);
    var abs = Math.abs(dy), now = Date.now();
    var fresh = (now - prevTime > 200) || abs >= prevAbs;   // ignores trackpad inertia tails
    prevAbs = abs; prevTime = now;
    if (busy || !fresh || abs < 4) { e.preventDefault(); return; }
    var next = idx + (dy > 0 ? 1 : -1);
    if (next < 0 || next >= N) { unlock(); return; }         // leave: page scrolls normally
    e.preventDefault();
    go(next);
  }, { passive: false });

  // touch swipe
  window.addEventListener("touchstart", function (e) {
    touchY = e.touches[0].clientY; touchDone = false;
  }, { passive: true });
  window.addEventListener("touchmove", function (e) {
    if (!locked || touchY === null) return;
    if (e.cancelable) e.preventDefault();
    if (busy || touchDone) return;
    var dy = touchY - e.touches[0].clientY;
    if (Math.abs(dy) < 40) return;
    touchDone = true;
    var next = idx + (dy > 0 ? 1 : -1);
    if (next < 0 || next >= N) { unlock(); window.scrollBy({ top: dy > 0 ? 80 : -80, behavior: "instant" }); return; }
    go(next);
  }, { passive: false });

  // keyboard
  window.addEventListener("keydown", function (e) {
    if (!locked) return;
    if (e.target && e.target.tagName === "BUTTON" && (e.key === " " || e.key === "Enter")) return; // let a focused list item activate
    var dir = 0;
    if (e.key === "ArrowDown" || e.key === "PageDown" || (e.key === " " && !e.shiftKey)) dir = 1;
    if (e.key === "ArrowUp" || e.key === "PageUp" || (e.key === " " && e.shiftKey)) dir = -1;
    if (!dir) return;
    var next = idx + dir;
    if (!busy && (next < 0 || next >= N)) { unlock(); return; }
    e.preventDefault();
    if (!busy && next >= 0 && next < N) go(next);
  });

  // left list: click an event to open its card
  items.forEach(function (it, k) {
    it.addEventListener("click", function () {
      if (!locked) lock(k);
      else if (k !== idx) go(k);
    });
  });

  // fit each description to the space available in its card (trims words and adds an ellipsis)
  var descs = pin.querySelectorAll(".evp-desc");
  function fitDesc() {
    descs.forEach(function (el) {
      var full = el.getAttribute("data-full") || "";
      el.textContent = full;
      if (el.scrollHeight <= el.clientHeight + 1) return;      // already fits
      var words = full.split(/\s+/), lo = 0, hi = words.length;
      while (lo < hi) {                                        // find the most words that fit
        var mid = Math.ceil((lo + hi) / 2);
        el.textContent = words.slice(0, mid).join(" ") + "\u2026";
        if (el.scrollHeight <= el.clientHeight + 1) lo = mid; else hi = mid - 1;
      }
      el.textContent = lo ? words.slice(0, lo).join(" ") + "\u2026" : "";
    });
  }
  fitDesc();
  window.addEventListener("load", fitDesc);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitDesc);
  var fitTimer;
  window.addEventListener("resize", function () { clearTimeout(fitTimer); fitTimer = setTimeout(fitDesc, 150); });

  render();
  onScroll();
})();
</script>
@endverbatim

@endif
<div class="spacer-100"></div>

{{-- Typography: matches the system in index.blade.php --}}
<style>
  body:not(#_):not(#__):not(#___) #event_calendar .evp-title {
    font-size:var(--ts-card,20px) !important;
    font-weight:700 !important;
    line-height:1.35 !important;
    color:var(--ts-heading,#14130f) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #event_calendar .evp-desc {
    font-size:var(--ts-text,15px) !important;
    font-weight:500 !important;
    line-height:1.8 !important;
    color:var(--ts-body,#5c5a52) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #event_calendar .evp-info,
  body:not(#_):not(#__):not(#___) #event_calendar .evp-info span {
    font-size:13px !important;
    font-weight:500 !important;
    line-height:1.5 !important;
    color:var(--ts-body,#5c5a52) !important;
    letter-spacing:0 !important;
    text-transform:none !important;
    font-style:normal !important;
    font-family:var(--ts-font,'Raleway',sans-serif) !important;
  }

  body:not(#_):not(#__):not(#___) #event_calendar .evp-items button strong {
    font-size:14px !important;
    font-weight:700 !important;
  }

  body:not(#_):not(#__):not(#___) #event_calendar .evp-items button small {
    font-size:11px !important;
    font-weight:700 !important;
    color:var(--ts-accent,#7a0d7d) !important;
  }

  body:not(#_):not(#__):not(#___) #event_calendar .evp-items button em {
    font-size:12px !important;
    font-weight:500 !important;
    font-style:normal !important;
  }

  body:not(#_):not(#__):not(#___) #event_calendar .evp-foot a {
    font-size:12px !important;
    font-weight:800 !important;
    letter-spacing:.06em !important;
    text-transform:uppercase !important;
  }
</style>