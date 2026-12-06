@extends('layouts.app')
@section('title', 'Booking '.$b->reference.' | '.$hotel['name'])
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">Booking received</h1>
  <p class="ok">Your reference is <b>{{ $b->reference }}</b>. We have your request and will contact you at {{ $b->email }} to confirm and arrange payment.</p>
  <dl class="reach">
    <div><dt>Apartment</dt><dd>{{ $b->room->name }}</dd></div>
    <div><dt>Stay</dt><dd>{{ $b->checkin->format('D j M Y') }} to {{ $b->checkout->format('D j M Y') }}, {{ $b->guests }} {{ Str::plural('guest', $b->guests) }}</dd></div>
    <div><dt>Total</dt><dd>KES {{ number_format($b->total) }}</dd></div>
  </dl>
</div></section>
@endsection