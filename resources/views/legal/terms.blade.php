@extends('layouts.app')
@section('title', 'Terms and conditions | '.$hotel['name'])
@section('description', 'Booking, payment and stay terms for '.$hotel['name'].'.')
@section('content')
<section class="sec"><div class="wrap prose">
  <h1 class="page-title">Terms and conditions</h1>
  <p class="meta">Last updated {{ $hotel['legal']['updated'] }}</p>

  <h2>Bookings</h2>
  <p>You need an account to book. A booking is held for you once you submit it and is confirmed when payment is received. Your booking reference identifies your reservation, so please keep it. You must give accurate details and be at least 18 years old.</p>

  <h2>Prices and payment</h2>
  <p>Prices are shown in Kenya shillings (KES) for the whole stay. You can pay by M-Pesa or by card. PayPal charges in US dollars, so the total is converted at the rate shown before you pay, and your bank or PayPal may add its own fees.</p>

  <h2>Check-in and check-out</h2>
  <p>@if ($hotel['legal']['check_in'] || $hotel['legal']['check_out'])
    @if ($hotel['legal']['check_in'])Check-in is from {{ $hotel['legal']['check_in'] }}. @endif
    @if ($hotel['legal']['check_out'])Check-out is by {{ $hotel['legal']['check_out'] }}. @endif
  @else Please contact us for check-in and check-out times. @endif
  Please bring a valid ID or passport for registration.</p>

  <h2>Cancellations and changes</h2>
  <p>@if ($hotel['legal']['cancellation']){{ $hotel['legal']['cancellation'] }}@else To change or cancel a booking, contact <a href="mailto:{{ $hotel['emails']['Reservations'] }}" class="ul">{{ $hotel['emails']['Reservations'] }}</a> as early as you can. Refunds depend on how close the change is to your arrival date.@endif</p>

  <h2>During your stay</h2>
  <p>Please look after the apartment and respect other guests and neighbours. You are responsible for damage you or your visitors cause. We may ask a guest to leave, without refund, for serious or repeated breaches or conduct that endangers others. The number of people staying must not exceed the number booked.</p>

  <h2>Our responsibility</h2>
  <p>We take care of your comfort and safety, but we are not liable for loss of or damage to belongings left in apartments or common areas, or for events outside our control, except where the law says otherwise. Nothing here limits your rights under Kenyan consumer law.</p>

  <h2>Privacy</h2>
  <p>How we handle your information is explained in our <a href="{{ route('privacy') }}" class="ul">privacy policy</a>.</p>

  <h2>Law</h2>
  <p>These terms are governed by the laws of Kenya, and the Kenyan courts have jurisdiction over any dispute.</p>

  <h2>Contact</h2>
  <p>{{ $hotel['legal']['name'] }}, {{ $hotel['address'] }}. <a href="mailto:{{ $hotel['emails']['General enquiries'] }}" class="ul">{{ $hotel['emails']['General enquiries'] }}</a></p>
</div></section>
@endsection