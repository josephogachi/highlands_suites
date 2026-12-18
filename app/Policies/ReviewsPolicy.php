<?php

namespace App\Policies;

class ReviewsPolicy extends SectionPolicy
{
    protected function section(): string
    {
        return 'reviews';
    }
}