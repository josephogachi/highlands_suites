@extends('layouts.app')

@section('title', 'Contact | '.$hotel['name'])
@section('description', 'Call, email or send an enquiry to '.$hotel['name'].'.')

@section('content')
<section class="sec">
  <div class="wrap contact">
    <div>
      <h1 class="page-title">Contact</h1>
      <dl class="reach">
        <div><dt>Phone</dt><dd><a href="tel:{{ preg_replace('/\s+/', '', $hotel['phone']) }}">{{ $hotel['phone'] }}</a></dd></div>
        <div><dt>Email</dt><dd><a href="mailto:{{ $hotel['email'] }}">{{ $hotel['email'] }}</a></dd></div>
        @if ($hotel['address'])<div><dt>Address</dt><dd>{{ $hotel['address'] }}</dd></div>@endif
      </dl>
      @if ($hotel['map_embed'])
        <iframe class="map" src="{{ $hotel['map_embed'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map"></iframe>
      @endif
    </div>

    <form class="enq" method="post" action="{{ route('contact.send') }}">
      @csrf
      @if (session('sent'))<p class="ok">Thank you, we have your message and will reply soon.</p>@endif
      <label>Name<input name="name" value="{{ old('name') }}" required>@error('name')<small>{{ $message }}</small>@enderror</label>
      <label>Email<input type="email" name="email" value="{{ old('email') }}" required>@error('email')<small>{{ $message }}</small>@enderror</label>
      <label>Phone (optional)<input name="phone" value="{{ old('phone') }}"></label>
      <label>Message<textarea name="message" rows="5" required>{{ old('message') }}</textarea>@error('message')<small>{{ $message }}</small>@enderror</label>
      <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <button class="btn btn-dark">Send</button>
    </form>
  </div>
</section>
@endsection