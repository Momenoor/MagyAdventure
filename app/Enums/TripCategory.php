<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TripCategory: string implements HasLabel
{
    case Adventure = 'Adventure';
    case Family = 'Family';

    case Water = 'Water';
    case Solo = 'Solo';
    case Camping = 'Camping';
    case Hiking = 'Hiking';
    case RoadTrip = 'Road Trip';
    case Cruise = 'Cruise';
    case Beach = 'Beach';
    case CityTrip = 'City Trip';

    case Trekking = 'Trekking';
    case Desert = 'Desert';
    case Mountain = 'Mountain';
    case Sport = 'Sport';
    case Safari = 'Safari';
    case Other = 'Other';

    public function getLabel(): ?string
    {
        return $this->value;
    }
}
