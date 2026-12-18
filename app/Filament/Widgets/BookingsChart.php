<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class BookingsChart extends ChartWidget
{
    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return auth()->user()?->hasSection('reports') ?? false;
    }
    protected int|string|array $columnSpan = 'full';

    public function getHeading(): ?string
    {
        return 'Bookings made, last 30 days';
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $days = collect(range(29, 0))->map(fn ($i) => today()->subDays($i));
        $made = Booking::where('created_at', '>=', today()->subDays(29))->get(['created_at'])
            ->groupBy(fn ($b) => $b->created_at->toDateString());

        return [
            'datasets' => [['label' => 'Bookings', 'data' => $days->map(fn ($d) => $made->get($d->toDateString(), collect())->count())->all()]],
            'labels'   => $days->map(fn ($d) => $d->format('j M'))->all(),
        ];
    }
}