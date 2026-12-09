<x-filament-panels::page>
@php
  $r = $this->report();
  $kes = fn ($n) => 'KES '.number_format($n);
  $dash = fn ($v, $suffix = '') => $v === null ? 'No data' : $v.$suffix;
@endphp

<style>
  .hs-report{display:grid;gap:1.5rem}
  .hs-filters{display:flex;flex-wrap:wrap;gap:.6rem;align-items:end}
  .hs-filters label{display:grid;gap:.2rem;font-size:.8rem;opacity:.75}
  .hs-filters input,.hs-filters button{padding:.45rem .7rem;border:1px solid rgba(128,128,128,.4);border-radius:8px;background:transparent;color:inherit;font:inherit}
  .hs-filters button{cursor:pointer}.hs-filters button:hover{background:rgba(128,128,128,.12)}
  .hs-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:1rem}
  .hs-card{border:1px solid rgba(128,128,128,.3);border-radius:12px;padding:1rem}
  .hs-card small{display:block;opacity:.7}.hs-card b{display:block;font-size:1.45rem;margin-top:.15rem}
  .hs-table{width:100%;border-collapse:collapse;font-size:.92rem}
  .hs-table th,.hs-table td{text-align:left;padding:.55rem .6rem;border-bottom:1px solid rgba(128,128,128,.25)}
  .hs-table th.n,.hs-table td.n{text-align:right}
  .hs-scroll{overflow-x:auto}
  .hs-note{font-size:.85rem;opacity:.7;margin-top:.5rem}
  .hs-comment{padding:.7rem 0;border-bottom:1px solid rgba(128,128,128,.25)}.hs-comment p{margin:.15rem 0}
  .hs-two{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:1.5rem}
</style>

<div class="hs-report" wire:poll.60s>
  <div class="hs-filters">
    <label>From<input type="date" wire:model.live="from"></label>
    <label>To<input type="date" wire:model.live="to"></label>
    @foreach (['today' => 'Today', '7' => 'Last 7 days', 'month' => 'This month', 'last' => 'Last month', 'year' => 'This year'] as $k => $label)
      <button type="button" wire:click="setRange('{{ $k }}')">{{ $label }}</button>
    @endforeach
  </div>

  <div class="hs-cards">
    <div class="hs-card"><small>Cash received</small><b>{{ $kes($r['cash']) }}</b><small>{{ $r['cashCount'] }} payments</small></div>
    <div class="hs-card"><small>Bookings made</small><b>{{ $r['made'] }}</b><small>{{ $r['pending'] }} waiting for payment</small></div>
    <div class="hs-card"><small>Occupancy</small><b>{{ $r['occupancy'] }}%</b><small>{{ $r['nightsSold'] }} nights sold</small></div>
    <div class="hs-card"><small>Average booking</small><b>{{ $kes($r['avgValue']) }}</b><small>Excluding cancelled</small></div>
    <div class="hs-card"><small>Cancelled</small><b>{{ $r['cancelled'] }}</b><small>Booked in this period</small></div>
    <div class="hs-card"><small>Refunds due</small><b>{{ $kes($r['refundsDue']->sum('total')) }}</b><small>{{ $r['refundsDue']->count() }} cancelled and paid (all time)</small></div>
  </div>

  <x-filament::section heading="Payments received by method">
    <div class="hs-scroll"><table class="hs-table">
      <thead><tr><th>Method</th><th class="n">Payments</th><th class="n">Amount</th></tr></thead>
      @forelse ($r['byMethod'] as $method => $row)
        <tr><td>{{ $method }}</td><td class="n">{{ $row['count'] }}</td><td class="n">{{ $kes($row['sum']) }}</td></tr>
      @empty
        <tr><td colspan="3">No payments in this period.</td></tr>
      @endforelse
    </table></div>
  </x-filament::section>

  <x-filament::section heading="Room performance">
    <div class="hs-scroll"><table class="hs-table">
      <thead><tr><th>Apartment</th><th class="n">Stays</th><th class="n">Nights sold</th><th class="n">Nights available</th><th class="n">Occupancy</th><th class="n">Booked value</th><th class="n">Average rate</th></tr></thead>
      @foreach ($r['rooms'] as $room)
        <tr><td>{{ $room['name'] }}</td><td class="n">{{ $room['stays'] }}</td><td class="n">{{ $room['nights'] }}</td><td class="n">{{ $room['available'] }}</td>
            <td class="n">{{ $room['occupancy'] }}%</td><td class="n">{{ $kes($room['value']) }}</td><td class="n">{{ $kes($room['rate']) }}</td></tr>
      @endforeach
    </table></div>
    <p class="hs-note">Counts confirmed bookings only. Booked value is the part of each booking that falls inside the dates above. Nights available is the number of apartments of that type times the days in the period.</p>
  </x-filament::section>

  <x-filament::section heading="Guest reviews ({{ $r['reviewCount'] }} in this period)">
    <div class="hs-two">
      <div class="hs-scroll"><table class="hs-table">
        <thead><tr><th>Service</th><th class="n">Average out of 5</th></tr></thead>
        @foreach ($r['five'] as $row)<tr><td>{{ $row['label'] }}</td><td class="n">{{ $dash($row['avg']) }}</td></tr>@endforeach
      </table></div>
      <div class="hs-scroll"><table class="hs-table">
        <thead><tr><th>Experience</th><th class="n">Average out of 4</th></tr></thead>
        @foreach ($r['four'] as $row)<tr><td>{{ $row['label'] }}</td><td class="n">{{ $dash($row['avg']) }}</td></tr>@endforeach
      </table></div>
    </div>
    <p class="hs-note">Overall stay:
      @foreach ($r['overall'] as $row){{ $row['label'] }} {{ $row['count'] }}@if(! $loop->last), @endif @endforeach.
      {{ $r['wantContact'] }} {{ \Illuminate\Support\Str::plural('guest', $r['wantContact']) }} asked to be contacted.</p>

    @forelse ($r['comments'] as $c)
      <div class="hs-comment">
        <b>{{ $c->name ?: 'A guest' }}</b> <small>{{ $c->created_at->format('j M Y') }}</small>
        @if ($c->liked)<p>Liked: {{ $c->liked }}</p>@endif
        @if ($c->improve)<p>Could be better: {{ $c->improve }}</p>@endif
      </div>
    @empty
      <p class="hs-note">No comments in this period.</p>
    @endforelse
  </x-filament::section>
</div>
</x-filament-panels::page>