<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Settings;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TripController extends Controller
{
    public function show($slug)
    {
        Cache::forget('siteSettings');
        $trip = Trip::where('slug', $slug)
            ->with(['addons', 'pricingTiers'])
            ->firstOrFail();

        $siteSettings = Cache::remember('siteSettings', 60 * 60 * 24, function () {
            return Settings::all()->pluck('value', 'key');
        });

        $userBooking = null;
        if (auth()->check()) {
            $userBooking = auth()->user()->bookings()
                ->where('trip_id', $trip->id)
                ->latest()
                ->first();
        }

        // Fetch related trips by category
        $relatedTrips = Trip::where('category', $trip->category)
            ->where('id', '!=', $trip->id)
            ->limit(3)
            ->get();

        $announcements = Announcement::where('is_published', true)
            ->where(fn($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->orderBy('published_at', 'desc')
            ->get();

        return view('trips.show', compact('trip', 'siteSettings', 'userBooking', 'relatedTrips', 'announcements'));
    }
}
