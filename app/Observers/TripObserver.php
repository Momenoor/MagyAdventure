<?php

namespace App\Observers;

use App\Models\Trip;

class TripObserver
{
    public function saving(Trip $trip): void
    {
        $trip->duration_days = $trip->start_date->diffInDays($trip->end_date);
    }
}
