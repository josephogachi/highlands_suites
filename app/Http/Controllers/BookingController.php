<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\AdminAlert;
use App\Models\PaymentSetting;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    private function stay(Request $r): array
    {
        $d = $r->validate([
            'checkin'  => 'required|date|after_or_equal:today',
            'checkout' => 'required|date|after:checkin',
            'guests'   => 'required|integer|min:1|max:6',
        ]);
        $d['nights'] = (int) Carbon::parse($d['checkin'])->diffInDays(Carbon::parse($d['checkout']));
        abort_if($d['nights'] > 90, 422, 'Stays are limited to 90 nights online. Please contact us for longer stays.');

        return $d;
    }

    public function search(Request $r)
    {
        $s = $this->stay($r);
        $rooms = Room::where('active', true)->where('sleeps', '>=', $s['guests'])->orderBy('sort_order')->get()
            ->each(fn ($room) => $room->free = $room->unitsFree($s['checkin'], $s['checkout']))
            ->filter(fn ($room) => $room->free > 0);

        return view('book.search', ['hotel' => config('hotel'), 's' => $s, 'rooms' => $rooms]);
    }

    public function create(Request $r, Room $room)
    {
        $s = $this->stay($r);
        abort_unless($room->active && $room->price > 0, 404);
        if ($room->unitsFree($s['checkin'], $s['checkout']) < 1) {
            return redirect()->route('book.search', $r->only('checkin', 'checkout', 'guests'))->withErrors(['checkin' => 'That apartment was just taken. Please pick another.']);
        }

        return view('book.form', ['hotel' => config('hotel'), 's' => $s, 'room' => $room, 'total' => $s['nights'] * $room->price]);
    }

    public function store(Request $r, Room $room)
    {
        $s = $this->stay($r);
        $g = $r->validate(['name' => 'required|string|max:120', 'email' => 'required|email|max:160', 'phone' => 'required|string|max:40', 'notes' => 'nullable|string|max:1000']);
        abort_unless($room->active && $room->price > 0, 404);

        $booking = DB::transaction(function () use ($room, $s, $g) {
            $room = Room::lockForUpdate()->find($room->id);
            if ($room->unitsFree($s['checkin'], $s['checkout']) < 1) return null;

            return Booking::create($g + [
                'user_id' => auth()->id(),
                'reference' => 'HS-'.strtoupper(Str::random(6)), 'room_id' => $room->id, 'checkin' => $s['checkin'],
                'checkout' => $s['checkout'], 'guests' => $s['guests'], 'total' => $s['nights'] * $room->price,
            ]);
        });

        if (! $booking) {
            return redirect()->route('book.search', $r->only('checkin', 'checkout', 'guests'))->withErrors(['checkin' => 'That apartment was just taken. Please pick another.']);
        }

        $booking->sendMail('received');
        AdminAlert::send('New booking '.$booking->reference, $room->name.', '.$booking->checkin->format('j M').' to '.$booking->checkout->format('j M').', KES '.number_format($booking->total), url("/admin/bookings/{$booking->id}/edit"));

        try {
            Mail::raw("New booking {$booking->reference}: {$room->name}, {$booking->checkin->toDateString()} to {$booking->checkout->toDateString()}, {$booking->guests} guests.\n{$booking->name} {$booking->email} {$booking->phone}", fn ($m) => $m
                ->to(config('hotel.emails.Reservations'))->subject('New booking '.$booking->reference));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('booking.show', $booking->reference);
    }

    public function show(string $reference)
    {
        $pay = PaymentSetting::current();
        $b = Booking::with('room')->where('reference', $reference)->firstOrFail();
        abort_unless($b->user_id === auth()->id(), 403);
        $usd = PayPalController::usd($b->total);

        return view('book.done', [
            'hotel'  => config('hotel'),
            'b'      => $b,
            'paypal' => $pay->paypal_enabled && filled($pay->paypal_client_id) && filled($pay->paypal_secret) && $usd ? $usd : null,
            'stripe' => $pay->stripe_enabled && filled($pay->stripe_secret),
            'mpesa'  => $pay->mpesa_enabled && filled($pay->mpesa_consumer_key) && filled($pay->mpesa_shortcode),
        ]);
    }

    public function cancel(string $reference)
    {
        $b = Booking::where('reference', $reference)->firstOrFail();
        abort_unless($b->user_id === auth()->id(), 403);
        abort_if($b->status === 'cancelled' || $b->checkin->isBefore(today()), 403);

        $b->cancel();

        return redirect()->route('booking.show', $b->reference);
    }
}