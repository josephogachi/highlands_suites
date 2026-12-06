@extends('layouts.app')

@section('content')
<section class="hero" id="top">
  <div class="hero-track">
    <div class="hero-copy">
      <h1>A day at Highlands, from first light to the last lounger.</h1>
      <p>Furnished apartments with a kitchen, a rooftop pool and someone at the desk all night.</p>
      <a href="#book" class="btn">Check dates</a>
    </div>
    <div class="window" role="img" aria-label="Sky over the rooftop changing from dawn to night as you scroll">
      <i class="sun"></i>
      <span class="clock" id="clock">6:00 am</span>
      <div class="skyline"></div>
    </div>
  </div>
</section>

<section class="rooms" id="rooms">
  <h2>Rooms</h2>
  @foreach ($hotel['rooms'] as $room)
  <a href="{{ route('room', $room['slug']) }}" class="room">
    <span class="room-name">{{ $room['name'] }}</span>
    <span class="room-note">{{ $room['note'] }}</span>
    <span class="room-size">{{ $room['size'] }}</span>
    <span class="room-price">{{ $room['price'] ? 'from KES '.number_format($room['price']) : 'Rate on request' }}</span>
  </a>
  @endforeach
</section>

<section class="amen" id="amenities">
  <h2>Upstairs and downstairs</h2>
  <dl>
    @foreach ($hotel['amenities'] as [$title, $text])
      <div><dt>{{ $title }}</dt><dd>{{ $text }}</dd></div>
    @endforeach
  </dl>
</section>

<section class="book" id="book">
  <h2>Pick your dates</h2>
  <form action="{{ route('book') }}" method="get">
    <label>Arrive<input type="date" name="checkin" required min="{{ now()->toDateString() }}"></label>
    <label>Leave<input type="date" name="checkout" required></label>
    <label>Guests<input type="number" name="guests" value="2" min="1" max="6" required></label>
    <button class="btn">See availability</button>
  </form>
</section>
@endsection