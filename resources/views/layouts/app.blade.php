<!doctype html>
@php $hotel ??= config('hotel'); @endphp
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', $hotel['name'].' | '.$hotel['tagline'])</title>
<meta name="description" content="@yield('description', 'Furnished, serviced apartments with a rooftop pool, sky lounge, gym and restaurant. Book direct or on Booking.com.')">
<meta name="robots" content="@yield('robots', 'index,follow')">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="@yield('title', $hotel['name'].' | '.$hotel['tagline'])">
<meta property="og:description" content="@yield('description', $hotel['tagline'])">
<meta property="og:image" content="@yield('og_image', asset('images/logo.png'))">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org', '@type' => 'Hotel', 'name' => $hotel['name'], 'telephone' => $hotel['phone'],
  'email' => $hotel['email'], 'url' => url('/'), 'image' => asset('images/logo.png'),
  'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'PQ3R+X55, Chania Ave', 'addressLocality' => 'Nairobi', 'addressCountry' => 'KE'],
  'sameAs' => ($channels ?? collect())->pluck('url')->filter()->values(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@stack('head')
</head>
<body>
<div class="loader" id="loader" aria-hidden="true"><div class="loader-arch"><span></span></div></div>

<div class="topbar">
  <div class="wrap topbar-in">
    <a href="tel:{{ preg_replace('/\s+/', '', $hotel['phone']) }}">{{ $hotel['phone'] }}</a>
    <a href="mailto:{{ $hotel['email'] }}">{{ $hotel['email'] }}</a>
  </div>
</div>

<header class="head">
  <div class="wrap head-in">
    <a href="{{ route('home') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="{{ $hotel['name'] }}"></a>
    <button class="burger" id="burger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span></button>
    <nav class="menu" id="menu">
      <a href="{{ route('home') }}#rooms">Rooms</a>
      <a href="{{ route('home') }}#amenities">Amenities</a>
      <a href="{{ route('gallery') }}">Gallery</a>
      <a href="{{ route('contact') }}">Contact</a>
      @auth<a href="{{ route('account') }}">My bookings</a>@else<a href="{{ route('login') }}">Sign in</a>@endauth
      <div class="menu-btns">
        <a href="{{ route('home') }}#search" class="btn">Book now</a>
      </div>
    </nav>
  </div>
</header>

<main>@yield('content')</main>

<footer class="foot">
  <div class="wrap foot-grid">
    <div>
      <p class="foot-brand">{{ $hotel['name'] }}</p>
      <p class="foot-text">{{ $hotel['tagline'] }}</p>
      <p class="foot-text"><a href="tel:{{ preg_replace('/\s+/', '', $hotel['phone']) }}">{{ $hotel['phone'] }}</a><br><a href="mailto:{{ $hotel['email'] }}">{{ $hotel['email'] }}</a>@if($hotel['address'])<br>{{ $hotel['address'] }}@endif</p>
    </div>
    <div>
      <h4>Quick links</h4>
      <ul>
        <li><a href="{{ route('home') }}#rooms">Rooms</a></li>
        <li><a href="{{ route('home') }}#amenities">Amenities</a></li>
        <li><a href="{{ route('home') }}#offers">Offers</a></li>
        <li><a href="{{ route('gallery') }}">Gallery</a></li>
        <li><a href="{{ route('contact') }}">Contact</a></li>
      </ul>
    </div>
    @if ($channels->isNotEmpty())
    <div>
      <h4>Also find us on</h4>
      <ul class="chan">
        @foreach ($channels as $c)
          <li><a href="{{ $c->url ?: '#' }}" target="_blank" rel="noopener" aria-label="{{ $c->name }}">@if($c->logo)<img src="{{ Storage::url($c->logo) }}" alt="{{ $c->name }}" loading="lazy">@else{{ $c->name }}@endif</a></li>
        @endforeach
      </ul>
    </div>
    @endif
    @if ($payMethods)
    <div>
      <h4>Secure payments</h4>
      <ul class="pay">@foreach ($payMethods as $m)<li>{{ $m }}</li>@endforeach</ul>
      <p class="foot-text lock"><svg width="14" height="16" viewBox="0 0 14 16" aria-hidden="true"><path fill="currentColor" d="M3 6V4.5a4 4 0 0 1 8 0V6h1a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1zm2 0h4V4.5a2 2 0 0 0-4 0z"/></svg>Payments travel over an encrypted connection. Card details go straight to the payment provider and are never stored by us.</p>
    </div>
    @endif
  </div>
  <div class="wrap foot-base"><span>&copy; {{ date('Y') }} {{ $hotel['name'] }}</span><span><a href="{{ route('privacy') }}">Privacy policy</a> &nbsp; <a href="{{ route('terms') }}">Terms</a></span></div>
</footer>
</body>
</html>