@extends('layouts.app')
@section('title', 'Confirm your password | '.$hotel['name'])
@section('robots', 'noindex,nofollow')
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">Confirm your password</h1>
  <form class="enq" method="post" action="{{ route('password.confirm.post') }}">@csrf
    <p>For security, please enter your password to open the payment settings.</p>
    <label>Password<input type="password" name="password" required autofocus>@error('password')<small>{{ $message }}</small>@enderror</label>
    <button class="btn btn-dark">Confirm</button>
  </form>
</div></section>
@endsection