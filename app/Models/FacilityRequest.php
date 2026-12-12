<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilityRequest extends Model
{
    protected $guarded = [];
    protected $casts = ['date' => 'date:Y-m-d'];

    public function amenity(): BelongsTo
    {
        return $this->belongsTo(Amenity::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(AmenityPackage::class, 'package_id');
    }
}