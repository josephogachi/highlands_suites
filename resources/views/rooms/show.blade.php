@extends('layouts.app')

@php
  $photos = $amenity->photoUrls();
  $cover  = $amenity->coverUrl();
  $video  = $amenity->videoUrl();
  $hero   = $photos[0] ?? $cover;
  $others = $amenities->where('id', '!=', $amenity->id);
  $hasPk  = $packages->isNotEmpty();
  $from   = $packages->whereNotNull('adult_price')->min('adult_price');
  $menu   = $amenity->menuUrl();
  $orders = $amenity->orderLinks();
  $sent   = session('facility_sent');
  $wa     = $hotel['whatsapp'];
@endphp
@section('title', $amenity->name.' | '.$hotel['name'])
@section('description', $amenity->tagline ?: \Illuminate\Support\Str::limit($amenity->about, 150))
@if ($hero)@section('og_image', url($hero))@endif

@push('head')
<style>
.ax-hero{position:relative;display:flex;align-items:flex-end;min-height:clamp(360px,56vh,540px);color:#fff;background:linear-gradient(var(--teal),var(--brown)) center/cover;overflow:hidden}
.ax-hero video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.ax-shade{position:absolute;inset:0;background:linear-gradient(0deg,rgba(28,12,8,.86),rgba(28,12,8,.28) 55%,rgba(28,12,8,.1))}
.ax-hero-in{position:relative;width:100%;padding-top:3rem;padding-bottom:2.2rem}
.ax-hero h1{font-size:clamp(2.2rem,5vw,3.6rem);margin:.4rem 0 .5rem}
.ax-hero .crumbs{color:#f2e7d3;margin:0}.ax-hero .crumbs a{color:#f2e7d3}
.ax-tag{font-size:1.1rem;color:#f2e7d3;max-width:52ch}
.ax-chips{display:flex;flex-wrap:wrap;gap:.5rem;margin:1.1rem 0 1.3rem}
.ax-chip{background:rgba(255,255,255,.16);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);border:1px solid rgba(255,255,255,.32);border-radius:999px;padding:.3rem .9rem;font-size:.9rem}
.ax-cta{display:flex;flex-wrap:wrap;gap:.7rem}
.ax-sec{padding:3rem 0;border-bottom:1px solid var(--line)}.ax-sec h2{font-size:1.7rem;margin-bottom:1.1rem}
.ax-two{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:3rem;align-items:start}
.ax-pks{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1.1rem}
.ax-pk{border:1px solid var(--line);border-radius:14px;padding:1.4rem;display:grid;gap:.6rem;align-content:start;background:#fff}
.ax-pk h3{font-size:1.15rem}
.ax-price{font:500 2rem/1.1 var(--serif);color:var(--brown)}.ax-price small{font:400 .85rem var(--sans);color:var(--mute)}
.ax-sub{color:var(--mute);font-size:.92rem}
.ax-info{display:grid;grid-template-columns:repeat(2,1fr);gap:0 3rem}
.ax-info div{display:grid;grid-template-columns:150px 1fr;gap:1rem;padding:.7rem 0;border-bottom:1px solid var(--line)}.ax-info dt{color:var(--mute)}
.ax-gal{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:150px;gap:.5rem}
.ax-gal button{padding:0;border:0;overflow:hidden;border-radius:10px;cursor:zoom-in;background:var(--brown)}
.ax-gal button:first-child{grid-column:span 2;grid-row:span 2}
.ax-gal img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s}.ax-gal button:hover img{transform:scale(1.05)}
.ax-seg{display:flex;gap:.5rem;flex-wrap:wrap}
.ax-seg label{flex:1;display:flex!important;align-items:center;gap:.5rem;border:1px solid #cfc6b8;border-radius:8px;padding:.6rem .8rem;cursor:pointer;color:var(--ink)!important}
.ax-seg input{width:auto!important}
.ax-est{background:var(--tint);border-radius:8px;padding:.7rem .9rem;font-weight:600}
@media(max-width:820px){.ax-two{grid-template-columns:1fr;gap:1.5rem}.ax-info{grid-template-columns:1fr}.ax-info div{grid-template-columns:120px 1fr}.ax-gal{grid-template-columns:repeat(2,1fr);grid-auto-rows:120px}}
.ax-menu{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.25rem}
.ax-box{border:1px solid var(--line);border-radius:14px;padding:1.4rem;display:grid;gap:.9rem;align-content:start;background:#fff}.ax-box h3{font-size:1.2rem}
.ax-order{display:flex;flex-wrap:wrap;gap:.7rem}
.ax-ord{display:grid;justify-items:center;align-content:center;gap:.25rem;min-width:130px;min-height:78px;padding:.6rem 1rem;border:1px solid var(--line);border-radius:12px;background:#fff;font-weight:600;text-align:center;transition:box-shadow .2s,border-color .2s}
.ax-ord:hover{border-color:var(--brass);box-shadow:0 6px 18px rgba(59,29,23,.12)}
.ax-ord img{max-height:30px;width:auto;max-width:120px;object-fit:contain}
.ax-ord small{color:var(--brown);font-weight:600}
</style>
@endpush

@section('content')
<header class="ax-hero" @if ($hero && ! $video) style="background-image:url('{{ $hero }}')" @endif>
  @if ($video)
    <video autoplay muted loop playsinline preload="metadata" @if ($hero) poster="{{ $hero }}" @endif aria-hidden="true"><source src="{{ $video }}" type="video/mp4"></video>
  @endif
  <div class="ax-shade"></div>
  <div class="wrap ax-hero-in">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('home') }}#amenities">Amenities</a> / {{ $amenity->name }}</nav>
    <h1>{{ $amenity->name }}</h1>
    @if ($amenity->tagline)<p class="ax-tag">{{ $amenity->tagline }}</p>@endif
    <div class="ax-chips">
      @if ($amenity->hours)<span class="ax-chip">{{ $amenity->hours }}</span>@endif
      @if ($amenity->max_group)<span class="ax-chip">Up to {{ $amenity->max_group }} people</span>@endif
      @if ($from)<span class="ax-chip">From KES {{ number_format($from) }}</span>@endif
    </div>
    <div class="ax-cta">
      @if ($menu)<a class="btn" href="#menu">View menu</a>@endif
      @if ($orders)<a class="btn" href="#order">Order now</a>@endif
      <a class="btn {{ ($menu || $orders) ? 'btn-line' : '' }}" style="{{ ($menu || $orders) ? 'color:#fff;border-color:#fff' : '' }}" href="#request">{{ $hasPk ? 'Book now' : 'Request a quote' }}</a>
      @if ($wa)<a class="btn btn-wa" target="_blank" rel="noopener" href="https://wa.me/{{ $wa }}?text={{ urlencode('Hello '.$hotel['name'].', I would like to ask about the '.$amenity->name.'.') }}">Ask on WhatsApp</a>@endif
    </div>
  </div>
</header>

<div class="wrap">
  <section class="ax-sec" id="about"><div class="ax-two">
    <div>
      <h2>About</h2>
      <p class="suite-about" style="max-width:62ch">{!! nl2br(e($amenity->about)) !!}</p>
      @if (! empty($amenity->features))
        <ul class="amen-list" style="margin-top:1.3rem">
          @foreach ($amenity->features as $f)<li>@include('partials.amenity-icon', ['key' => null]){{ $f }}</li>@endforeach
        </ul>
      @endif
    </div>
    <aside class="book-card">
      <h3 style="font-size:1.2rem">At a glance</h3>
      <dl class="ax-info" style="grid-template-columns:1fr">
        @if ($amenity->hours)<div><dt>Hours</dt><dd>{{ $amenity->hours }}</dd></div>@endif
        @if ($amenity->max_group)<div><dt>Group size</dt><dd>Up to {{ $amenity->max_group }} people</dd></div>@endif
        @if ($from)<div><dt>From</dt><dd>KES {{ number_format($from) }}</dd></div>@endif
        <div><dt>Booking</dt><dd>Advance reservation required</dd></div>
      </dl>
      <a class="btn btn-dark" href="#request">{{ $hasPk ? 'Book now' : 'Request a quote' }}</a>
    </aside>
  </div></section>

  @if ($menu || $orders)
  <section class="ax-sec" id="menu">
    <h2>{{ $orders ? 'Menu and ordering' : 'Menu' }}</h2>
    <div class="ax-menu">
      @if ($menu)
        <div class="ax-box">
          <h3>Our menu</h3>
          <p class="ax-sub">Browse the latest menu, or save a copy to your phone.</p>
          <div class="ax-cta">
            <a class="btn btn-dark" href="{{ $menu }}" target="_blank" rel="noopener">View menu</a>
            <a class="btn btn-line" href="{{ $menu }}" download="{{ \Illuminate\Support\Str::slug($hotel['name']) }}-menu.pdf">Download PDF</a>
          </div>
        </div>
      @endif
      @if ($orders)
        <div class="ax-box" id="order">
          <h3>Order now</h3>
          <p class="ax-sub">Choose where to order. The link opens in a new tab.</p>
          <div class="ax-order">
            @foreach ($orders as $o)
              <a class="ax-ord" href="{{ $o['url'] }}" target="_blank" rel="noopener" aria-label="Order now on {{ $o['name'] }}">
                @if ($o['logo'])<img src="{{ $o['logo'] }}" alt="{{ $o['name'] }}" loading="lazy">@else<span>{{ $o['name'] }}</span>@endif
                <small>Order now</small>
              </a>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>
  @endif

  @if ($hasPk)
  <section class="ax-sec" id="packages">
    <h2>Packages and rates</h2>
    <div class="ax-pks">
      @foreach ($packages as $p)
        <article class="ax-pk">
          <h3>{{ $p->name }}</h3>
          @if ($p->adult_price !== null)<div class="ax-price">KES {{ number_format($p->adult_price) }} <small>{{ $p->unit }}</small></div>@endif
          @if ($p->child_price)<div class="ax-sub">Children (12 and below): KES {{ number_format($p->child_price) }}</div>@endif
          @if ($p->duration)<div class="ax-sub">{{ $p->duration }}</div>@endif
          @if (! empty($p->includes))<ul class="ticks">@foreach ($p->includes as $inc)<li>{{ $inc }}</li>@endforeach</ul>@endif
          @if ($p->events)<div class="ax-sub">Suited to: {{ $p->events }}</div>@endif
          @if ($p->description)<p class="ax-sub">{{ $p->description }}</p>@endif
          <button type="button" class="btn btn-sm" data-pick="{{ $p->id }}">Choose</button>
        </article>
      @endforeach
    </div>
  </section>
  @endif

  @if (! empty($amenity->info) || ! empty($amenity->rules))
  <section class="ax-sec" id="info">
    @if (! empty($amenity->info))
      <h2>Good to know</h2>
      <dl class="ax-info">@foreach ($amenity->info as $k => $v)<div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>@endforeach</dl>
    @endif
    @if (! empty($amenity->rules))
      <h2 style="margin-top:2rem">House rules</h2>
      <ul class="ticks">@foreach ($amenity->rules as $r)<li>{{ $r }}</li>@endforeach</ul>
    @endif
  </section>
  @endif

  @if ($photos)
  <section class="ax-sec" id="gallery">
    <h2>Gallery</h2>
    <div class="ax-gal">
      @foreach ($photos as $i => $src)
        <button type="button" @if ($i >= 7) style="display:none" @endif data-lightbox data-full="{{ $src }}" data-caption="{{ $amenity->name }}, photo {{ $i + 1 }}">
          <img src="{{ $src }}" alt="{{ $amenity->name }}, photo {{ $i + 1 }}" loading="{{ $i ? 'lazy' : 'eager' }}">
        </button>
      @endforeach
    </div>
  </section>
  @endif

  <section class="ax-sec" id="request" style="border:0"><div class="ax-two">
    <div>
      <h2>{{ $hasPk ? 'Book or request a quote' : 'Request a quote' }}</h2>
      @if ($sent)
        <div class="ok" role="status">
          Thank you. Your {{ $sent['type'] === 'quote' ? 'quote request' : 'booking request' }} (reference <b>{{ $sent['reference'] }}</b>) is with our team and we have emailed you a copy. We will reply to confirm.
          @if ($wa) <a class="ul" target="_blank" rel="noopener" href="https://wa.me/{{ $wa }}?text={{ urlencode('Hello '.$hotel['name'].', I have just sent request '.$sent['reference'].'.') }}">Message us on WhatsApp</a>@endif
        </div>
      @else
      <form class="enq" id="rq" method="post" action="{{ route('amenity.request', $amenity->slug) }}" data-hotel="{{ $hotel['name'] }}" data-amenity="{{ $amenity->name }}" data-wa="{{ $wa }}">
        @csrf
        @if ($hasPk)
          <div class="ax-seg">
            <label><input type="radio" name="type" value="booking" @checked(old('type', 'booking') === 'booking')> Book a package</label>
            <label><input type="radio" name="type" value="quote" @checked(old('type') === 'quote')> Custom quote</label>
          </div>
          <label id="pkrow">Package
            <select name="package_id">
              <option value="">Choose a package</option>
              @foreach ($packages as $p)<option value="{{ $p->id }}" data-adult="{{ $p->adult_price }}" data-child="{{ $p->child_price }}" @selected(old('package_id') == $p->id)>{{ $p->name }}@if ($p->adult_price !== null) (KES {{ number_format($p->adult_price) }} {{ $p->unit }})@endif</option>@endforeach
            </select>
            @error('package_id')<small>{{ $message }}</small>@enderror
          </label>
        @else
          <input type="hidden" name="type" value="quote">
        @endif

        <div class="wa-dates">
          <label>Preferred date<input type="date" name="date" value="{{ old('date') }}" min="{{ now()->toDateString() }}">@error('date')<small>{{ $message }}</small>@enderror</label>
          <label>Time<input type="time" name="time" value="{{ old('time') }}"></label>
        </div>
        <div class="wa-dates">
          <label><span id="adlabel">People</span><input type="number" name="adults" value="{{ old('adults', 2) }}" min="1" max="500" required>@error('adults')<small>{{ $message }}</small>@enderror</label>
          <label id="chrow" hidden>Children (12 and below)<input type="number" name="children" value="{{ old('children', 0) }}" min="0" max="500"></label>
        </div>
        <p class="ax-est" id="est" hidden></p>

        <label>{{ $hasPk ? 'Anything we should know?' : 'Tell us what you need' }}<textarea name="notes" rows="4">{{ old('notes') }}</textarea></label>
        <label>Your name<input name="name" value="{{ old('name') }}" required>@error('name')<small>{{ $message }}</small>@enderror</label>
        <div class="wa-dates">
          <label>Email<input type="email" name="email" value="{{ old('email') }}" required>@error('email')<small>{{ $message }}</small>@enderror</label>
          <label>Phone<input name="phone" value="{{ old('phone') }}" required>@error('phone')<small>{{ $message }}</small>@enderror</label>
        </div>
        <input type="text" name="hs_extra" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <p class="meta">Advance reservation is required. Your request is confirmed once our team replies.</p>
        <button class="btn btn-dark">Send request</button>
        @if ($wa)<a class="btn btn-wa" id="wa-req" target="_blank" rel="noopener" href="https://wa.me/{{ $wa }}">Continue on WhatsApp</a>@endif
      </form>
      @endif
    </div>
    <aside>
      <h2>Prefer to talk?</h2>
      <dl class="reach">
        <div><dt>Phone</dt><dd><a href="tel:{{ preg_replace('/\s+/', '', $hotel['phone']) }}">{{ $hotel['phone'] }}</a></dd></div>
        <div><dt>Reservations</dt><dd><a href="mailto:{{ $hotel['emails']['Reservations'] }}">{{ $hotel['emails']['Reservations'] }}</a></dd></div>
      </dl>
      @if ($others->isNotEmpty())
        <h2 style="font-size:1.3rem;margin-top:1.6rem">More at {{ $hotel['name'] }}</h2>
        <ul class="amen-list" style="grid-template-columns:1fr">
          @foreach ($others as $o)<li>@include('partials.amenity-icon', ['key' => null])<a href="{{ route('amenity', $o->slug) }}" class="ul">{{ $o->name }}</a></li>@endforeach
        </ul>
      @endif
    </aside>
  </div></section>
</div>

<dialog class="lightbox" id="lightbox">
  <button type="button" class="lb-close" aria-label="Close">&times;</button>
  <button type="button" class="lb-nav lb-prev" aria-label="Previous">&lsaquo;</button>
  <figure><img alt=""><figcaption></figcaption></figure>
  <button type="button" class="lb-nav lb-next" aria-label="Next">&rsaquo;</button>
</dialog>

<script>
(function () {
  var f = document.getElementById('rq'); if (!f) return;
  var el = function (n) { return f.elements[n]; }, est = document.getElementById('est'), wa = document.getElementById('wa-req');
  var kes = function (n) { return 'KES ' + Math.round(n).toLocaleString('en-US'); };
  function chosen() { var s = el('package_id'); return s && s.value ? s.selectedOptions[0] : null; }
  function update() {
    var quote = el('type').value === 'quote', o = chosen(), a = +el('adults').value || 0, c = +el('children').value || 0, total = null;
    var pkrow = document.getElementById('pkrow'); if (pkrow) pkrow.hidden = quote;
    var hasChild = !quote && o && +o.dataset.child > 0;
    document.getElementById('chrow').hidden = !hasChild;
    if (!hasChild) { el('children').value = 0; c = 0; }
    document.getElementById('adlabel').textContent = hasChild ? 'Adults' : 'People';
    if (!quote && o && o.dataset.adult) total = a * (+o.dataset.adult) + c * (+o.dataset.child || +o.dataset.adult);
    est.hidden = total === null;
    if (total !== null) est.textContent = 'Estimated total: ' + kes(total) + '. Our team confirms the final amount.';
    if (wa) {
      var L = ['Hello ' + f.dataset.hotel + ', I would like to ' + (quote ? 'request a custom quote' : 'book') + ' for the ' + f.dataset.amenity + '.'];
      if (!quote && o) L.push('Package: ' + o.textContent.trim());
      if (el('date').value) L.push('Date: ' + el('date').value + (el('time').value ? ' at ' + el('time').value : ''));
      L.push('People: ' + a + (hasChild ? ' adults, ' + c + ' children' : ''));
      if (total !== null) L.push('Estimate: ' + kes(total));
      if (el('name').value) L.push('Name: ' + el('name').value);
      if (el('notes').value) L.push('Notes: ' + el('notes').value);
      wa.href = 'https://wa.me/' + f.dataset.wa + '?text=' + encodeURIComponent(L.join('\n'));
    }
  }
  f.addEventListener('input', update); f.addEventListener('change', update); update();
  document.querySelectorAll('[data-pick]').forEach(function (b) {
    b.addEventListener('click', function () {
      var t = el('type'); if (t.length) { for (var i = 0; i < t.length; i++) { if (t[i].value === 'booking') t[i].checked = true; } }
      el('package_id').value = b.dataset.pick; update();
      document.getElementById('request').scrollIntoView({ behavior: 'smooth' });
    });
  });
})();
</script>
@endsection