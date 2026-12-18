<?php

namespace App\Filament\Resources\CampaignRecipients\Pages;

use App\Filament\Resources\CampaignRecipients\CampaignRecipientResource;
use Filament\Resources\Pages\ListRecords;

class ListCampaignRecipients extends ListRecords
{
    protected static string $resource = CampaignRecipientResource::class;
}