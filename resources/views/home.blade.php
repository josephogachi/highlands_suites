@extends('layouts.app')

@section('content')
<section class="hero">
  <video class="hero-video" autoplay muted loop playsinline preload="auto" aria-hidden="true" @if(file_exists(public_path('images/hero-poster.jpg'))) poster="{{ asset('images/hero-poster.jpg') }}" @endif>
    <source src="{{ asset('video/hero.mp4') }}" type="video/mp4">
  </video>
  <div class="hero-shade"></div>
  <button type="button" class="pause-btn" data-pause="video" aria-label="Pause background video">Pause</button>
  <div class="wrap hero-in">
    <div class="hero-copy">
      <h1>Your own apartment, with a hotel downstairs.</h1>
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
      @foreach ($hotel['amenities'] as $a)
        @php $has = file_exists(public_path('images/amenities/'.$a['image'])); @endphp
        <figure class="amen {{ $has ? '' : 'empty' }}">
          @if ($has)<img src="{{ asset('images/amenities/'.$a['image']) }}" alt="{{ $a['name'] }}" loading="lazy">@endif
          <figcaption>{{ $a['name'] }}</figcaption>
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
  <div class="pool" @if(file_exists(public_path('images/pool.jpg'))) style="background-image:url('{{ asset('images/pool.jpg') }}')" @endif></div>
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