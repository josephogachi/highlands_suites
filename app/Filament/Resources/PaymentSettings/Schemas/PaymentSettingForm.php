<?php

namespace App\Filament\Resources\PaymentSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        $mode = ['sandbox' => 'Sandbox (testing)', 'live' => 'Live'];
        $secret = fn (string $name) => TextInput::make($name)->password()->revealable()->autocomplete(false);

        return $schema->components([
            Section::make('M-Pesa (Safaricom Daraja)')->columns(2)->collapsible()->schema([
                Toggle::make('mpesa_enabled')->label('Accept M-Pesa')->columnSpanFull(),
                Select::make('mpesa_env')->label('Mode')->options($mode)->default('sandbox'),
                TextInput::make('mpesa_shortcode')->label('Paybill or till number'),
                $secret('mpesa_consumer_key')->label('Consumer key'),
                $secret('mpesa_consumer_secret')->label('Consumer secret'),
                $secret('mpesa_passkey')->label('Passkey')->columnSpanFull(),
            ]),
            Section::make('PayPal')->columns(2)->collapsible()->schema([
                Toggle::make('paypal_enabled')->label('Accept PayPal')->columnSpanFull(),
                Select::make('paypal_mode')->label('Mode')->options($mode)->default('sandbox'),
                TextInput::make('paypal_client_id')->label('Client ID'),
                $secret('paypal_secret')->label('Secret')->columnSpanFull(),
            ]),
            Section::make('Stripe (cards)')->columns(2)->collapsible()->schema([
                Toggle::make('stripe_enabled')->label('Accept cards')->columnSpanFull(),
                TextInput::make('stripe_key')->label('Publishable key')->columnSpanFull(),
                $secret('stripe_secret')->label('Secret key'),
                $secret('stripe_webhook_secret')->label('Webhook signing secret'),
            ]),
        ]);
    }
}