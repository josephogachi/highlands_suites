@extends('layouts.app')
@section('title', 'Page not found')
@section('robots', 'noindex,nofollow')
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">Page not found</h1>
  <p class="sub">That page does not exist or has moved.</p>
  <a class="btn" href="{{ route('home') }}">Back to home</a>
</div></section>
@endsection