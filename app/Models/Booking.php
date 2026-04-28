<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Observers\BookingObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['booking_ref', 'trip_id', 'user_id', 'guest_name', 'guest_email', 'guest_phone', 'adults', 'children', 'base_price', 'addons_price', 'total_price', 'status', 'payment_status', 'payment_intent_id', 'notes'])]
#[ObservedBy(BookingObserver::class)]
class Booking extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
        ];
    }

    public function trip(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function addons(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Addon::class, 'booking_addon', 'booking_id', 'addon_id');
    }

    public function confirm(): void
    {
        $this->status = BookingStatus::Confirmed;
        $this->save();
    }

    public function cancel(): void
    {
        $this->status = BookingStatus::Cancelled;
        $this->save();
    }
}
