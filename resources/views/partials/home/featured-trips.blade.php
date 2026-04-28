<!-- ══════════════════════════════════ FEATURED EVENT -->
<section id="about" class="py-28 px-5 max-w-[1300px] mx-auto">

    <!-- Section label -->
    <div class="flex items-center gap-3 mb-3">
        <div class="w-10 h-[1.5px] bg-amber"></div>
        <span class="text-[0.72rem] uppercase tracking-[0.18em] text-amber-dark font-semibold">Featured Trip</span>
    </div>
    <h2 class="font-display font-bold text-teal text-4xl lg:text-5xl leading-tight mb-2">Don't Miss This<br/>Season's
        Highlight</h2>
    <p class="text-teal-light font-light text-base leading-relaxed max-w-sm">Our most popular expedition, with limited
        spots filling fast every season.</p>

    <!-- Big featured card -->
    <div class="mt-10 grid grid-cols-1 lg:grid-cols-[1.2fr_1fr] gap-0.5 rounded-3xl lg:rounded-4xl overflow-hidden shadow-card-lg">

        @if($featuredTrip)
            <!-- Main card — teal -->
            <div class="bg-teal relative flex flex-col justify-end p-6 md:p-10 min-h-[400px] md:min-h-[480px] overflow-hidden">
                <!-- Decorative circles -->
                <div class="absolute -top-10 -right-10 w-48 h-48 md:w-72 md:h-72 rounded-full bg-sage/10 pointer-events-none"></div>
                <div class="absolute -bottom-16 -left-5 w-36 h-36 md:w-56 md:h-56 rounded-full bg-amber/8 pointer-events-none"></div>

                @php
                    $spots_left = $featuredTrip->max_capacity - ($featuredTrip->bookings_count ?? 0);
                @endphp
                    <!-- Badge -->
                <div
                    class="absolute top-5 left-5 md:top-7 md:left-7 flex items-center gap-1.5 bg-amber text-forest text-[0.6rem] md:text-[0.7rem] font-bold tracking-[0.12em] uppercase px-3 py-1 md:px-4 md:py-1.5 rounded-full z-20">
                    🔥 Selling Fast — {{ $spots_left }} Spots Left
                </div>

                <!-- Image/Illustration background -->
                <div class="absolute inset-0 z-0">
                    @if($featuredTrip->hasMedia('featured_image'))
                        {{ $featuredTrip->getFirstMedia('featured_image')->img('', [
                            'class' => 'w-full h-full object-cover opacity-30',
                            'alt' => $featuredTrip->title
                        ]) }}
                    @else
                        <div class="absolute inset-0 flex items-center justify-center opacity-15 pointer-events-none">
                            <svg viewBox="0 0 400 300" fill="none" class="w-4/5 max-w-sm">
                                <polygon points="0,300 100,100 200,220 300,60 400,160 400,300"
                                         fill="rgba(245,232,210,0.4)"/>
                                <circle cx="340" cy="50" r="30" fill="rgba(212,151,42,0.5)"/>
                                <polygon points="170,240 200,200 230,240" fill="rgba(245,232,210,0.7)"/>
                                <polygon points="50,280 62,255 74,280" fill="rgba(245,232,210,0.4)"/>
                                <polygon points="310,275 320,252 330,275" fill="rgba(245,232,210,0.4)"/>
                            </svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-teal via-teal/40 to-transparent"></div>
                </div>

                <!-- Content -->
                <div class="relative z-10">
                    <div class="flex items-center gap-2 text-sage-light text-[0.78rem] uppercase tracking-wide mb-3">
                        📅 {{ $featuredTrip->start_date->format('M j') }}
                        – {{ $featuredTrip->end_date->format('M j, Y') }}
                        &nbsp;·&nbsp; {{ $featuredTrip->duration_days }} Days
                    </div>
                    <h3 class="font-display font-black text-cream leading-tight mb-3"
                        style="font-size:clamp(1.7rem,3.5vw,2.7rem)">
                        <a href="{{ route('trips.show', $featuredTrip->slug) }}"
                           class="hover:text-amber transition-colors no-underline text-inherit">
                            {!!     str($featuredTrip->title)->wordCount() === 3 ? str_replace(' ', '<br/>', $featuredTrip->title) : $featuredTrip->title !!}
                        </a>
                    </h3>
                    <div class="text-cream/60 text-sm font-light leading-relaxed max-w-lg mb-6">
                        {!!  Str::limit($featuredTrip->description, 120)  !!}
                    </div>
                    <div class="flex flex-wrap gap-4 md:gap-8 mb-7">
                        <div>
                            <div class="text-[0.6rem] md:text-[0.65rem] uppercase tracking-[0.1em] text-sage-light mb-0.5">Location</div>
                            <div class="text-cream font-semibold text-xs md:text-sm">{{ $featuredTrip->location }}</div>
                        </div>
                        <div>
                            <div class="text-[0.6rem] md:text-[0.65rem] uppercase tracking-[0.1em] text-sage-light mb-0.5">Difficulty
                            </div>
                            <div class="text-cream font-semibold text-xs md:text-sm">{{ $featuredTrip->difficulty->getLabel() }}</div>
                        </div>
                        <div>
                            <div class="text-[0.6rem] md:text-[0.65rem] uppercase tracking-[0.1em] text-sage-light mb-0.5">Price</div>
                            <div class="text-amber-bright font-semibold text-xs md:text-sm">
                                AED {{ number_format($featuredTrip->min_price) }}</div>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button
                            @click="addToCart('{{ $featuredTrip->title }}','{{ $featuredTrip->start_date->format('M j') }}', {{ $featuredTrip->min_price }}, '🏔️')"
                            class="inline-flex items-center justify-center gap-2 bg-amber text-forest px-7 py-3 rounded-full font-bold text-sm
                     hover:bg-amber-bright hover:-translate-y-0.5 transition-all cursor-pointer border-none shadow-amber">
                            Book Now — AED {{ number_format($featuredTrip->min_price) }} →
                        </button>
                        <a href="{{ route('trips.show', $featuredTrip->slug) }}"
                           class="inline-flex items-center justify-center gap-2 border border-cream/20 text-cream px-7 py-3 rounded-full font-bold text-sm
                     hover:bg-cream/10 transition-all no-underline">
                            Details ↗
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Aside: two mini cards -->
        <div class="flex flex-col gap-0.5">
            @foreach($asideTrips as $trip)
                <div class="group bg-forest flex-1 p-9 flex flex-col justify-center relative overflow-hidden cursor-pointer
               hover:bg-teal-mid transition-colors duration-300">
                    <a href="{{ route('trips.show', $trip->slug) }}" class="absolute inset-0 z-10"></a>
                    <div
                        class="absolute -bottom-5 -right-5 w-24 h-24 rounded-full bg-cream/4 transition-transform duration-500 group-hover:scale-[3]"></div>
                    <div
                        class="w-11 h-11 rounded-xl bg-cream/8 flex items-center justify-center text-2xl mb-5 group-hover:bg-cream/15 transition-colors relative z-0">
                        {{ $trip->meta['icon'] ?? '🏔️' }}
                    </div>
                    <div class="font-display font-bold text-cream text-lg mb-1">{{ $trip->title }}</div>
                    <div class="text-cream/50 text-sm leading-relaxed">
                        {{ Str::limit($trip->description, 80) }}
                    </div>
                    <div class="flex items-center justify-between mt-3">
                        <div class="font-bebas text-2xl text-amber tracking-wider">
                            AED {{ number_format($trip->min_price) }}</div>
                        <button
                            @click.stop="addToCart('{{ $trip->title }}','{{ $trip->start_date->format('M j') }}', {{ $trip->min_price }}, '{{ $trip->meta['icon'] ?? '🏔️' }}')"
                            class="relative z-20 bg-amber/10 border border-amber/30 text-amber px-4 py-1.5 rounded-full text-xs font-bold hover:bg-amber hover:text-forest transition-all">
                            + Add
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
