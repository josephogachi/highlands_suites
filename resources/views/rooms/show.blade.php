@extends('layouts.app')

@section('title', $room['name'].' | '.$hotel['name'])
@section('description', $room['about'])
@php
  $photos = collect($room->photos ?? [])->filter(fn ($p) => Storage::disk('public')->exists($p))->values();
  $video  = $room->video && Storage::disk('public')->exists($room->video) ? Storage::url($room->video) : null;
  $poster = $room->thumbnail && Storage::disk('public')->exists($room->thumbnail) ? Storage::url($room->thumbnail) : null;
  $slots  = 5 - ($video ? 1 : 0);
  $opts   = $hotel['amenity_options'];
@endphp
@if ($photos->isNotEmpty())@section('og_image', url(Storage::url($photos[0])))@endif
@push('head')
<script type="application/ld+json">
{!! json_encode(array_filter([
  '@context' => 'https://schema.org', '@type' => 'HotelRoom', 'name' => $room['name'], 'description' => $room['about'],
  'url' => url()->current(),
  'occupancy' => ['@type' => 'QuantitativeValue', 'maxValue' => (int) $room['sleeps']],
  'floorSize' => (int) $room['size'] ? ['@type' => 'QuantitativeValue', 'value' => (int) $room['size'], 'unitCode' => 'MTK'] : null,
  'image' => $photos->isNotEmpty() ? url(Storage::url($photos[0])) : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<section class="sec sec-tight"><div class="wrap">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="ul">Home</a> / <a href="{{ route('home') }}#rooms" class="ul">Rooms</a> / {{ $room['name'] }}</nav>
  <h1 class="page-title">{{ $room['name'] }}</h1>
  <p class="keyfacts"><span>{{ $room['size'] }}</span><span>Sleeps {{ $room['sleeps'] }}</span><span>{{ $room['bed'] }}</span></p>

  <div class="pgal">
    @if ($video)
      <div class="tile"><video autoplay muted loop playsinline preload="metadata" @if($poster) poster="{{ $poster }}" @endif aria-label="{{ $room['name'] }} video"><source src="{{ $video }}" type="video/mp4"></video></div>
    @endif
    @foreach ($photos as $i => $photo)
      <button type="button" class="{{ $i >= $slots ? 'extra' : '' }}" data-lightbox data-full="{{ Storage::url($photo) }}" data-caption="{{ $room['name'] }}, photo {{ $i + 1 }}">
        <img src="{{ Storage::url($photo) }}" alt="{{ $room['name'] }}, photo {{ $i + 1 }}" loading="{{ $i ? 'lazy' : 'eager' }}">
      </button>
    @endforeach
    @for ($k = ($video ? 1 : 0) + min($photos->count(), $slots); $k < 5; $k++)<div class="tile" aria-hidden="true"></div>@endfor
    @if ($photos->isNotEmpty())<button type="button" class="pgal-more" id="pgal-more">Show all photos ({{ $photos->count() }})</button>@endif
  </div>

  <div class="pdetail">
    <div>
      <h2>About this apartment</h2>
      <p class="suite-about">{{ $room['about'] }}</p>

      <h2>What this apartment offers</h2>
      <ul class="amen-list">
        @foreach ($room['features'] ?? [] as $f)
          <li>@include('partials.amenity-icon', ['key' => isset($opts[$f]) ? $f : null]){{ $opts[$f] ?? $f }}</li>
        @endforeach
      </ul>

      <h2>Around the building</h2>
      <ul class="amen-list">
        @foreach ([['pool', 'Rooftop swimming pool'], ['gym', 'Gym'], ['kitchen', 'Restaurant and room service']] as [$k, $label])
          <li>@include('partials.amenity-icon', ['key' => $k]){{ $label }}</li>
        @endforeach
      </ul>
    </div>

    <aside class="book-card">
      <p class="suite-price">{{ $room['price'] ? 'KES '.number_format($room['price']) : 'Rate on request' }}@if($room['price'])<small> a night</small>@endif</p>
      <form class="book-card-form" action="{{ route('book.search') }}" method="get">
        <label>Check-in<input type="date" name="checkin" id="checkin" required min="{{ now()->toDateString() }}"></label>
        <label>Check-out<input type="date" name="checkout" id="checkout" required min="{{ now()->addDay()->toDateString() }}"></label>
        <label>Guests<input type="number" name="guests" value="2" min="1" max="{{ $room['sleeps'] }}" required></label>
        <button class="btn btn-dark">Check availability</button>
      </form>
      @if ($hotel['whatsapp'])
        <a class="btn btn-wa" id="wa-link" target="_blank" rel="noopener" data-number="{{ $hotel['whatsapp'] }}" data-hotel="{{ $hotel['name'] }}" data-room="{{ $room['name'] }}"
           href="https://wa.me/{{ $hotel['whatsapp'] }}?text={{ urlencode('Hello '.$hotel['name'].', is the '.$room['name'].' available?') }}">Ask on WhatsApp</a>
        <small class="meta">Pick dates above and we will include them in your message.</small>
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