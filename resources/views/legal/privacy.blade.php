@extends('layouts.app')
@section('title', 'Privacy policy | '.$hotel['name'])
@section('description', 'How '.$hotel['name'].' collects, uses and protects your personal information.')
@section('content')
<section class="sec"><div class="wrap prose">
  <h1 class="page-title">Privacy policy</h1>
  <p class="meta">Last updated {{ $hotel['legal']['updated'] }}</p>

  <p>{{ $hotel['legal']['name'] }} ("we", "us") runs this website and the apartment hotel at {{ $hotel['address'] }}. This page explains what personal information we collect, why, and the choices you have under Kenya's Data Protection Act, 2019.</p>

  <h2>What we collect</h2>
  <ul>
    <li><b>Account details:</b> your name, email, phone number and password. Passwords are stored in scrambled form and we cannot read them.</li>
    <li><b>Booking details:</b> the apartment, dates, number of guests, your requests, and the status and method of payment.</li>
    <li><b>Messages:</b> what you send through the contact form.</li>
    <li><b>Feedback:</b> your ratings and comments. The name, room and phone fields on the feedback form are optional.</li>
  </ul>

  <h2>How we use it</h2>
  <p>To manage your booking and stay, take payment, contact you about your reservation, reply to your messages, and improve our service. We do not sell your information and we do not send marketing unless you ask for it.</p>

  <h2>Payments</h2>
  <p>Card payments are handled by Stripe and PayPal on their own secure pages, so we never see or store your card number. M-Pesa payments are processed by Safaricom, which receives your phone number and the amount. We keep only the payment status and the receipt or reference number.</p>

  <h2>Who else sees your information</h2>
  <p>Our payment providers (Stripe, PayPal and Safaricom M-Pesa), our website hosting and email providers, and authorities where the law requires. This website loads fonts from Google, and the contact page shows a Google map, so Google may receive your IP address when you open those pages.</p>

  <h2>Cookies</h2>
  <p>We use only the cookies the site needs to work: one that keeps you signed in and one that protects forms from misuse. We do not use advertising or tracking cookies.</p>

  <h2>How long we keep it</h2>
  <p>@if ($hotel['legal']['retention']){{ $hotel['legal']['retention'] }}@else We keep booking records for as long as needed for accounting and legal purposes, and other information until you ask us to delete it.@endif</p>

  <h2>Your rights</h2>
  <p>You may ask to see the information we hold about you, correct it, delete it, or object to how we use it. Email <a href="mailto:{{ $hotel['emails']['General enquiries'] }}" class="ul">{{ $hotel['emails']['General enquiries'] }}</a> and we will respond promptly. You also have the right to complain to the Office of the Data Protection Commissioner of Kenya.</p>

  <h2>Changes</h2>
  <p>If we change this policy we will update the date above.</p>
</div></section>
@endsection