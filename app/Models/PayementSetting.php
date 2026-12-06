<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $guarded = [];

    // Secrets are encrypted in the database with the app key.
    protected $casts = [
        'mpesa_enabled' => 'boolean', 'paypal_enabled' => 'boolean', 'stripe_enabled' => 'boolean',
        'mpesa_consumer_key' => 'encrypted', 'mpesa_consumer_secret' => 'encrypted', 'mpesa_passkey' => 'encrypted',
        'paypal_secret' => 'encrypted', 'stripe_secret' => 'encrypted', 'stripe_webhook_secret' => 'encrypted',
    ];

    public static function current(): self
    {
        return static::first() ?? new static;
    }

    public function enabledMethods(): array
    {
        return array_keys(array_filter([
            'M-Pesa' => $this->mpesa_enabled, 'PayPal' => $this->paypal_enabled, 'Cards (Stripe)' => $this->stripe_enabled,
        ]));
    }
}