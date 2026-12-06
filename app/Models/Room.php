<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $guarded = [];
    protected $casts = ['features' => 'array', 'photos' => 'array', 'active' => 'boolean'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Apartments of this type still free for the stay. Confirmed bookings always count;
    // pending ones hold an apartment for 24 hours. Checkout day is free for the next guest.
    public function unitsFree(string $in, string $out): int
    {
        $taken = $this->bookings()
            ->where('checkin', '<', $out)->where('checkout', '>', $in)
            ->where(fn ($q) => $q->where('status', 'confirmed')
                ->orWhere(fn ($q) => $q->where('status', 'pending')->where('created_at', '>', now()->subDay())))
            ->count();

        return max(0, $this->units - $taken);
    }
}