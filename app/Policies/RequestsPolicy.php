<?php

namespace App\Policies;

class RequestsPolicy extends SectionPolicy
{
    protected function section(): string
    {
        return 'requests';
    }
}