<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', $hotel['name'].' | '.$hotel['tagline'])</title>
<meta name="description" content="@yield('description', 'Furnished, serviced apartments with a rooftop pool, sky lounge, gym and restaurant. Book direct or on Booking.com.')">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="{{ $hotel['name'] }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500&family=Figtree:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script type="application/ld+json">
{!! json_encode(['@context'=>'https://schema.org','@type'=>'Hotel','name'=>$hotel['name'],'telephone'=>$hotel['phone'],'email'=>$hotel['email'],'url'=>url('/')], JSON_UNESCAPED_SLASHES) !!}
</script>
</head>
<body>
<div class="loader" id="loader" aria-hidden="true"><div class="loader-arch"><span></span></div></div>
<header class="bar">
  <a href="{{ route('home') }}" class="brand" aria-label="{{ $hotel['name'] }}"><b>Highlands</b> Suites</a>
  <nav>
    <a href="#rooms">Rooms</a><a href="#amenities">Amenities</a><a href="#book" class="btn-sm">Book</a>
  </nav>
</header>
<main>@yield('content')</main>
<footer class="foot">
  <p>{{ $hotel['name'] }}</p>
  <p>{{ $hotel['phone'] }}<br>{{ $hotel['email'] }}</p>
</footer>
<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>