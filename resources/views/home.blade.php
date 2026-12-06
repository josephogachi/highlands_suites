@extends('layouts.app')

@section('content')
<section class="hero">
  <video class="hero-video" autoplay muted loop playsinline preload="auto" aria-hidden="true">
    <source src="{{ asset('video/hero.mp4') }}" type="video/mp4">
  </video>
  <div class="hero-shade"></div>
  <div class="wrap hero-in">
    <div class="hero-copy">
      <h1>Your own apartment, with a hotel downstairs.</h1>
      <p>Furnished, serviced apartments with a rooftop pool, sky lounge, gym and restaurant.</p>
      <a href="#search" class="btn">Check availability</a>
    </div>
  </div>
</section>

<section class="search-wrap" id="search">
  <div class="wrap">
    <form class="search" action="{{ route('book') }}" method="get">
      <label>Check-in<input type="date" name="checkin" id="checkin" required min="{{ now()->toDateString() }}"></label>
      <label>Check-out<input type="date" name="checkout" id="checkout" required min="{{ now()->addDay()->toDateString() }}"></label>
      <label>Guests<input type="number" name="guests" value="2" min="1" max="6" required></label>
      <button class="btn btn-dark">Search</button>
    </form>
  </div>
</section>

<section class="sec" id="rooms">
  <div class="wrap">
    <h2>Rooms and apartments</h2>
    <p class="sub">Every apartment is furnished and serviced daily.</p>
    <div class="cards">
      @foreach ($hotel['rooms'] as $room)
        @php $img = $room['photos'][0] ?? null; $has = $img && file_exists(public_path('images/rooms/'.$img)); @endphp
        <article class="card">
          <a href="{{ route('room', $room['slug']) }}" class="card-img {{ $has ? '' : 'empty' }}">
            @if ($has)<img src="{{ asset('images/rooms/'.$img) }}" alt="{{ $room['name'] }}" loading="lazy">@endif
          </a>
          <div class="card-body">
            <h3><a href="{{ route('room', $room['slug']) }}">{{ $room['name'] }}</a></h3>
            <p class="meta">{{ $room['size'] }}, sleeps {{ $room['sleeps'] }}</p>
            <ul class="ticks">
              @foreach (array_slice($room['features'], 0, 3) as $f)<li>{{ $f }}</li>@endforeach
            </ul>
            <div class="card-foot">
              <span class="price">{{ $room['price'] ? 'From KES '.number_format($room['price']) : 'Rate on request' }}</span>
              <a href="{{ route('room', $room['slug']) }}" class="btn btn-sm">See room</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>

<section class="sec sec-tint" id="facilities">
  <div class="wrap">
    <h2>Facilities</h2>
    <ul class="facil">
      @foreach ($hotel['amenities'] as [$title, $text])
        <li><b>{{ $title }}</b><span>{{ $text }}</span></li>
      @endforeach
    </ul>
  </div>
</section>
@endsection