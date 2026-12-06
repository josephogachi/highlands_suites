@extends('layouts.app')

@section('title', $room['name'].' | '.$hotel['name'])
@section('description', $room['about'])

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
    <a href="{{ route('home') }}#book" class="btn">Check dates</a>
  </div>
  <div class="suite-photos">
    @foreach ($room['photos'] as $i => $photo)
      @php $has = file_exists(public_path('images/rooms/'.$photo)); @endphp
      <figure class="shot {{ $i === 0 ? 'shot-arch' : '' }} {{ $has ? '' : 'shot-empty' }}">
        @if ($has)
          <img src="{{ asset('images/rooms/'.$photo) }}" alt="{{ $room['name'] }}, photo {{ $i + 1 }}" loading="{{ $i ? 'lazy' : 'eager' }}">
        @endif
      </figure>
    @endforeach
  </div>
</article>
@endsection