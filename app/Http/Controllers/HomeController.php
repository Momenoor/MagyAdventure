<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Settings;
use App\Models\Trip;
use App\Services\HomeService;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __construct(protected HomeService $homeService)
    {

    }

    public function index()
    {
        Cache::forget('siteSettings');
        $siteSettings = Cache::remember('siteSettings', 60 * 60 * 24, function () {
            return Settings::all()->pluck('value', 'key');
        });

// 1. Ensure the services key exists and decode it if it's a string
        $rawServices = $siteSettings['services'] ?? '[]';
        $services = is_string($rawServices) ? json_decode($rawServices, true) : $rawServices;

// 2. Limit trips based on your dynamic setting
        $tripsCount = $siteSettings['trips_count'] ?? 3;
        $trips = Trip::with('pricingTiers')->limit($tripsCount)->get();

        $featuredTrip = Trip::with('pricingTiers')->where('is_featured', true)->first();
        $asideTrips = Trip::with('pricingTiers')->where('is_featured', false)->limit(2)->get();

        $servicesStyling = $this->homeService->getServicesStyling();

// 3. Apply random styling to services
        if (is_array($services)) {
            foreach ($services as &$service) {
                // Using array_rand is cleaner than rand(0, 5) if the styling array size changes
                $styleKey = array_rand($servicesStyling);

                $service['bg_class'] = $servicesStyling[$styleKey]['bg_class'];
                $service['icon_bg_class'] = $servicesStyling[$styleKey]['icon_bg_class'];
                $service['title_class'] = $servicesStyling[$styleKey]['title_class'];
                $service['text_class'] = $servicesStyling[$styleKey]['text_class'];
                $service['link_class'] = $servicesStyling[$styleKey]['link_class'];
            }
        }

        $testimonials = $this->homeService->getTestimonials();
        $announcements = Announcement::where('is_published', true)
            ->where(fn($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->orderBy('published_at', 'desc')
            ->get();
        return view('home', [
            'trips' => $trips,
            'featuredTrip' => $featuredTrip,
            'asideTrips' => $asideTrips,
            'services' => $services, // The styled array
            'testimonials' => $testimonials,
            'siteSettings' => $siteSettings,
            'announcements' => $announcements,
        ]);
    }
}
