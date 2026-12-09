<?php

namespace App\Filament\Resources\PaymentSettings\Pages;

use App\Filament\Resources\PaymentSettings\PaymentSettingResource;
use App\Models\PaymentSetting;
use Filament\Resources\Pages\ListRecords;

class ListPaymentSettings extends ListRecords
{
    protected static string $resource = PaymentSettingResource::class;

    // There is only one settings record, so go straight to it.
    public function mount(): void
    {
        $this->redirect(PaymentSettingResource::getUrl('edit', [
            'record' => PaymentSetting::firstOrCreate(['id' => 1]),
        ]));
    }
}