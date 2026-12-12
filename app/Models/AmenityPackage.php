<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AmenityPackage extends Model
{
    protected $guarded = [];
    protected $casts = ['includes' => 'array', 'active' => 'boolean'];

    public function amenity(): BelongsTo
    {
        return $this->belongsTo(Amenity::class);
    }
}