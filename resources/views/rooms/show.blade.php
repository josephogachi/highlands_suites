@extends('layouts.app')

@section('title', $room['name'].' | '.$hotel['name'])
@section('description', $room['about'])
@php $ogPhoto = collect($room->photos ?? [])->first(fn ($p) => Storage::disk('public')->exists($p)); @endphp
@if ($ogPhoto)@section('og_image', url(Storage::url($ogPhoto)))@endif
@push('head')
<script type="application/ld+json">
{!! json_encode(array_filter([
  '@context' => 'https://schema.org', '@type' => 'HotelRoom', 'name' => $room['name'], 'description' => $room['about'],
  'url' => url()->current(),
  'occupancy' => ['@type' => 'QuantitativeValue', 'maxValue' => (int) $room['sleeps']],
  'floorSize' => (int) $room['size'] ? ['@type' => 'QuantitativeValue', 'value' => (int) $room['size'], 'unitCode' => 'MTK'] : null,
  'image' => $ogPhoto ? url(Storage::url($ogPhoto)) : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<article class="suite">
  <div class="suite-info">
    <a href="{{ route('home') }}#rooms" class="back">All rooms</a>
    <h1>{{ $room['name'] }}</h1>
    <p class="suite-about">{{ $room['about'] }}</p>
    <dl class="facts">
      <div><dt>Size</dt><dd>{{ $room['size'] }}</dd></div>
      <div><dt>Sleeps</dt><dd>{{ $room['sleeps'] }}</dd></div>
      <div><dt>Beds</dt><dd>{{ $room['bed'] }}</dd></div>
    </dl>
    <ul class="feats">
      @foreach ($room['features'] as $f)<li>{{ $f }}</li>@endforeach
    </ul>
    <p class="suite-price">{{ $room['price'] ? 'From KES '.number_format($room['price']).' a night' : 'Rate on request' }}</p>
    <a href="{{ route('home') }}#search" class="btn">Check dates</a>
    @if ($hotel['whatsapp'])
      <div class="wa-ask">
        <p>Want to check availability with us directly?</p>
        <div class="wa-dates">
          <label>Arrive<input type="date" id="wa-in" min="{{ now()->toDateString() }}"></label>
          <label>Leave<input type="date" id="wa-out" min="{{ now()->addDay()->toDateString() }}"></label>
        </div>
        <a class="btn btn-wa" id="wa-link" target="_blank" rel="noopener" data-number="{{ $hotel['whatsapp'] }}" data-hotel="{{ $hotel['name'] }}" data-room="{{ $room['name'] }}"
           href="https://wa.me/{{ $hotel['whatsapp'] }}?text={{ urlencode('Hello '.$hotel['name'].', is the '.$room['name'].' available?') }}">Ask on WhatsApp</a>
      </div>
    @endif
  </div>
  <div class="suite-photos">
    @php $photos = collect($room->photos ?? [])->filter(fn ($p) => Storage::disk('public')->exists($p)); @endphp
    @forelse ($photos as $i => $photo)
      <figure class="shot {{ $loop->first ? 'shot-arch' : '' }}">
        <img src="{{ Storage::url($photo) }}" alt="{{ $room['name'] }}, photo {{ $i + 1 }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
      </figure>
    @empty
      <figure class="shot shot-arch shot-empty"></figure>
    @endforelse
  </div>
</article>
@endsection