<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Fillable(['trip_id', 'addon_id', 'available_stock'])]
class TripAddon extends Pivot
{
    protected function casts(): array
    {
        return [
            'available_stock' => 'integer',
        ];
    }

    public function trip(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function addon(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Addon::class);
    }
}
