<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['trip_id', 'name', 'price', 'description'])]
class TripPricingTier extends Model
{

    public function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function trip(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
