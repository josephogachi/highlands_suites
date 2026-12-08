@php
  $paths = [
    'ac'           => 'M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9',
    'wifi'         => 'M2 9a15 15 0 0 1 20 0M5 12.5a10 10 0 0 1 14 0M8.5 16a5 5 0 0 1 7 0M12 19.5h.01',
    'tv'           => 'M3 5h18v11H3zM8 20h8M12 16v4',
    'kitchen'      => 'M6 3v8M9 3v8M6 7h3M7.5 11v10M17 3c-2 2-2 6 0 8v10',
    'fridge'       => 'M7 3h10v18H7zM7 10h10M10 6v1M10 13v3',
    'desk'         => 'M3 9h18M5 9v10M19 9v10M8 13h8',
    'hotwater'     => 'M6 10a6 6 0 0 1 12 0zM9 14v1M12 14v3M15 14v1',
    'balcony'      => 'M3 20h18M5 20V9h14v11M9 9V4h6v5',
    'washer'       => 'M5 3h14v18H5zM12 17a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 6h.01M11 6h.01',
    'parking'      => 'M7 21V3h6a4.5 4.5 0 0 1 0 9H7',
    'security'     => 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z',
    'housekeeping' => 'M12 3l2 6 6 2-6 2-2 6-2-6-6-2 6-2z',
    'pool'         => 'M3 17c2 0 2-1.5 4.5-1.5S10 17 12 17s2.5-1.5 4.5-1.5S19 17 21 17M3 12c2 0 2-1.5 4.5-1.5S10 12 12 12s2.5-1.5 4.5-1.5S19 12 21 12M8 8V4a2 2 0 0 1 4 0',
    'gym'          => 'M6 8v8M3 10v4M18 8v8M21 10v4M6 12h12',
    'power'        => 'M13 2L4 14h7l-1 8 9-12h-7z',
  ];
@endphp
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $paths[$key ?? ''] ?? 'M5 12l5 5L20 7' }}"/></svg>