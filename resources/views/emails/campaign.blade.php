<!doctype html>
<html>
<head>
<meta charset="utf-8">
<style>
  img{max-width:100%;height:auto}
  a{color:#3b1d17}
  .ft a{color:#e8cf9d !important}
  .ft p{margin:0 0 .6em}
</style>
</head>
<body style="margin:0;background:#f2ede4;font-family:Arial,Helvetica,sans-serif;color:#1f1512;line-height:1.6">
@if ($preheader)<div style="display:none;max-height:0;overflow:hidden;opacity:0">{{ $preheader }}</div>@endif
<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px 12px">
  <table width="600" cellpadding="0" cellspacing="0" style="max-width:100%;background:#ffffff;border-radius:10px;overflow:hidden">
    <tr><td style="background:#3b1d17;padding:18px 28px"><img src="{{ asset('images/logo.png') }}" alt="{{ $hotel['name'] }}" height="48" style="display:block;height:48px;width:auto;border:0"></td></tr>
    <tr><td style="padding:28px;font-size:16px">
      {!! $html !!}
    </td></tr>
    <tr><td class="ft" style="background:#0b2b33;color:#e8cf9d;padding:20px 28px;font-size:13px">
      @if ($footer)
        {!! $footer !!}
      @else
        {{ $hotel['name'] }}<br>{{ $hotel['address'] }}<br>{{ $hotel['phone'] }} &middot; {{ $hotel['emails']['Reservations'] }}
      @endif
      <br><br>
      You are receiving this because you are a guest or client of {{ $hotel['name'] }}.
      <a href="{{ $unsubscribe }}" style="color:#e8cf9d">Unsubscribe</a>
    </td></tr>
  </table>
</td></tr></table>
@if ($pixel)<img src="{{ $pixel }}" width="1" height="1" alt="" style="display:block;border:0">@endif
</body>
</html>