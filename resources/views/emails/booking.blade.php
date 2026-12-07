@php
  $copy = [
    'received'  => ['Booking received', 'We have your booking request and are holding your apartment. Pay online to confirm it.'],
    'confirmed' => ['Booking confirmed', 'Your payment was received and your booking is confirmed. We look forward to welcoming you.'],
    'cancelled' => ['Booking cancelled', 'Your booking has been cancelled.'.($booking->payment_status === 'paid' ? ' Our team will contact you about your refund, in line with our terms.' : '')],
  ][$kind];
  $row = 'padding:8px 0;border-bottom:1px solid #e6dfd4;';
@endphp
<!doctype html>
<html><body style="margin:0;background:#f2ede4;font-family:Arial,Helvetica,sans-serif;color:#1f1512;line-height:1.5">
<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px 12px">
  <table width="560" cellpadding="0" cellspacing="0" style="max-width:100%;background:#ffffff;border-radius:10px;overflow:hidden">
    <tr><td style="background:#3b1d17;color:#e8cf9d;padding:20px 28px;font-size:20px">{{ $hotel['name'] }}</td></tr>
    <tr><td style="padding:28px">
      <h1 style="font-size:22px;margin:0 0 14px">{{ $copy[0] }}</h1>
      <p>Hello {{ $booking->name }},</p>
      <p>{{ $copy[1] }}</p>
      <table width="100%" cellpadding="0" cellspacing="0" style="margin:18px 0;font-size:15px">
        <tr><td style="{{ $row }}color:#6b5f5a">Reference</td><td style="{{ $row }}" align="right"><b>{{ $booking->reference }}</b></td></tr>
        <tr><td style="{{ $row }}color:#6b5f5a">Apartment</td><td style="{{ $row }}" align="right">{{ $booking->room->name }}</td></tr>
        <tr><td style="{{ $row }}color:#6b5f5a">Check-in</td><td style="{{ $row }}" align="right">{{ $booking->checkin->format('D j M Y') }}</td></tr>
        <tr><td style="{{ $row }}color:#6b5f5a">Check-out</td><td style="{{ $row }}" align="right">{{ $booking->checkout->format('D j M Y') }}</td></tr>
        <tr><td style="{{ $row }}color:#6b5f5a">Guests</td><td style="{{ $row }}" align="right">{{ $booking->guests }}</td></tr>
        <tr><td style="padding:8px 0;color:#6b5f5a">Total</td><td style="padding:8px 0" align="right"><b>KES {{ number_format($booking->total) }}</b></td></tr>
      </table>
      @if ($kind !== 'cancelled')
        <p><a href="{{ route('booking.show', $booking->reference) }}" style="display:inline-block;background:#3b1d17;color:#e8cf9d;text-decoration:none;padding:12px 22px;border-radius:8px">{{ $kind === 'received' ? 'View booking and pay' : 'View booking' }}</a></p>
      @endif
      <p style="font-size:14px;color:#6b5f5a">Questions? Call {{ $hotel['phone'] }} or reply to this email.<br>{{ $hotel['address'] }}</p>
    </td></tr>
  </table>
</td></tr></table>
</body></html>