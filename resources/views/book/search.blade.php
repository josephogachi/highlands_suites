@extends('layouts.app')
@section('robots', 'noindex,nofollow')
@section('title', 'Available apartments | '.$hotel['name'])
@section('content')
<section class="sec"><div class="wrap">
  <h1 class="page-title">Available apartments</h1>
  <p class="sub">{{ \Carbon\Carbon::parse($s['checkin'])->format('D j M') }} to {{ \Carbon\Carbon::parse($s['checkout'])->format('D j M Y') }}, {{ $s['nights'] }} {{ Str::plural('night', $s['nights']) }}, {{ $s['guests'] }} {{ Str::plural('guest', $s['guests']) }}. <a href="{{ route('home') }}#search" class="ul">Change</a></p>
  @if ($errors->any())<p class="ok err">{{ $errors->first() }}</p>@endif
  <div class="bk-list">
    @forelse ($rooms as $room)
      <article class="bk-row">
        <div><h3>{{ $room->name }}</h3><p class="meta">{{ $room->size }}, sleeps {{ $room->sleeps }}@if($room->free <= 2), only {{ $room->free }} left @endif</p></div>
        @if ($room->price > 0)
          <div class="bk-price"><b>KES {{ number_format($room->price * $s['nights']) }}</b><small>KES {{ number_format($room->price) }} a night</small></div>
          <a class="btn" href="{{ route('book.create', ['room' => $room->slug] + $s) }}">Select</a>
        @else
          <div class="bk-price"><small>Rate on request</small></div>
          <a class="btn btn-line" href="{{ route('contact') }}">Contact us</a>
        @endif
      </article>
    @empty
      <p>No apartments are free for those dates. Try other dates, or <a href="{{ route('contact') }}" class="ul">contact us</a>.</p>
    @endforelse
  </div>
</div></section>
@endsection