<?php

namespace App\Policies;

class MarketingPolicy extends SectionPolicy
{
    protected function section(): string
    {
        return 'marketing';
    }
}