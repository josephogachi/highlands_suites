<?php

namespace App\Policies;

class WebsitePolicy extends SectionPolicy
{
    protected function section(): string
    {
        return 'website';
    }
}