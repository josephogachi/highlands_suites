@extends('layouts.app')

@section('content')
<style>
/* pool video: hero height, stays put while the next sections slide over it */
.pool-wrap{--ph:clamp(460px,76vh,720px);height:calc(var(--ph) * 2);margin-bottom:calc(var(--ph) * -1)}
.pool{position:sticky;top:68px;width:100%;height:var(--ph);overflow:hidden}
.pool .pool-video{display:block;position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.7}
.pool-wrap .pool{background-color:var(--teal);background-image:none}
.pool-wrap ~ section{position:relative;z-index:2}
.pool-wrap ~ .sec:not(.sec-tint){background:#fff}
@media(max-width:820px){.pool-wrap{--ph:75vw}}
/* room cards: a bit larger (3 across on desktop) */
@media(min-width:1001px){.rail .rcard{flex-basis:calc((100% - 2.5rem)/3)}}
@media(max-width:820px){.rail .rcard{flex-basis:86%}}
.rcard h3{font-size:1.2rem}
/* client logos: full colour and larger */
.marquee-track{animation-duration:56s}
.marquee-track li{width:280px;height:150px;margin:0 1.25rem}
.marquee-track li img{width:100%;height:100%;max-height:130px;object-fit:contain;filter:none;opacity:1}
@media(max-width:820px){.marquee-track li{width:200px;height:110px;margin:0 .9rem}.marquee-track li img{max-height:96px}}
</style>

<section class="hero">
  <video class="hero-video" autoplay muted loop playsinline preload="auto" aria-hidden="true" @if(file_exists(public_path('images/hero-poster.jpg'))) poster="{{ asset('images/hero-poster.jpg') }}" @endif>
    <source src="{{ asset('video/hero.mp4') }}" type="video/mp4">
  </video>
  <div class="hero-shade"></div>
  <button type="button" class="pause-btn" data-pause="video" aria-label="Pause background video">Pause</button>
  <div class="wrap hero-in">
    <div class="hero-copy">
      <h1>Fully furnished. Fully serviced. Your home in Kilimani.</h1>
      <p>Furnished, serviced apartments with a rooftop pool, sky lounge, gym and restaurant.</p>
      <a href="#search" class="btn">Check availability</a>
    </div>
  </div>
</section>

<section class="search-wrap" id="search">
  <div class="wrap">
    @if ($errors->any())<p class="ok err">{{ $errors->first() }}</p>@endif
    <form class="search" action="{{ route('book.search') }}" method="get">
      <label>Check-in<input type="date" name="checkin" id="checkin" required min="{{ now()->toDateString() }}"></label>
      <label>Check-out<input type="date" name="checkout" id="checkout" required min="{{ now()->addDay()->toDateString() }}"></label>
      <label>Guests<input type="number" name="guests" value="2" min="1" max="6" required></label>
      <button class="btn btn-dark">Search</button>
    </form>
  </div>
</section>

@php
  $img = fn ($p) => $p ? Storage::url($p) : null;
@endphp

<section class="sec" id="amenities">
  <div class="wrap">
    <h2>Our amenities</h2>
    <div class="amen-grid">
      @foreach ($amenities as $a)
        @php $cardImg = $a->coverUrl(); @endphp
        <figure class="amen {{ $cardImg ? '' : 'empty' }}">
          @if ($cardImg)<img src="{{ $cardImg }}" alt="{{ $a->name }}" loading="lazy">@endif
          <figcaption>{{ $a->name }}</figcaption>
          <a href="{{ route('amenity', $a->slug) }}" style="position:absolute;inset:0;z-index:2" aria-label="{{ $a->name }}: see details"></a>
        </figure>
      @endforeach
    </div>
  </div>
</section>

<section class="sec sec-tint" id="rooms">
  <div class="wrap">
    <div class="rail-head"><h2>Our rooms</h2>
      <div class="arrows"><button type="button" data-dir="-1" aria-label="Previous">&lsaquo;</button><button type="button" data-dir="1" aria-label="Next">&rsaquo;</button></div>
    </div>
    <div class="rail" data-rail tabindex="0" role="region" aria-label="Our rooms">
      @foreach ($rooms as $r)
        <article class="rcard">
          <a href="{{ route('room', $r->slug) }}" class="rmedia {{ $r->thumbnail || $r->video ? '' : 'empty' }}" aria-label="{{ $r->name }}">
            @if ($r->thumbnail || $r->video)
              <video muted loop playsinline preload="metadata" @if($r->thumbnail) poster="{{ $img($r->thumbnail) }}" @endif>
                @if ($r->video)<source src="{{ $img($r->video) }}" type="video/mp4">@endif
              </video>
            @endif
          </a>
          <div class="rcard-foot"><h3>{{ $r->name }}</h3><a href="{{ route('room', $r->slug) }}" class="btn btn-sm">View</a></div>
        </article>
      @endforeach
    </div>
  </div>
</section>

<section class="sec" id="offers">
  <div class="wrap">
    <h2>Offers</h2>
    <div class="promos">
      @foreach ($promotions as $p)
        <a href="{{ $p->url ?: '#search' }}" class="promo {{ $p->image ? '' : 'empty' }}" @if($p->image) style="background-image:url('{{ $img($p->image) }}')" @endif>
          <span class="promo-text"><b>{{ $p->title }}</b>@if($p->tagline)<span>{{ $p->tagline }}</span>@endif</span>
        </a>
      @endforeach
    </div>
  </div>
</section>

<section class="pool-wrap" aria-label="Rooftop swimming pool">
  <div class="pool" @if(! file_exists(public_path('video/pool.mp4')) && file_exists(public_path('images/pool.jpg'))) style="background-image:url('{{ asset('images/pool.jpg') }}')" @endif>
    @if(file_exists(public_path('video/pool.mp4')))
      <video class="pool-video" autoplay muted loop playsinline preload="metadata" aria-hidden="true"
        @if(file_exists(public_path('images/pool.jpg'))) poster="{{ asset('images/pool.jpg') }}" @endif>
        <source src="{{ asset('video/pool.mp4') }}" type="video/mp4">
      </video>
    @endif
  </div>
</section>

<section class="sec over" id="clients">
  <div class="wrap rail-head"><h2>Trusted by</h2><button type="button" class="pause-btn pause-dark" data-pause="marquee" aria-label="Pause moving logos">Pause</button></div>
  <div class="marquee" aria-label="Our corporate clients">
    <ul class="marquee-track">
      @foreach ([1, 2] as $copy)
        @foreach ($clients as $c)
          <li @if($copy === 2) aria-hidden="true" @endif>
            @if ($c->logo)<img src="{{ $img($c->logo) }}" alt="{{ $c->name }}" loading="lazy">@else<span>{{ $c->name }}</span>@endif
          </li>
        @endforeach
      @endforeach
    </ul>
  </div>
</section>

<section class="sec sec-tint over" id="nearby">
  <div class="wrap">
    <div class="rail-head"><h2>Popular nearby</h2>
      <div class="arrows"><button type="button" data-dir="-1" aria-label="Previous">&lsaquo;</button><button type="button" data-dir="1" aria-label="Next">&rsaquo;</button></div>
    </div>
    <div class="rail" data-rail tabindex="0" role="region" aria-label="Popular places nearby">
      @foreach ($destinations as $d)
        <article class="dcard">
          <div class="dmedia {{ $d->image ? '' : 'empty' }}">@if($d->image)<img src="{{ $img($d->image) }}" alt="{{ $d->name }}" loading="lazy">@endif</div>
          <h3>{{ $d->name }}</h3>
          @if($d->distance)<p>{{ $d->distance }}</p>@endif
        </article>
      @endforeach
    </div>
  </div>
</section>
@if ($reviews->isNotEmpty())
@php $stay = [4 => 'Excellent', 3 => 'Good', 2 => 'Fair', 1 => 'Poor']; @endphp
<section class="sec" id="reviews">
  <div class="wrap">
    <div class="rail-head"><h2>What guests say</h2><a href="{{ route('feedback') }}" class="ul">Share your feedback</a></div>
    <div class="reviews">
      @foreach ($reviews as $r)
        <figure class="review">
          @if ($r->overall_rating)<span class="tag">{{ $stay[$r->overall_rating] }} stay</span>@endif
          <blockquote>{{ $r->liked }}</blockquote>
          <figcaption><b>{{ $r->name ?: 'A guest' }}</b>@if ($r->stay_date), {{ $r->stay_date }}@endif</figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>
@endif

@php $popup = $promotions->firstWhere('popup', true); @endphp
@if ($popup)
<aside class="promo-card {{ $popup->image ? '' : 'noimg' }}" id="promo-card" data-id="{{ $popup->id }}" aria-labelledby="pp-title" hidden>
  <button type="button" class="pp-x" data-close aria-label="Close offer">&times;</button>
  @if ($popup->image)<img src="{{ $img($popup->image) }}" alt="">@endif
  <div class="pp-body">
    <h2 id="pp-title">{{ $popup->title }}</h2>
    @if ($popup->tagline)<p>{{ $popup->tagline }}</p>@endif
    <a class="btn btn-sm" href="{{ $popup->url ?: '#search' }}" data-close>View offer</a>
  </div>
</aside>
@endif
@endsection