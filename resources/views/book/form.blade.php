@extends('layouts.app')
@section('robots', 'noindex,nofollow')
@section('title', 'Your details | '.$hotel['name'])
@section('content')
<section class="sec"><div class="wrap contact">
  <form class="enq" method="post" action="{{ route('book.store', $room->slug) }}">
    @csrf
    <h1 class="page-title">Your details</h1>
    @foreach (['checkin', 'checkout', 'guests'] as $k)<input type="hidden" name="{{ $k }}" value="{{ $s[$k] }}">@endforeach
    <label>Full name<input name="name" value="{{ old('name', auth()->user()->name) }}" required>@error('name')<small>{{ $message }}</small>@enderror</label>
    <label>Email<input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>@error('email')<small>{{ $message }}</small>@enderror</label>
    <label>Phone<input name="phone" value="{{ old('phone', auth()->user()->phone) }}" required>@error('phone')<small>{{ $message }}</small>@enderror</label>
    <label>Requests (optional)<textarea name="notes" rows="3">{{ old('notes') }}</textarea></label>
    <button class="btn btn-dark">Confirm booking</button>
  </form>
  <aside class="sum">
    <h2>{{ $room->name }}</h2>
    <dl class="reach">
      <div><dt>Check-in</dt><dd>{{ \Carbon\Carbon::parse($s['checkin'])->format('D j M Y') }}</dd></div>
      <div><dt>Check-out</dt><dd>{{ \Carbon\Carbon::parse($s['checkout'])->format('D j M Y') }}</dd></div>
      <div><dt>{{ $s['nights'] }} {{ Str::plural('night', $s['nights']) }} at KES {{ number_format($room->price) }}</dt><dd>KES {{ number_format($total) }}</dd></div>
    </dl>
  </aside>
</div></section>
@endsection