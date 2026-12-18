@extends('layouts.app')
@section('title', 'Unsubscribe | '.$hotel['name'])
@section('robots', 'noindex,nofollow')
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">Unsubscribe</h1>
  @if ($done || $contact->status === 'unsubscribed')
    <p class="ok" role="status">{{ $contact->email }} will no longer receive promotional emails from {{ $hotel['name'] }}. Emails about a booking you make with us are not affected.</p>
  @else
    <form class="enq" method="post" action="{{ route('unsubscribe.post', $contact->token) }}">@csrf
      <p>Stop promotional emails to <b>{{ $contact->email }}</b>?</p>
      <button class="btn btn-dark">Yes, unsubscribe me</button>
    </form>
  @endif
</div></section>
@endsection