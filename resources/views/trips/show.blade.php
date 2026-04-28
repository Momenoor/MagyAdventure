@extends('layouts.app')

@section('title', $trip->title . ' — ' . ($siteSettings['site_title'] ?? 'Magy Adventures'))

@section('content')
    <main class="bg-teal min-h-screen">
        <!-- Trip Hero -->
        <section class="relative pt-12 pb-20 px-5 overflow-hidden">
            <div class="absolute inset-0 z-0">
                @if($trip->hasMedia('featured_image'))
                    {{ $trip->getFirstMedia('featured_image')->img('', [
                        'class' => 'w-full h-full object-cover opacity-30',
                        'alt' => $trip->title
                    ]) }}
                @else
                    <div class="w-full h-full opacity-20" style="background:{{ $trip->meta['bg_gradient'] ?? '#2d4a4a' }}">
                        {!! $trip->meta['illustration'] ?? '' !!}
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-b from-teal/80 via-teal/90 to-teal"></div>
            </div>

            <div class="max-w-[1100px] mx-auto relative z-10 text-center">
                <div class="inline-flex items-center gap-2 bg-amber/10 border border-amber/20 rounded-full px-4 py-1 text-[0.7rem] font-bold tracking-widest uppercase text-amber mb-6">
                    <span class="w-2 h-2 rounded-full bg-amber animate-pulse"></span>
                    {{ $trip->category->getLabel() }} • {{ $trip->difficulty->getLabel() }}
                </div>

                <h1 class="font-display font-bold text-cream text-5xl lg:text-7xl leading-tight mb-6">
                    {{ $trip->title }}
                </h1>

                @if($userBooking)
                    <div class="inline-flex items-center gap-3 bg-cream/10 border border-cream/20 rounded-2xl px-6 py-3 mb-8 animate-fade-in">
                        <span class="text-amber text-xl">✓</span>
                        <div class="text-left">
                            <p class="text-cream font-bold text-sm">You've already booked this trip!</p>
                            <p class="text-cream/60 text-xs">Status:
                                <span class="uppercase tracking-wider font-bold @if($userBooking->status->value === 'confirmed') text-emerald-400 @elseif($userBooking->status->value === 'pending') text-amber @else text-rose-400 @endif">
                                    {{ $userBooking->status->getLabel() }}
                                </span>
                            </p>
                        </div>
                    </div>
                @endif

                <div class="flex flex-wrap justify-center gap-6 text-cream/70 font-light text-base">
                    <div class="flex items-center gap-2">
                        <span class="text-amber">📍</span> {{ $trip->location }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-amber">🗓</span> {{ $trip->start_date->format('M j, Y') }} – {{ $trip->end_date->format('M j, Y') }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-amber">⏱</span> {{ $trip->duration_days }} Days
                    </div>
                </div>
            </div>
        </section>

        <!-- Trip Content -->
        <section class="py-16 px-5 relative">
            <div class="max-w-[1100px] mx-auto grid grid-cols-1 lg:grid-cols-3 gap-12">

                <!-- Left Column: Details -->
                <div class="lg:col-span-2 space-y-12">
                    <!-- Description -->
                    <div class="bg-cream/4 border border-cream/8 rounded-3xl p-8 lg:p-10">
                        <h2 class="font-display font-bold text-cream text-3xl mb-6 flex items-center gap-3">
                            <span class="text-amber text-2xl">🌿</span> Overview
                        </h2>
                        <div class="prose prose-invert max-w-none text-cream/70 leading-relaxed font-light text-lg">
                            {!! nl2br(e($trip->description)) !!}
                        </div>
                    </div>

                    <!-- Gallery -->
                    @if($trip->getMedia('gallery')->count() > 0)
                        <div class="bg-cream/4 border border-cream/8 rounded-3xl p-8 lg:p-10">
                            <h2 class="font-display font-bold text-cream text-3xl mb-8 flex items-center gap-3">
                                <span class="text-amber text-2xl">📸</span> Expedition Gallery
                            </h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                @foreach($trip->getMedia('gallery') as $media)
                                    <div class="aspect-square rounded-2xl overflow-hidden group cursor-pointer relative"
                                         @click="openGallery('{{ $media->getUrl() }}')">
                                        {{ $media->img('', ['class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-110']) }}
                                        <div class="absolute inset-0 bg-teal/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <span class="text-cream text-2xl">🔍</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Fullscreen Gallery Overlay (Simple implementation) -->
                        <div x-data="{ open: false, currentImg: '' }"
                             @gallery-open.window="open = true; currentImg = $event.detail.img"
                             x-show="open"
                             class="fixed inset-0 z-[100] bg-teal-dark/95 backdrop-blur-md flex items-center justify-center p-5"
                             x-transition.opacity>
                            <button @click="open = false" class="absolute top-10 right-10 text-cream text-4xl hover:text-amber">&times;</button>
                            <img :src="currentImg" class="max-w-full max-h-[90vh] rounded-2xl shadow-2xl">
                        </div>

                        <script>
                            function openGallery(imgUrl) {
                                window.dispatchEvent(new CustomEvent('gallery-open', { detail: { img: imgUrl } }));
                            }
                        </script>
                    @endif

                    <!-- Itinerary -->
                    @if($trip->itinerary)
                    <div class="bg-cream/4 border border-cream/8 rounded-3xl p-8 lg:p-10">
                        <h2 class="font-display font-bold text-cream text-3xl mb-8 flex items-center gap-3">
                            <span class="text-amber text-2xl">🗺️</span> Trip Itinerary
                        </h2>
                        <div class="space-y-6">
                            @php
                                // Assuming itinerary is stored as JSON or string-separated
                                $itineraryItems = is_array($trip->itinerary) ? $trip->itinerary : explode("\n", $trip->itinerary);
                            @endphp
                            @foreach($itineraryItems as $index => $item)
                                @if(trim($item))
                                <div class="relative pl-10 pb-6 border-l border-cream/10 last:pb-0">
                                    <div class="absolute left-[-9px] top-0 w-4 h-4 rounded-full bg-amber border-4 border-teal"></div>
                                    <div class="text-amber font-bebas text-xl tracking-wider mb-1">Day {{ $index + 1 }}</div>
                                    <div class="text-cream/80 font-light leading-relaxed">{!! $item !!}</div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Location / Map -->
                    @if($trip->map_embed_url)
                    <div class="bg-cream/4 border border-cream/8 rounded-3xl overflow-hidden">
                        <div class="p-8 lg:p-10 pb-0">
                            <h2 class="font-display font-bold text-cream text-3xl mb-6 flex items-center gap-3">
                                <span class="text-amber text-2xl">📍</span> Meeting Point
                            </h2>
                        </div>
                        <div class="relative w-full h-80 bg-teal-dark overflow-hidden group">
{{--                            <iframe--}}
{{--                                src="{{ $trip->map_embed_url }}"--}}
{{--                                width="100%" height="100%"--}}
{{--                                style="border:0;"--}}
{{--                                allowfullscreen=""--}}
{{--                                loading="lazy"--}}
{{--                                referrerpolicy="no-referrer-when-downgrade"--}}
{{--                                class="absolute inset-0 w-full h-full">--}}
{{--                            </iframe>--}}
                            {!! $trip->map_embed_url !!}

                            <div class="absolute inset-0 bg-teal-dark/40 backdrop-grayscale pointer-events-none mix-blend-color group-hover:opacity-0 transition-opacity duration-500"></div>

                            {{-- This prevents accidental scrolling while swiping down the page --}}
                            <div class="absolute inset-0 pointer-events-none border border-white/5 shadow-inner"></div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Right Column: Sidebar / Booking -->
                <div class="space-y-6">
                    <!-- Pricing Tiers -->
                    @if($trip->pricingTiers->count() > 0)
                        <div class="bg-teal-dark/50 border border-cream/8 rounded-3xl p-6">
                            <h3 class="font-display font-bold text-cream text-xl mb-4">Pricing Options</h3>
                            <div class="space-y-4">
                                @foreach($trip->pricingTiers as $tier)
                                    <div class="flex justify-between items-center p-4 rounded-2xl bg-cream/5 border border-white/5">
                                        <div>
                                            <div class="text-cream font-bold">{{ $tier->name }}</div>
                                            @if($tier->description)
                                                <div class="text-cream/40 text-xs font-light">{{ $tier->description }}</div>
                                            @endif
                                        </div>
                                        <div class="text-amber font-bebas text-2xl">AED {{ number_format($tier->price) }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <!-- Addons -->
                    @if($trip->addons->count() > 0)
                        <div class="bg-cream/4 border border-cream/8 rounded-3xl p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-display font-bold text-cream text-xl">Available Extras</h3>
                                <span class="bg-amber/10 text-amber text-[0.6rem] px-2 py-1 rounded-md uppercase font-bold tracking-tighter">Optional</span>
                            </div>
                            <div class="space-y-3">
                                @foreach($trip->addons as $addon)
                                    @php
                                        $addonPrice = $addon->pivot->price ?? $addon->price_per_unit;
                                    @endphp
                                    <div class="group flex items-center justify-between p-3 rounded-xl bg-teal-dark/30 border border-white/5 hover:border-amber/30 transition-all">
                                        <div>
                                            <div class="text-cream/80 text-sm font-medium group-hover:text-cream">{{ $addon->name }}</div>
                                            @if($addon->description)
                                                <div class="text-cream/40 text-[0.65rem] font-light">{{ Str::limit($addon->description, 40) }}</div>
                                            @endif
                                        </div>
                                        <div class="text-amber font-bebas text-lg">+AED {{ number_format($addonPrice) }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="bg-amber rounded-3xl p-8 sticky top-28 shadow-amber-lg">
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between items-center py-3 border-b border-forest/10">
                                <span class="text-forest/70 text-sm">Availability</span>
                                <span class="text-forest font-bold text-sm">{{ ($trip->max_capacity - ($trip->bookings_count ?? 0)) }} Spots Left</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-forest/10">
                                <span class="text-forest/70 text-sm">Duration</span>
                                <span class="text-forest font-bold text-sm">{{ $trip->duration_days }} Days</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-forest/10">
                                <span class="text-forest/70 text-sm">Level</span>
                                <span class="text-forest font-bold text-sm">{{ $trip->difficulty->getLabel() }}</span>
                            </div>
                        </div>

                        <button @click="addToCart('{{ $trip->title }}','{{ $trip->start_date->format('M j') }}', {{ $trip->min_price }}, '{{ $trip->meta['icon'] ?? '⛺' }}')"
                                class="w-full bg-forest text-cream py-4 rounded-2xl font-bold text-lg hover:bg-teal transition-all shadow-xl flex items-center justify-center gap-3">
                            Reserve Your Spot <span>→</span>
                        </button>

                        <p class="text-forest/50 text-[0.7rem] text-center mt-4 font-medium italic">
                            * Instant confirmation • Secure payment
                        </p>
                    </div>

                </div>

            </div>
        </section>

        @if($relatedTrips->count() > 0)
            <section class="py-20 px-5 border-t border-cream/5">
                <div class="max-w-[1100px] mx-auto">
                    <h2 class="font-display font-bold text-cream text-3xl mb-10">Similar Adventures</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedTrips as $related)
                            <a href="{{ route('trips.show', $related->slug) }}" class="group block bg-cream/4 border border-cream/8 rounded-3xl overflow-hidden hover:bg-cream/8 transition-all">
                                <div class="aspect-video relative">
                                    @if($related->hasMedia('featured_image'))
                                        {{ $related->getFirstMedia('featured_image')->img('', ['class' => 'w-full h-full object-cover transition-transform group-hover:scale-105']) }}
                                    @else
                                        <div class="w-full h-full bg-teal-dark"></div>
                                    @endif
                                    <div class="absolute top-4 left-4 bg-amber text-forest text-[0.6rem] font-bold px-2 py-1 rounded-full uppercase tracking-tighter">
                                        {{ $related->category->getLabel() }}
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-cream font-bold mb-2 group-hover:text-amber transition-colors">{{ $related->title }}</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-cream/50 text-xs">{{ $related->duration_days }} Days</span>
                                        <span class="text-amber font-bebas text-xl">AED {{ number_format($related->min_price) }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @include('partials.home.cta-strip')
    </main>

    @include('partials.home.footer')
    @include('partials.home.cart-sidebar')
    @include('partials.home.login-modal')
@endsection
