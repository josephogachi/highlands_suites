@extends('layouts.app')
@section('title', 'Choose a new password | '.$hotel['name'])
@section('robots', 'noindex,nofollow')
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">Choose a new password</h1>
  <form class="enq" method="post" action="{{ route('password.update') }}">@csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <label>Email<input type="email" name="email" value="{{ old('email', $email) }}" required>@error('email')<small>{{ $message }}</small>@enderror</label>
    <label>New password (8 or more characters)<input type="password" name="password" required autofocus>@error('password')<small>{{ $message }}</small>@enderror</label>
    <label>Confirm new password<input type="password" name="password_confirmation" required></label>
    <button class="btn btn-dark">Change password</button>
  </form>
</div></section>
@endsection