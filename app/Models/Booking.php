<?php

namespace App\Models;

use App\Mail\BookingMail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $guarded = [];
    protected $casts = ['checkin' => 'date:Y-m-d', 'checkout' => 'date:Y-m-d'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    // The one place a booking becomes paid, so the guest is emailed exactly once.
    public function markPaid(string $method): void
    {
        if ($this->payment_status === 'paid') return;

        $this->update(['payment_status' => 'paid', 'status' => 'confirmed', 'payment_method' => $method]);
        $this->sendMail('confirmed');
    }

    public function cancel(): void
    {
        if ($this->status === 'cancelled') return;

        $this->update(['status' => 'cancelled']);
        $this->sendMail('cancelled', true);
    }

    // Email problems are logged, never shown to the guest.
    public function sendMail(string $kind, bool $alsoStaff = false): void
    {
        try {
            Mail::to($this->email)->send(new BookingMail($this->loadMissing('room'), $kind));

            if ($alsoStaff) {
                Mail::raw("Booking {$this->reference} was cancelled by the guest. Payment status: {$this->payment_status}.", fn ($m) => $m
                    ->to(config('hotel.emails.Reservations'))->subject('Booking cancelled '.$this->reference));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}