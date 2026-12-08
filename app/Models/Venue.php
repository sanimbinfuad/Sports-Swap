<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Venue extends Model
{
    protected $fillable = [
        'name', 'city', 'address', 'facilities', 'description',
    ];

    public function sports(): BelongsToMany
    {
        return $this->belongsToMany(Sport::class, 'venue_sports', 'venue_id', 'sport_id');
    }

    public function getFacilityListAttribute(): array
    {
        return collect(explode(',', (string) $this->facilities))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
