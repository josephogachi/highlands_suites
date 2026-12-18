<?php

namespace App\Policies;

class EnquiriesPolicy extends SectionPolicy
{
    protected function section(): string
    {
        return 'enquiries';
    }
}