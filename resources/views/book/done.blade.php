@extends('layouts.app')
@section('title', 'Booking '.$b->reference.' | '.$hotel['name'])
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">{{ $b->payment_status === 'paid' ? 'Booking confirmed' : 'Booking received' }}</h1>

  @if ($b->payment_status === 'paid')
    <p class="ok">Payment received. Your reference is <b>{{ $b->reference }}</b>. Please keep it for check-in.</p>
  @elseif (request('paid'))
    <p class="ok">Thank you. We are confirming your payment, so refresh this page in a moment. Your reference is <b>{{ $b->reference }}</b>.</p>
  @else
    <p class="ok">Your reference is <b>{{ $b->reference }}</b>. @if($stripe) Pay now to confirm your apartment. @else We will contact you at {{ $b->email }} to confirm and arrange payment. @endif</p>
  @endif

  <dl class="reach">
    <div><dt>Apartment</dt><dd>{{ $b->room->name }}</dd></div>
    <div><dt>Stay</dt><dd>{{ $b->checkin->format('D j M Y') }} to {{ $b->checkout->format('D j M Y') }}, {{ $b->guests }} {{ Str::plural('guest', $b->guests) }}</dd></div>
    <div><dt>Total</dt><dd>KES {{ number_format($b->total) }}</dd></div>
  </dl>

  @if ($stripe && $b->payment_status !== 'paid' && $b->status !== 'cancelled')
    <form method="post" action="{{ route('pay.stripe', $b->reference) }}">@csrf
      <button class="btn btn-dark">Pay with card</button>
    </form>
  @endif
</div></section>
@endsection