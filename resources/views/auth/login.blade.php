@extends('layouts.app')
@section('title', 'Sign in | '.$hotel['name'])
@section('robots', 'noindex,nofollow')
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">Sign in</h1>
  @if (session('status'))<p class="ok" role="status">{{ session('status') }}</p>@endif
  <form class="enq" method="post" action="{{ route('login.post') }}">@csrf
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<small>{{ $message }}</small>@enderror</label>
    <label>Password<input type="password" name="password" required></label>
    <label class="chk"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
    <button class="btn btn-dark">Sign in</button>
    <p><a href="{{ route('password.request') }}" class="ul">Forgot your password?</a></p>
    <p>New here? <a href="{{ route('register') }}" class="ul">Create an account</a></p>
  </form>
</div></section>
@endsection