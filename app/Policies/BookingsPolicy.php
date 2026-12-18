<?php

namespace App\Policies;

class BookingsPolicy extends SectionPolicy
{
    protected function section(): string
    {
        return 'bookings';
    }
}