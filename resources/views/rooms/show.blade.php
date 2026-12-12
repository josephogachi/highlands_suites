@extends('layouts.app')

@php
  $photos = $amenity->photoUrls();
  $cover  = $amenity->coverUrl();
  $all    = $photos ?: ($cover ? [$cover] : []);
  $few    = count($all) < 3;
  $others = $amenities->where('id', '!=', $amenity->id);
@endphp
@section('title', $amenity->name.' | '.$hotel['name'])
@section('description', $amenity->tagline ?: \Illuminate\Support\Str::limit($amenity->about, 150))
@if ($all)@section('og_image', url($all[0]))@endif

@section('content')
<section class="sec sec-tight"><div class="wrap">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="ul">Home</a> / <a href="{{ route('home') }}#amenities" class="ul">Amenities</a> / {{ $amenity->name }}</nav>
  <h1 class="page-title">{{ $amenity->name }}</h1>
  @if ($amenity->tagline)<p class="keyfacts"><span>{{ $amenity->tagline }}</span></p>@endif

  <div class="pgal" @if ($few) style="grid-template-columns:1fr;grid-template-rows:none;aspect-ratio:16/7" @endif>
    @foreach ($all as $i => $src)
      <button type="button" class="{{ $i >= 5 ? 'extra' : '' }}" data-lightbox data-full="{{ $src }}" data-caption="{{ $amenity->name }}, photo {{ $i + 1 }}">
        <img src="{{ $src }}" alt="{{ $amenity->name }}, photo {{ $i + 1 }}" loading="{{ $i ? 'lazy' : 'eager' }}">
      </button>
    @endforeach
    @if (! $all)<div class="tile" aria-hidden="true"></div>@endif
    @if (! $few)@for ($k = min(count($all), 5); $k < 5; $k++)<div class="tile" aria-hidden="true"></div>@endfor @endif
    @if (count($all) > 1)<button type="button" class="pgal-more" id="pgal-more">Show all photos ({{ count($all) }})</button>@endif
  </div>

  <div class="pdetail">
    <div>
      @if ($amenity->about)
        <h2>About</h2>
        <p class="suite-about" style="max-width:62ch">{!! nl2br(e($amenity->about)) !!}</p>
      @endif

      @if (! empty($amenity->features))
        <h2>Good to know</h2>
        <ul class="amen-list">
          @foreach ($amenity->features as $f)<li>@include('partials.amenity-icon', ['key' => null]){{ $f }}</li>@endforeach
        </ul>
      @endif

      @if ($others->isNotEmpty())
        <h2>More at {{ $hotel['name'] }}</h2>
        <ul class="amen-list">
          @foreach ($others as $o)<li>@include('partials.amenity-icon', ['key' => null])<a href="{{ route('amenity', $o->slug) }}" class="ul">{{ $o->name }}</a></li>@endforeach
        </ul>
      @endif
    </div>

    <aside class="book-card">
      @if ($amenity->hours)
        <div><small class="meta">Opening hours</small><p class="suite-price" style="font-size:1.1rem">{{ $amenity->hours }}</p></div>
      @endif
      <a class="btn btn-dark" href="{{ route('home') }}#search">Check apartment availability</a>
      <a class="btn btn-line" href="{{ route('contact') }}">Contact us</a>
      @if ($hotel['whatsapp'])
        <a class="btn btn-wa" target="_blank" rel="noopener"
           href="https://wa.me/{{ $hotel['whatsapp'] }}?text={{ urlencode('Hello '.$hotel['name'].', I would like to ask about the '.$amenity->name.'.') }}">Ask on WhatsApp</a>
      @endif
    </aside>
  </div>
</div></section>

<dialog class="lightbox" id="lightbox">
  <button type="button" class="lb-close" aria-label="Close">&times;</button>
  <button type="button" class="lb-nav lb-prev" aria-label="Previous">&lsaquo;</button>
  <figure><img alt=""><figcaption></figcaption></figure>
  <button type="button" class="lb-nav lb-next" aria-label="Next">&rsaquo;</button>
</dialog>
@endsection