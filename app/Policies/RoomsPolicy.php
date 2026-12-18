<?php

namespace App\Policies;

class RoomsPolicy extends SectionPolicy
{
    protected function section(): string
    {
        return 'rooms';
    }
}