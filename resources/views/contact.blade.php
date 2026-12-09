@extends('layouts.app')

@section('title', 'Contact | '.$hotel['name'])
@section('description', 'Call, email or send an enquiry to '.$hotel['name'].'.')

@section('content')
<section class="sec">
  <div class="wrap contact">
    <div>
      <h1 class="page-title">Contact</h1>
      @php $q = urlencode($hotel['address']); @endphp
      <dl class="reach">
        <div><dt>Phone</dt><dd><a href="tel:{{ preg_replace('/\s+/', '', $hotel['phone']) }}">{{ $hotel['phone'] }}</a></dd></div>
        @foreach ($hotel['emails'] as $label => $mail)
          <div><dt>{{ $label }}</dt><dd><a href="mailto:{{ $mail }}">{{ $mail }}</a></dd></div>
        @endforeach
        <div><dt>Address</dt><dd>{{ $hotel['address'] }}</dd></div>
      </dl>
      <iframe class="map" src="https://maps.google.com/maps?q={{ $q }}&z=16&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map of {{ $hotel['name'] }}"></iframe>
      <div class="dirs">
        <a class="btn btn-dark" href="https://www.google.com/maps/dir/?api=1&destination={{ $q }}" target="_blank" rel="noopener">Get directions</a>
        <a class="btn btn-line" href="https://waze.com/ul?q={{ $q }}&navigate=yes" target="_blank" rel="noopener">Open in Waze</a>
      </div>
    </div>

    <form class="enq" method="post" action="{{ route('contact.send') }}">
      @csrf
      @if (session('sent'))<p class="ok">Thank you, we have your message and will reply soon.</p>@endif
      <label>Name<input name="name" value="{{ old('name') }}" required>@error('name')<small>{{ $message }}</small>@enderror</label>
      <label>Email<input type="email" name="email" value="{{ old('email') }}" required>@error('email')<small>{{ $message }}</small>@enderror</label>
      <label>Phone (optional)<input name="phone" value="{{ old('phone') }}"></label>
      <label>Message<textarea name="message" rows="5" required>{{ old('message') }}</textarea>@error('message')<small>{{ $message }}</small>@enderror</label>
      <input type="text" name="hs_extra" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <button class="btn btn-dark">Send</button>
    </form>
  </div>
</section>
@endsection