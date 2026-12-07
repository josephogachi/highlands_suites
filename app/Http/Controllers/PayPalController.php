<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

// PayPal Orders API. PayPal cannot charge in KES, so the booking total is converted to USD
// at the rate in PAYPAL_KES_PER_USD.
class PayPalController extends Controller
{
    private function host(PaymentSetting $p): string
    {
        return $p->paypal_mode === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
    }

    private function token(PaymentSetting $p): string
    {
        return Http::asForm()->withBasicAuth($p->paypal_client_id, $p->paypal_secret)
            ->post($this->host($p).'/v1/oauth2/token', ['grant_type' => 'client_credentials'])->throw()->json('access_token');
    }

    public static function usd(int $kes): ?string
    {
        $rate = (float) config('hotel.paypal_kes_per_usd');

        return $rate > 0 ? number_format($kes / $rate, 2, '.', '') : null;
    }

    private function failed(Booking $b, string $msg)
    {
        return redirect()->route('booking.show', $b->reference)->withErrors(['paypal' => $msg]);
    }

    public function pay(string $reference)
    {
        $p = PaymentSetting::current();
        $b = Booking::with('room')->where('reference', $reference)->firstOrFail();
        $usd = self::usd($b->total);

        abort_unless($p->paypal_enabled && $p->paypal_client_id && $p->paypal_secret && $usd, 404);
        abort_if($b->payment_status === 'paid' || $b->status === 'cancelled', 403);

        try {
            $order = Http::withToken($this->token($p))->post($this->host($p).'/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => $b->reference,
                    'custom_id'    => $b->reference,
                    'description'  => $b->room->name.', '.$b->checkin->toFormattedDateString().' to '.$b->checkout->toFormattedDateString(),
                    'amount'       => ['currency_code' => 'USD', 'value' => $usd],
                ]],
                'payment_source' => ['paypal' => ['experience_context' => [
                    'brand_name'  => config('hotel.name'),
                    'user_action' => 'PAY_NOW',
                    'return_url'  => route('paypal.return', $b->reference),
                    'cancel_url'  => route('booking.show', $b->reference),
                ]]],
            ])->throw()->json();
        } catch (\Throwable $e) {
            report($e);

            return $this->failed($b, 'We could not reach PayPal. Please try again, or pay another way.');
        }

        $url = collect($order['links'] ?? [])->first(fn ($l) => in_array($l['rel'], ['payer-action', 'approve']))['href'] ?? null;
        if (! $url) {
            return $this->failed($b, 'PayPal did not accept the request. Please try again.');
        }

        $b->update(['paypal_order_id' => $order['id']]);

        return redirect()->away($url);
    }

    // PayPal sends the guest back here after they approve. The payment is only taken when we capture it.
    public function return(Request $request, string $reference)
    {
        $p = PaymentSetting::current();
        $b = Booking::where('reference', $reference)->firstOrFail();

        if ($b->payment_status === 'paid') {
            return redirect()->route('booking.show', $b->reference);
        }
        abort_unless($b->paypal_order_id && hash_equals($b->paypal_order_id, (string) $request->query('token')), 403);

        try {
            $res = Http::withToken($this->token($p))->withBody('{}', 'application/json')
                ->post($this->host($p).'/v2/checkout/orders/'.$b->paypal_order_id.'/capture')->throw()->json();
        } catch (\Throwable $e) {
            report($e);

            return $this->failed($b, 'PayPal could not complete the payment. You have not been charged. Please try again.');
        }

        $capture = $res['purchase_units'][0]['payments']['captures'][0] ?? [];

        if (($capture['status'] ?? '') === 'COMPLETED' && ($capture['amount']['value'] ?? '') === self::usd($b->total)) {
            $b->markPaid('PayPal '.$capture['id']);
        }

        return redirect()->route('booking.show', $b->reference);
    }
}