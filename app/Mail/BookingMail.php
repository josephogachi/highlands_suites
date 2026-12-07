<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

// $kind is one of: received, confirmed, cancelled.
class BookingMail extends Mailable
{
    public function __construct(public Booking $booking, public string $kind) {}

    public function envelope(): Envelope
    {
        $subject = ['received' => 'We have your booking', 'confirmed' => 'Your booking is confirmed', 'cancelled' => 'Your booking was cancelled'][$this->kind];

        return new Envelope(subject: $subject.' ('.$this->booking->reference.')');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking', with: ['hotel' => config('hotel')]);
    }
}