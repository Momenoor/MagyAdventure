<?php

namespace App\Observers;

use App\Models\Booking;

class BookingObserver
{
    public function saving(Booking $booking): void
    {
        if($booking->booking_ref === null) {
            $booking->booking_ref = uniqid('BK');
        }
    }
}
