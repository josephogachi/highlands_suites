<?php

namespace App\Models;

use App\Support\AdminAlert;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;

class PaymentSetting extends Model
{
    protected $guarded = [];

    // Secrets are encrypted in the database with the app key.
    protected $casts = [
        'mpesa_enabled' => 'boolean', 'paypal_enabled' => 'boolean', 'stripe_enabled' => 'boolean',
        'mpesa_consumer_key' => 'encrypted', 'mpesa_consumer_secret' => 'encrypted', 'mpesa_passkey' => 'encrypted',
        'paypal_secret' => 'encrypted', 'stripe_secret' => 'encrypted', 'stripe_webhook_secret' => 'encrypted',
    ];

    // Whenever the settings change, alert the admins and email the owner. Only the names of the
    // changed fields are reported, never the keys themselves.
    protected static function booted(): void
    {
        static::updated(function (self $setting) {
            $fields = collect(array_keys($setting->getChanges()))->reject(fn ($k) => $k === 'updated_at')->implode(', ');
            if ($fields === '') return;

            $who = auth()->user()?->email ?? 'Someone';
            AdminAlert::send('Payment settings changed', "$who changed: $fields", url('/admin/payment-settings/'.$setting->id.'/edit'), 'danger');

            try {
                $owners = User::where('can_manage_payments', true)->pluck('email')->all();
                if ($owners) {
                    Mail::raw("The payment settings were changed by $who.\nFields: $fields\n\nIf this was not you, change your password now.", fn ($m) => $m
                        ->to($owners)->subject('Payment settings changed'));
                }
            } catch (\Throwable $e) {
                report($e);
            }
        });
    }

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