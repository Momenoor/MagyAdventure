<?php

namespace App\Services;

use App\Models\Trip;

class HomeService
{
    public function getTrips(): \Illuminate\Database\Eloquent\Collection
    {
        return Trip::all();
    }

    public function getServicesStyling(): array
    {
        return [
            [
                'bg_class' => 'bg-teal',
                'icon_bg_class' => 'bg-cream/12',
                'title_class' => 'text-cream',
                'text_class' => 'text-cream/65',
                'link_class' => 'text-cream/75 hover:text-cream',
            ],
            [
                'bg_class' => 'bg-cream-dark',
                'border_class' => 'border border-teal/12',
                'icon_bg_class' => 'bg-teal/8',
                'title_class' => 'text-teal',
                'text_class' => 'text-teal-light',
                'link_class' => 'text-teal/70 hover:text-teal',
            ],
            [
                'bg_class' => 'bg-amber',
                'icon_bg_class' => 'bg-forest/12',
                'title_class' => 'text-forest',
                'text_class' => 'text-forest/65',
                'link_class' => 'text-forest/65 hover:text-forest',
            ],
            [
                'bg_class' => 'bg-cream-dark',
                'border_class' => 'border border-teal/12',
                'icon_bg_class' => 'bg-teal/8',
                'title_class' => 'text-teal',
                'text_class' => 'text-teal-light',
                'link_class' => 'text-teal/70 hover:text-teal',
            ],
            [
                'bg_class' => 'bg-sage',
                'icon_bg_class' => 'bg-cream/15',
                'title_class' => 'text-cream',
                'text_class' => 'text-cream/70',
                'link_class' => 'text-cream/75 hover:text-cream',
            ],
            [
                'bg_class' => 'bg-forest',
                'icon_bg_class' => 'bg-cream/8',
                'title_class' => 'text-cream',
                'text_class' => 'text-cream/60',
                'link_class' => 'text-cream/70 hover:text-cream',
            ],
        ];
    }

    public function getTestimonials(): array
    {
        return [
            [
                'name' => 'Sara Al-Mansoori',
                'initials' => 'SA',
                'content' => 'The Hajar Mountain expedition changed how I see the UAE. Our guide Khalid knew every trail and waterfall. Worth every dirham and more — already booked my next trip.',
                'location' => 'Dubai',
                'trip' => 'Hajar Expedition',
                'rating' => 5,
            ],
            [
                'name' => 'James Mitchell',
                'initials' => 'JM',
                'content' => 'Brought our team of 20 for a corporate retreat. The logistics were flawless, food was incredible, and the dunes at sunrise are something you just have to experience.',
                'location' => 'Abu Dhabi',
                'trip' => 'Desert Corporate Retreat',
                'rating' => 5,
            ],
            [
                'name' => 'Layla Khoury',
                'initials' => 'LK',
                'content' => 'As a solo female traveler I was nervous, but the Magy Adventures team made me feel completely safe. The Musandam fjords are breathtaking. Best trip of my life.',
                'location' => 'Sharjah',
                'trip' => 'Musandam Wild Camp',
                'rating' => 5,
            ],
        ];
    }
}
