@extends('layouts.app')
@section('title', 'Feedback | '.$hotel['name'])
@section('robots', 'noindex,nofollow')
@php
  $five = [5 => 'Excellent', 4 => 'Good', 3 => 'Fair', 2 => 'Poor', 1 => 'Very poor'];
  $four = [4 => 'Excellent', 3 => 'Good', 2 => 'Fair', 1 => 'Poor'];
  $aspects = ['room' => 'Room comfort and cleanliness', 'food' => 'Food and dining', 'service' => 'Customer service',
              'wifi' => 'Wifi and connectivity', 'location' => 'Location and accessibility', 'value' => 'Value for money'];
  $more = ['checkout' => 'How was your check-out process?', 'staff' => 'How satisfied are you with the staff?', 'overall' => 'How would you rate the overall stay?'];
@endphp
@section('content')
<section class="sec"><div class="wrap sum-one">
  <h1 class="page-title">Your opinion matters to us</h1>
  @if (session('sent'))
    <p class="ok">Thank you, we have your feedback.</p>
  @else
  <form class="enq" method="post" action="{{ route('feedback.store') }}">@csrf
    <p class="meta">Your details are optional.</p>
    <label>Name<input name="name" value="{{ old('name') }}"></label>
    <label>Date of stay<input name="stay_date" value="{{ old('stay_date') }}"></label>
    <label>Room number<input name="room_no" value="{{ old('room_no') }}"></label>
    <label>Contact phone<input name="phone" value="{{ old('phone') }}"></label>

    <h2>How would you rate our services?</h2>
    <div class="rate-wrap"><table class="rate">
      <thead><tr><th></th>@foreach ($five as $label)<th>{{ $label }}</th>@endforeach</tr></thead>
      @foreach ($aspects as $k => $label)
        <tr><th scope="row">{{ $label }}</th>@foreach ($five as $v => $l)<td><input type="radio" name="{{ $k }}_rating" value="{{ $v }}" aria-label="{{ $label }}: {{ $l }}" @checked(old($k.'_rating') == $v)></td>@endforeach</tr>
      @endforeach
    </table></div>

    <h2>Tell us more about your experience</h2>
    @foreach ($more as $k => $label)
      <fieldset class="opts"><legend>{{ $label }}</legend>
        @foreach ($four as $v => $l)<label class="chk"><input type="radio" name="{{ $k }}_rating" value="{{ $v }}" @checked(old($k.'_rating') == $v)> {{ $l }}</label>@endforeach
      </fieldset>
    @endforeach
    @error('overall_rating')<small>{{ $message }}</small>@enderror

    <label>What did you like most about your stay?<textarea name="liked" rows="3">{{ old('liked') }}</textarea></label>
    <label>What can we do better?<textarea name="improve" rows="3">{{ old('improve') }}</textarea></label>
    <label class="chk"><input type="checkbox" name="contact_me" value="1" @checked(old('contact_me'))> I would like to be contacted regarding my feedback.</label>
    <input type="text" name="hs_extra" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
    <button class="btn btn-dark">Send feedback</button>
  </form>
  @endif
</div></section>
@endsection