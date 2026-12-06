<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Stripe\StripeClient;
use Stripe\Webhook;

class PaymentController extends Controller
{
    // Sends the guest to Stripe's hosted checkout page. Card details never touch this site.
    public function stripe(string $reference)
    {
        $pay = PaymentSetting::current();
        $booking = Booking::with('room')->where('reference', $reference)->firstOrFail();

        abort_unless($pay->stripe_enabled && $pay->stripe_secret, 404);
        abort_if($booking->payment_status === 'paid' || $booking->status === 'cancelled', 403);

        $nights = (int) $booking->checkin->diffInDays($booking->checkout);
        $session = (new StripeClient($pay->stripe_secret))->checkout->sessions->create([
            'mode'                => 'payment',
            'client_reference_id' => $booking->reference,
            'customer_email'      => $booking->email,
            'metadata'            => ['reference' => $booking->reference],
            'line_items'          => [[
                'quantity'   => 1,
                'price_data' => [
                    'currency'     => config('hotel.currency'),
                    'unit_amount'  => $booking->total * 100,
                    'product_data' => [
                        'name'        => $booking->room->name,
                        'description' => "{$nights} nights, {$booking->checkin->toFormattedDateString()} to {$booking->checkout->toFormattedDateString()}",
                    ],
                ],
            ]],
            'success_url' => route('booking.show', $booking->reference).'?paid=1',
            'cancel_url'  => route('booking.show', $booking->reference),
        ]);

        return redirect()->away($session->url);
    }

    // Stripe calls this when a payment completes. The signature check proves the call is from Stripe.
    public function stripeWebhook(Request $request)
    {
        try {
            $event = Webhook::constructEvent(
                $request->getContent(), (string) $request->header('Stripe-Signature'), PaymentSetting::current()->stripe_webhook_secret
            );
        } catch (\Throwable $e) {
            return response('Invalid signature', 400);
        }

        if (in_array($event->type, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'])) {
            $session = $event->data->object;
            $booking = Booking::where('reference', $session->metadata->reference ?? '')->first();

            if ($booking && $session->payment_status === 'paid' && (int) $session->amount_total === $booking->total * 100) {
                $booking->update(['payment_status' => 'paid', 'status' => 'confirmed', 'payment_method' => 'Stripe']);
            }
        }

        return response('ok');
    }
}