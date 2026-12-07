@extends('layouts.app')
@section('title', 'Create account | '.$hotel['name'])
@section('robots', 'noindex,nofollow')
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">Create an account</h1>
  <form class="enq" method="post" action="{{ route('register.post') }}">@csrf
    <label>Full name<input name="name" value="{{ old('name') }}" required>@error('name')<small>{{ $message }}</small>@enderror</label>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required>@error('email')<small>{{ $message }}</small>@enderror</label>
    <label>Phone<input name="phone" value="{{ old('phone') }}" required>@error('phone')<small>{{ $message }}</small>@enderror</label>
    <label>Password (8 or more characters)<input type="password" name="password" required>@error('password')<small>{{ $message }}</small>@enderror</label>
    <label>Confirm password<input type="password" name="password_confirmation" required></label>
    <p class="meta">By creating an account you agree to our <a href="{{ route('terms') }}" class="ul">terms</a> and <a href="{{ route('privacy') }}" class="ul">privacy policy</a>.</p>
    <button class="btn btn-dark">Create account</button>
    <p>Already registered? <a href="{{ route('login') }}" class="ul">Sign in</a></p>
  </form>
</div></section>
@endsection