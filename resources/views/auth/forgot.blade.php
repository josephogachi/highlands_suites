@extends('layouts.app')
@section('title', 'Forgot password | '.$hotel['name'])
@section('robots', 'noindex,nofollow')
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">Forgot your password?</h1>
  @if (session('status'))<p class="ok" role="status">{{ session('status') }}</p>@endif
  <form class="enq" method="post" action="{{ route('password.email') }}">@csrf
    <p>Enter your email and we will send you a link to choose a new password.</p>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<small>{{ $message }}</small>@enderror</label>
    <button class="btn btn-dark">Send reset link</button>
    <p><a href="{{ route('login') }}" class="ul">Back to sign in</a></p>
  </form>
</div></section>
@endsection