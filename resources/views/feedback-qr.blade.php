@extends('layouts.app')
@section('title', 'Feedback QR code')
@section('robots', 'noindex,nofollow')
@section('content')
<section class="sec"><div class="wrap qr-page">
  <div class="qr-card">
    <p class="foot-brand">{{ $hotel['name'] }}</p>
    <canvas id="qr" data-url="{{ $url }}" width="320" height="320" aria-label="QR code for the feedback form"></canvas>
    <p>Scan to share your feedback</p>
  </div>
  <div class="qr-actions">
    <p class="meta">Opens {{ $url }}. Generate this on the live website so guests' phones can reach it.</p>
    <button class="btn btn-dark" id="qr-print" type="button">Print</button>
    <a class="btn btn-line" id="qr-download" download="highlands-suites-feedback-qr.png" href="#">Download PNG</a>
  </div>
</div></section>
@endsection