<?php

namespace App\Filament\Pages;

use App\Models\Booking;
use App\Models\Review;
use App\Models\Room;
use BackedEnum;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class Reports extends Page
{
    protected string $view = 'filament.pages.reports';

    protected static string|UnitEnum|null $navigationGroup = 'Reservations';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;
    protected static ?int $navigationSort = 3;

    public string $from = '';
    public string $to = '';

    public function mount(): void
    {
        $this->from = today()->startOfMonth()->toDateString();
        $this->to = today()->toDateString();
    }

    public function getTitle(): string
    {
        return 'Reports';
    }

    public function setRange(string $key): void
    {
        [$from, $to] = match ($key) {
            'today' => [today(), today()],
            '7'     => [today()->subDays(6), today()],
            'last'  => [today()->subMonthNoOverflow()->startOfMonth(), today()->subMonthNoOverflow()->endOfMonth()],
            'year'  => [today()->startOfYear(), today()],
            default => [today()->startOfMonth(), today()],
        };
        $this->from = $from->toDateString();
        $this->to = $to->toDateString();
    }

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                Action::make('pdfFull')->label('Full report')->action(fn () => $this->pdf('full')),
                Action::make('pdfPayments')->label('Payments and sales')->action(fn () => $this->pdf('payments')),
                Action::make('pdfRooms')->label('Room performance')->action(fn () => $this->pdf('rooms')),
                Action::make('pdfReviews')->label('Guest reviews')->action(fn () => $this->pdf('reviews')),
                Action::make('pdfBookings')->label('Bookings list')->action(fn () => $this->pdf('bookings')),
            ])->label('Download PDF')->icon('heroicon-o-document-arrow-down')->button(),

            Action::make('export')->label('Export bookings (CSV)')->icon('heroicon-o-arrow-down-tray')
                ->action(fn () => $this->exportBookings()),
        ];
    }

    private function bookingsInRange(Carbon $from, Carbon $to)
    {
        return Booking::with('room')->where('checkin', '<=', $to->toDateString())->where('checkout', '>', $from->toDateString())
            ->orderBy('checkin')->get();
    }

    public function exportBookings()
    {
        [$from, $to] = $this->range();
        $rows = $this->bookingsInRange($from, $to);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Reference', 'Apartment', 'Guest', 'Email', 'Phone', 'Check-in', 'Check-out', 'Guests', 'Total (KES)', 'Status', 'Payment', 'Method', 'Booked on']);
            foreach ($rows as $b) {
                fputcsv($out, [$b->reference, $b->room->name, $b->name, $b->email, $b->phone, $b->checkin->toDateString(), $b->checkout->toDateString(),
                    $b->guests, $b->total, $b->status, $b->payment_status, $b->payment_method, $b->created_at->toDateTimeString()]);
            }
            fclose($out);
        }, 'bookings-'.$this->from.'-to-'.$this->to.'.csv', ['Content-Type' => 'text/csv']);
    }

    // Builds a formatted PDF. $type is full, payments, rooms, reviews or bookings.
    public function pdf(string $type)
    {
        [$from, $to] = $this->range();

        $logo = null;
        $logoPath = public_path('images/logo.png');
        if (is_file($logoPath)) {
            $logo = 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath));
        }

        $html = view('pdf.report', [
            'r' => $this->report(), 'type' => $type, 'from' => $from, 'to' => $to, 'hotel' => config('hotel'), 'logo' => $logo,
            'bookings' => $type === 'bookings' ? $this->bookingsInRange($from, $to) : collect(),
        ])->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->getCanvas()->page_text(500, 818, 'Page {PAGE_NUM} of {PAGE_COUNT}', $dompdf->getFontMetrics()->getFont('DejaVu Sans'), 8, [0.42, 0.37, 0.35]);

        $name = 'highlands-suites-'.$type.'-'.$from->toDateString().'-to-'.$to->toDateString().'.pdf';

        return response()->streamDownload(function () use ($dompdf) {
            echo $dompdf->output();
        }, $name, ['Content-Type' => 'application/pdf']);
    }

    private function range(): array
    {
        $from = Carbon::parse($this->from ?: today())->startOfDay();
        $to = Carbon::parse($this->to ?: today())->endOfDay();

        return $from->greaterThan($to) ? [$to->copy()->startOfDay(), $from->copy()->endOfDay()] : [$from, $to];
    }

    public function report(): array
    {
        [$from, $to] = $this->range();
        $days = max(1, (int) round($from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay(), false)) + 1);
        $a = $from->toDateTimeString();
        $b = $to->toDateTimeString();

        // Cash received: paid bookings, by the day the payment arrived.
        $paid = Booking::with('room')->where('payment_status', 'paid')->where('status', '!=', 'cancelled')
            ->whereRaw('COALESCE(paid_at, updated_at) between ? and ?', [$a, $b])->get();

        $byMethod = $paid->groupBy(fn ($x) => explode(' ', trim($x->payment_method ?: 'Other'))[0])
            ->map(fn ($g) => ['count' => $g->count(), 'sum' => $g->sum('total')])->sortByDesc('sum');

        // Bookings made in the period.
        $made = Booking::whereBetween('created_at', [$a, $b])->get();
        $live = $made->where('status', '!=', 'cancelled');

        // Room performance, from confirmed stays that overlap the period.
        $stays = Booking::where('status', 'confirmed')->where('checkin', '<=', $to->toDateString())->where('checkout', '>', $from->toDateString())->get();
        $end = $to->copy()->addDay()->startOfDay();
        $start = $from->copy()->startOfDay();
        $rooms = Room::where('active', true)->orderBy('sort_order')->get()->map(function ($room) use ($stays, $days, $start, $end) {
            $mine = $stays->where('room_id', $room->id);
            $nights = 0;
            $value = 0;
            foreach ($mine as $s) {
                $in = max($s->checkin->copy()->startOfDay(), $start);
                $out = min($s->checkout->copy()->startOfDay(), $end);
                $n = max(0, (int) round($in->diffInDays($out, false)));
                $total = max(1, (int) round($s->checkin->diffInDays($s->checkout, false)));
                $nights += $n;
                $value += $s->total * $n / $total;
            }
            $available = $room->units * $days;

            return ['name' => $room->name, 'stays' => $mine->count(), 'nights' => $nights, 'available' => $available,
                'occupancy' => $available ? round($nights / $available * 100) : 0, 'value' => round($value),
                'rate' => $nights ? round($value / $nights) : 0];
        });
        $nightsAll = $rooms->sum('nights');
        $availAll = $rooms->sum('available');

        // Guest reviews.
        $reviews = Review::whereBetween('created_at', [$a, $b])->get();
        $avg = fn ($col) => $reviews->whereNotNull($col)->count() ? round($reviews->whereNotNull($col)->avg($col), 1) : null;
        $five = ['room' => 'Room comfort and cleanliness', 'food' => 'Food and dining', 'service' => 'Customer service',
                 'wifi' => 'Wifi and connectivity', 'location' => 'Location and accessibility', 'value' => 'Value for money'];
        $four = ['checkout' => 'Check-out process', 'staff' => 'Staff', 'overall' => 'Overall stay'];
        $comments = $reviews->sortByDesc('created_at')->filter(fn ($r) => $r->liked || $r->improve);

        return [
            'cash' => $paid->sum('total'), 'cashCount' => $paid->count(), 'byMethod' => $byMethod,
            'made' => $made->count(), 'cancelled' => $made->where('status', 'cancelled')->count(), 'pending' => $made->where('status', 'pending')->count(),
            'avgValue' => $live->count() ? round($live->avg('total')) : 0,
            'refundsDue' => Booking::where('status', 'cancelled')->where('payment_status', 'paid')->get(['total']),
            'rooms' => $rooms, 'occupancy' => $availAll ? round($nightsAll / $availAll * 100) : 0, 'nightsSold' => $nightsAll,
            'reviewCount' => $reviews->count(),
            'five' => collect($five)->map(fn ($label, $k) => ['label' => $label, 'avg' => $avg($k.'_rating')])->values(),
            'four' => collect($four)->map(fn ($label, $k) => ['label' => $label, 'avg' => $avg($k.'_rating')])->values(),
            'overall' => collect([4 => 'Excellent', 3 => 'Good', 2 => 'Fair', 1 => 'Poor'])->map(fn ($l, $v) => ['label' => $l, 'count' => $reviews->where('overall_rating', $v)->count()])->values(),
            'wantContact' => $reviews->where('contact_me', true)->count(),
            'comments' => $comments->take(8),
            'commentsAll' => $comments,
        ];
    }
}