<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

// M-Pesa Express (STK push) through Safaricom Daraja, paybill payments.
class MpesaController extends Controller
{
    private function host(PaymentSetting $p): string
    {
        return $p->mpesa_env === 'live' ? 'https://api.safaricom.co.ke' : 'https://sandbox.safaricom.co.ke';
    }

    // Only Safaricom knows this URL, so random callers cannot mark a booking as paid.
    public static function token(): string
    {
        return substr(hash_hmac('sha256', 'mpesa-callback', config('app.key')), 0, 40);
    }

    private function msisdn(string $input): ?string
    {
        $d = preg_replace('/\D/', '', $input);

        return preg_match('/^(?:254|0)?([71]\d{8})$/', $d, $m) ? '254'.$m[1] : null;
    }

    public function pay(Request $request, string $reference)
    {
        $p = PaymentSetting::current();
        $booking = Booking::where('reference', $reference)->firstOrFail();

        abort_unless($p->mpesa_enabled && $p->mpesa_consumer_key && $p->mpesa_consumer_secret && $p->mpesa_shortcode && $p->mpesa_passkey, 404);
        abort_if($booking->payment_status === 'paid' || $booking->status === 'cancelled', 403);

        $phone = $this->msisdn((string) $request->input('phone', $booking->phone));
        if (! $phone) {
            return back()->withErrors(['phone' => 'Enter a Safaricom number such as 0712 345 678.']);
        }

        try {
            $token = Http::withBasicAuth($p->mpesa_consumer_key, $p->mpesa_consumer_secret)
                ->get($this->host($p).'/oauth/v1/generate', ['grant_type' => 'client_credentials'])->throw()->json('access_token');

            $time = now('Africa/Nairobi')->format('YmdHis');
            $callback = rtrim(config('hotel.mpesa_callback_base') ?: url('/'), '/')
                .route('webhooks.mpesa', ['token' => self::token()], false);

            $res = Http::withToken($token)->post($this->host($p).'/mpesa/stkpush/v1/processrequest', [
                'BusinessShortCode' => $p->mpesa_shortcode,
                'Password'          => base64_encode($p->mpesa_shortcode.$p->mpesa_passkey.$time),
                'Timestamp'         => $time,
                'TransactionType'   => 'CustomerPayBillOnline',
                'Amount'            => $booking->total,
                'PartyA'            => $phone,
                'PartyB'            => $p->mpesa_shortcode,
                'PhoneNumber'       => $phone,
                'CallBackURL'       => $callback,
                'AccountReference'  => $booking->reference,
                'TransactionDesc'   => 'Stay',
            ])->throw()->json();
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['phone' => 'We could not reach M-Pesa. Please try again, or pay another way.']);
        }

        if (($res['ResponseCode'] ?? null) !== '0') {
            return back()->withErrors(['phone' => 'M-Pesa did not accept the request. Please try again.']);
        }

        $booking->update(['mpesa_checkout_id' => $res['CheckoutRequestID']]);

        return redirect(route('booking.show', $booking->reference).'?mpesa=1');
    }

    public function callback(Request $request, string $token)
    {
        abort_unless(hash_equals(self::token(), $token), 404);

        $cb = $request->input('Body.stkCallback', []);

        if (($cb['ResultCode'] ?? 1) === 0) {
            $items = collect($cb['CallbackMetadata']['Item'] ?? [])->pluck('Value', 'Name');
            $booking = Booking::where('mpesa_checkout_id', $cb['CheckoutRequestID'] ?? '')->first();

            if ($booking && (int) $items->get('Amount') === $booking->total) {
                $booking->update([
                    'payment_status' => 'paid', 'status' => 'confirmed',
                    'payment_method' => 'M-Pesa '.$items->get('MpesaReceiptNumber'),
                ]);
            }
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    // The confirmation page polls this while the guest enters their PIN.
    public function status(string $reference)
    {
        return response()->json(['paid' => Booking::where('reference', $reference)->where('payment_status', 'paid')->exists()]);
    }
}