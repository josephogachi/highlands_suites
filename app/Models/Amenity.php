
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Amenity extends Model
{
    protected $guarded = [];
    protected $casts = ['features' => 'array', 'info' => 'array', 'rules' => 'array', 'photos' => 'array', 'active' => 'boolean'];

    public function packages(): HasMany
    {
        return $this->hasMany(AmenityPackage::class)->orderBy('sort_order');
    }

    // The card image on the home page: the uploaded cover, or the old file in images/amenities/.
    public function coverUrl(): ?string
    {
        if ($this->cover && Storage::disk('public')->exists($this->cover)) {
            return Storage::url($this->cover);
        }

        $legacy = 'images/amenities/'.$this->slug.'.jpg';

        return is_file(public_path($legacy)) ? asset($legacy) : null;
    }

    public function videoUrl(): ?string
    {
        return $this->video && Storage::disk('public')->exists($this->video) ? Storage::url($this->video) : null;
    }

    // Gallery photos that exist on disk.
    public function photoUrls(): array
    {
        return collect($this->photos ?? [])
            ->filter(fn ($p) => Storage::disk('public')->exists($p))
            ->map(fn ($p) => Storage::url($p))->values()->all();
    }
}