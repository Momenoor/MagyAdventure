<?php

namespace App\Models;

use App\Enums\TripCategory;
use App\Enums\TripDifficulty;
use App\Enums\TripStatus;
use App\Observers\TripObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;


/**
 * 1 trip has many addons
 * 1 trip has many bookings
 * @property mixed $id
 * @property mixed $title
 * @property mixed $slug
 * @property mixed $description
 * @property mixed $itinerary
 * @property mixed $location
 * @property mixed $map_embed_url
 * @property mixed $end_date
 * @property mixed $start_date
 * @property mixed $duration_days
 * @property mixed $price
 * @property mixed $max_capacity
 * @property mixed $is_featured
 * @property mixed $status
 */
#[Fillable(['title', 'slug', 'description', 'difficulty', 'category', 'itinerary', 'location', 'map_embed_url', 'start_date', 'end_date', 'duration_days', 'price', 'max_capacity', 'is_featured', 'status', 'meta'])]
#[ObservedBy(TripObserver::class)]
class Trip extends Model implements \Spatie\MediaLibrary\HasMedia
{
    use InteractsWithMedia;

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_featured' => 'boolean',
            'status' => TripStatus::class,
            'category' => TripCategory::class,
            'difficulty' => TripDifficulty::class,
            'meta' => 'array',
        ];
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', TripStatus::Published);
    }

    #[Scope]
    protected function featured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function addons(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Addon::class, 'trip_addon', 'trip_id', 'addon_id')
            ->withPivot('price', 'available_stock')
            ->withTimestamps();
    }

    public function pricingTiers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TripPricingTier::class);
    }

    public function getMinPriceAttribute()
    {
        return $this->pricingTiers->min('price') ?? 0;
    }

    public function bookings(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Booking::class);
    }


}
