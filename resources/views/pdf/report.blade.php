@php
  $kes = fn ($n) => 'KES '.number_format($n);
  $titles = ['full' => 'Management report', 'payments' => 'Payments and sales', 'rooms' => 'Room performance', 'reviews' => 'Guest reviews', 'bookings' => 'Bookings list'];
  $show = fn (string ...$types) => $type === 'full' || in_array($type, $types, true);
@endphp
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<style>
  @page { margin: 34px 34px 46px 34px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1f1512; }
  table { width: 100%; border-collapse: collapse; }
  .head td { vertical-align: middle; }
  .brand { background: #3b1d17; height: 6px; margin: 10px 0 14px; }
  .title { font-size: 20px; color: #3b1d17; margin: 0; }
  .muted { color: #6b5f5a; }
  h2 { font-size: 13px; color: #3b1d17; border-bottom: 2px solid #c79a3e; padding-bottom: 3px; margin: 22px 0 8px; }
  .cards td { width: 33.3%; padding: 0 4px 8px 0; }
  .card { border: 1px solid #d9d0c3; padding: 8px 10px; }
  .card small { color: #6b5f5a; font-size: 8.5px; }
  .card b { display: block; font-size: 15px; margin: 2px 0; color: #3b1d17; }
  .t th { background: #3b1d17; color: #ffffff; text-align: left; padding: 5px 6px; font-size: 8.5px; }
  .t td { padding: 5px 6px; border-bottom: 1px solid #e6dfd4; }
  .n { text-align: right; }
  .comment { border-bottom: 1px solid #e6dfd4; padding: 6px 0; }
  .note { color: #6b5f5a; font-size: 8.5px; margin-top: 6px; }
</style>
</head>
<body>

<table class="head">
  <tr>
    <td style="width:90px">@if ($logo)<img src="{{ $logo }}" style="height:46px">@endif</td>
    <td>
      <p class="title">{{ $titles[$type] ?? 'Report' }}</p>
      <span class="muted">{{ $hotel['name'] }}, {{ $hotel['address'] }}</span>
    </td>
    <td class="n muted">
      Period: {{ $from->format('j M Y') }} to {{ $to->format('j M Y') }}<br>
      Generated {{ now()->format('j M Y, H:i') }}
    </td>
  </tr>
</table>
<div class="brand"></div>

@if ($show('payments'))
  <table class="cards">
    <tr>
      <td><div class="card"><small>Cash received</small><b>{{ $kes($r['cash']) }}</b><small>{{ $r['cashCount'] }} payments</small></div></td>
      <td><div class="card"><small>Bookings made</small><b>{{ $r['made'] }}</b><small>{{ $r['pending'] }} waiting for payment</small></div></td>
      <td><div class="card"><small>Occupancy</small><b>{{ $r['occupancy'] }}%</b><small>{{ $r['nightsSold'] }} nights sold</small></div></td>
    </tr>
    <tr>
      <td><div class="card"><small>Average booking</small><b>{{ $kes($r['avgValue']) }}</b><small>Excluding cancelled</small></div></td>
      <td><div class="card"><small>Cancelled</small><b>{{ $r['cancelled'] }}</b><small>Booked in this period</small></div></td>
      <td><div class="card"><small>Refunds due</small><b>{{ $kes($r['refundsDue']->sum('total')) }}</b><small>{{ $r['refundsDue']->count() }} cancelled and paid</small></div></td>
    </tr>
  </table>

  <h2>Payments received by method</h2>
  <table class="t">
    <tr><th>Method</th><th class="n">Payments</th><th class="n">Amount</th></tr>
    @forelse ($r['byMethod'] as $method => $row)
      <tr><td>{{ $method }}</td><td class="n">{{ $row['count'] }}</td><td class="n">{{ $kes($row['sum']) }}</td></tr>
    @empty
      <tr><td colspan="3">No payments in this period.</td></tr>
    @endforelse
  </table>
@endif

@if ($show('rooms'))
  <h2>Room performance</h2>
  <table class="t">
    <tr><th>Apartment</th><th class="n">Stays</th><th class="n">Nights sold</th><th class="n">Nights available</th><th class="n">Occupancy</th><th class="n">Booked value</th><th class="n">Average rate</th></tr>
    @foreach ($r['rooms'] as $room)
      <tr><td>{{ $room['name'] }}</td><td class="n">{{ $room['stays'] }}</td><td class="n">{{ $room['nights'] }}</td><td class="n">{{ $room['available'] }}</td>
          <td class="n">{{ $room['occupancy'] }}%</td><td class="n">{{ $kes($room['value']) }}</td><td class="n">{{ $kes($room['rate']) }}</td></tr>
    @endforeach
  </table>
  <p class="note">Confirmed bookings only. Booked value is the part of each booking that falls inside the period. Nights available is the number of apartments of that type times the days in the period.</p>
@endif

@if ($show('reviews'))
  <h2>Guest reviews ({{ $r['reviewCount'] }} in this period)</h2>
  <table class="t">
    <tr><th>Service</th><th class="n">Average out of 5</th></tr>
    @foreach ($r['five'] as $row)<tr><td>{{ $row['label'] }}</td><td class="n">{{ $row['avg'] ?? 'No data' }}</td></tr>@endforeach
  </table>
  <br>
  <table class="t">
    <tr><th>Experience</th><th class="n">Average out of 4</th></tr>
    @foreach ($r['four'] as $row)<tr><td>{{ $row['label'] }}</td><td class="n">{{ $row['avg'] ?? 'No data' }}</td></tr>@endforeach
  </table>
  <p class="note">
    Overall stay: @foreach ($r['overall'] as $row){{ $row['label'] }} {{ $row['count'] }}@if (! $loop->last), @endif @endforeach.
    {{ $r['wantContact'] }} {{ \Illuminate\Support\Str::plural('guest', $r['wantContact']) }} asked to be contacted.
  </p>

  <h2>Comments</h2>
  @forelse (($type === 'reviews' ? $r['commentsAll'] : $r['comments']) as $c)
    <div class="comment">
      <b>{{ $c->name ?: 'A guest' }}</b> <span class="muted">{{ $c->created_at->format('j M Y') }}</span>
      @if ($c->liked)<div>Liked: {{ $c->liked }}</div>@endif
      @if ($c->improve)<div>Could be better: {{ $c->improve }}</div>@endif
    </div>
  @empty
    <p class="note">No comments in this period.</p>
  @endforelse
@endif

@if ($type === 'bookings')
  <h2>Bookings ({{ $bookings->count() }})</h2>
  <table class="t">
    <tr><th>Reference</th><th>Apartment</th><th>Guest</th><th>Check-in</th><th>Check-out</th><th class="n">Total</th><th>Status</th><th>Payment</th></tr>
    @forelse ($bookings as $b)
      <tr><td>{{ $b->reference }}</td><td>{{ $b->room->name }}</td><td>{{ $b->name }}</td><td>{{ $b->checkin->format('j M Y') }}</td><td>{{ $b->checkout->format('j M Y') }}</td>
          <td class="n">{{ $kes($b->total) }}</td><td>{{ ucfirst($b->status) }}</td><td>{{ ucfirst($b->payment_status) }}</td></tr>
    @empty
      <tr><td colspan="8">No bookings in this period.</td></tr>
    @endforelse
  </table>
@endif

</body>
</html>