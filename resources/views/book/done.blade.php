@extends('layouts.app')
@section('robots', 'noindex,nofollow')
@section('title', 'Booking '.$b->reference.' | '.$hotel['name'])
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">{{ $b->status === 'cancelled' ? 'Booking cancelled' : ($b->payment_status === 'paid' ? 'Booking confirmed' : 'Booking received') }}</h1>

  @if ($b->status === 'cancelled')
    <p class="ok err">This booking was cancelled.@if ($b->payment_status === 'paid') Our team will contact you about your refund, in line with our <a href="{{ route('terms') }}" class="ul">terms</a>.@endif</p>
  @elseif ($b->payment_status === 'paid')
    <p class="ok">Payment received. Your reference is <b>{{ $b->reference }}</b>. Please keep it for check-in.</p>
  @elseif (request('mpesa'))
    <p class="ok">Check your phone and enter your M-Pesa PIN. This page updates by itself. Your reference is <b>{{ $b->reference }}</b>.</p>
  @elseif (request('paid'))
    <p class="ok">Thank you. We are confirming your payment, so refresh this page in a moment. Your reference is <b>{{ $b->reference }}</b>.</p>
  @else
    <p class="ok">Your reference is <b>{{ $b->reference }}</b>. @if($stripe || $mpesa || $paypal) Pay now to confirm your apartment. @else We will contact you at {{ $b->email }} to confirm and arrange payment. @endif</p>
  @endif

  <dl class="reach">
    <div><dt>Apartment</dt><dd>{{ $b->room->name }}</dd></div>
    <div><dt>Stay</dt><dd>{{ $b->checkin->format('D j M Y') }} to {{ $b->checkout->format('D j M Y') }}, {{ $b->guests }} {{ Str::plural('guest', $b->guests) }}</dd></div>
    <div><dt>Total</dt><dd>KES {{ number_format($b->total) }}</dd></div>
  </dl>

  @error('phone')<p class="ok err">{{ $message }}</p>@enderror
  @error('paypal')<p class="ok err">{{ $message }}</p>@enderror
  @if (($stripe || $mpesa || $paypal) && $b->payment_status !== 'paid' && $b->status !== 'cancelled')
    <div class="pay-opts">
      @if ($mpesa)
        <form method="post" action="{{ route('pay.mpesa', $b->reference) }}" class="enq">@csrf
          <label>M-Pesa number<input name="phone" value="{{ old('phone', $b->phone) }}" inputmode="tel" required></label>
          <button class="btn btn-dark">Pay with M-Pesa</button>
        </form>
      @endif
      @if ($stripe)
        <form method="post" action="{{ route('pay.stripe', $b->reference) }}" class="enq">@csrf
          <p>Visa, Mastercard and other cards.</p>
          <button class="btn btn-dark">Pay with card</button>
        </form>
      @endif
      @if ($paypal)
        <form method="post" action="{{ route('pay.paypal', $b->reference) }}" class="enq">@csrf
          <p>PayPal charges in US dollars: about USD {{ $paypal }}.</p>
          <button class="btn btn-dark">Pay with PayPal</button>
        </form>
      @endif
    </div>
  @endif

  @if (request('mpesa') && $b->payment_status !== 'paid')
    <script>
      (function () {
        var t = setInterval(function () {
          fetch("{{ route('mpesa.status', $b->reference) }}").then(function (r) { return r.json(); }).then(function (d) {
            if (d.paid) { clearInterval(t); location.href = "{{ route('booking.show', $b->reference) }}"; }
          });
        }, 4000);
        setTimeout(function () { clearInterval(t); }, 180000);
      })();
    </script>
  @endif

  @if ($b->status !== 'cancelled' && ! $b->checkin->isBefore(today()))
    <form method="post" action="{{ route('booking.cancel', $b->reference) }}" class="cancel" onsubmit="return confirm('Cancel this booking?')">@csrf
      <button class="btn btn-line btn-sm">Cancel booking</button>
      <small>Refunds follow our <a href="{{ route('terms') }}" class="ul">terms</a>.</small>
    </form>
  @endif
</div></section>
@endsection