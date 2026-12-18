<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Contact extends Model
{
    protected $guarded = [];
    protected $casts = ['unsubscribed_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (self $c) {
            $c->token = $c->token ?: Str::random(40);
            $c->email = strtolower(trim($c->email));
        });
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(CampaignRecipient::class);
    }

    public function firstName(): string
    {
        return trim(Str::before(trim((string) $this->name), ' '));
    }
}