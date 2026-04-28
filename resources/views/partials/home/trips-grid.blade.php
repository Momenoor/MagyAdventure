<section id="trips" class="py-20 px-5 bg-teal relative overflow-hidden" x-data="{ filterActive: 'All' }">
    <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-sage/8 pointer-events-none"></div>
    <div class="absolute -bottom-20 -right-16 w-72 h-72 rounded-full bg-amber/6 pointer-events-none"></div>

    <div class="max-w-[1300px] mx-auto relative z-10">

        <div class="flex items-end justify-between flex-wrap gap-6 mb-10">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-[1.5px] bg-amber"></div>
                    <span class="text-[0.72rem] uppercase tracking-[0.18em] text-amber font-semibold">{{ $siteSettings['trip_section_title'] ?? 'All Expeditions' }}</span>
                </div>
                <h2 class="font-display font-bold text-cream text-4xl lg:text-5xl leading-tight">{!! $siteSettings['trip_section_subtitle'] ?? 'Upcoming<br/>Adventures' !!}</h2>
                <p class="text-cream/55 font-light text-base mt-1.5 max-w-xs">{{ $siteSettings['trip_section_description'] ?? 'Every trip is an invitation to push your limits.' }}</p>
            </div>

            <div class="flex gap-2 flex-wrap">
                @php
                    $categories = $trips->pluck('category')->unique()->filter()->values();
                @endphp
                <button
                    @click="filterActive='All'"
                    :class="filterActive==='All'
                            ? 'bg-amber border-amber text-forest font-semibold'
                            : 'bg-cream/7 border-cream/12 text-cream/70 hover:bg-amber hover:border-amber hover:text-forest hover:font-semibold'"
                    class="px-5 py-2 rounded-full border text-[0.82rem] tracking-wide transition-all cursor-pointer font-body">
                    All
                </button>
                @foreach($categories as $cat)
                    <button
                        @click="filterActive='{{ $cat->value }}'"
                        :class="filterActive==='{{ $cat->value }}'
                            ? 'bg-amber border-amber text-forest font-semibold'
                            : 'bg-cream/7 border-cream/12 text-cream/70 hover:bg-amber hover:border-amber hover:text-forest hover:font-semibold'"
                        class="px-5 py-2 rounded-full border text-[0.82rem] tracking-wide transition-all cursor-pointer font-body">
                        {{ $cat->getLabel() }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($trips as $trip)
                <div class="event-card bg-cream/4 border border-cream/8 rounded-3xl overflow-hidden flex flex-col"
                     x-show="filterActive === 'All' || '{{ $trip->category->value }}' === filterActive"
                     x-transition>

                    <div class="h-48 relative overflow-hidden" style="background:{{ $trip->meta['bg_gradient'] ?? '#2d4a4a' }}">
                        <a href="{{ route('trips.show', $trip->slug) }}" class="absolute inset-0 z-10"></a>
                        <div class="absolute inset-0 w-full h-full">
                            @if($trip->hasMedia('featured_image'))
                                {{-- We add object-cover and w-full h-full to the image attributes --}}
                                {{ $trip->getFirstMedia('featured_image')->img('', [
                                    'class' => 'w-full h-full object-cover',
                                    'alt' => $trip->title
                                ]) }}
                            @else
                                {{-- Fallback to the SVG illustration from your Seeder meta --}}
                                <div class="w-full h-full opacity-40">
                                    {!! $trip->meta['illustration'] ?? '' !!}
                                </div>
                            @endif
                        </div>

                        <span class="absolute top-3 right-3 {{ $trip->meta['difficulty_class'] ?? 'bg-amber' }} text-white text-[0.65rem] font-bold tracking-[0.1em] uppercase px-3 py-1 rounded-full">
                            {{ $trip->difficulty->getLabel() }}
                        </span>
                    </div>

                    <div class="p-6 flex flex-col flex-1 {{ $trip->meta['bg_class'] ?? '' }}">
                        <div class="text-[0.7rem] uppercase tracking-[0.12em] text-sage-light mb-1.5">
                            🗓 {{ $trip->start_date->format('M j') }}–{{ $trip->end_date->format('j') }} · {{ $trip->duration_days }} Days
                        </div>

                        <div class="font-display font-bold text-cream text-xl leading-snug mb-1 {{ $trip->meta['title_class'] ?? '' }}">
                            <a href="{{ route('trips.show', $trip->slug) }}" class="hover:text-amber transition-colors no-underline text-inherit">
                                {{ $trip->title }}
                            </a>
                        </div>

                        <div class="text-cream/50 text-sm mb-3">📍 {{ $trip->location }}</div>

                        @php
                            $spots_taken = $trip->bookings_count ?? 0; // Assuming you eager load bookings_count
                            $percent = ($trip->max_capacity > 0) ? ($spots_taken / $trip->max_capacity) * 100 : 0;
                        @endphp

                        <div class="flex items-center gap-2 text-cream/45 text-xs mb-0.5">
                            <span>{{ $spots_taken }}/{{ $trip->max_capacity }} spots</span>
                            <div class="spots-bar flex-1 bg-white/10 h-1 rounded-full overflow-hidden">
                                <div class="h-full transition-all duration-500"
                                     style="width:{{ $percent }}%; background: {{ $percent > 80 ? '#ef4444' : '#fbbf24' }}"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-cream/8">
                            <div class="font-bebas text-2xl text-amber tracking-wider">
                                AED {{ number_format($trip->min_price) }}
                            </div>

                            <button @click="addToCart('{{ $trip->title }}','{{ $trip->start_date->format('M j') }}', {{ $trip->min_price }}, '{{ $trip->meta['icon'] ?? '⛺' }}')"
                                    class="{{ $trip->meta['link_class'] ?? 'bg-amber/15 border border-amber/30 text-amber' }} px-4 py-2 rounded-full text-xs font-semibold hover:bg-amber hover:text-forest transition-all cursor-pointer font-body">
                                {{ $trip->meta['link_text'] ?? 'Add to Cart' }}
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
