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
    <a href="{{ route('home') }}#search" class="btn">Check dates</a>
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