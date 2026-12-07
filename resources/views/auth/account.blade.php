@extends('layouts.app')
@section('title', 'My bookings | '.$hotel['name'])
@section('robots', 'noindex,nofollow')
@section('content')
<section class="sec"><div class="wrap">
  <div class="rail-head"><h1 class="page-title">My bookings</h1>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-line btn-sm">Sign out</button></form>
  </div>
  <div class="bk-list">
    @forelse ($bookings as $b)
      <a class="bk-row" href="{{ route('booking.show', $b->reference) }}">
        <div><h3>{{ $b->room->name }}</h3><p class="meta">{{ $b->checkin->format('j M Y') }} to {{ $b->checkout->format('j M Y') }}, {{ $b->reference }}</p></div>
        <div class="bk-price"><b>KES {{ number_format($b->total) }}</b><small>{{ ucfirst($b->status) }}, {{ $b->payment_status }}</small></div>
      </a>
    @empty
      <p>No bookings yet. <a href="{{ route('home') }}#search" class="ul">Check availability</a></p>
    @endforelse
  </div>
</div></section>
@endsection