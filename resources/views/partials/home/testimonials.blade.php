<!-- ══════════════════════════════════ TESTIMONIALS -->
<section id="stories" class="py-24 px-5 bg-forest relative overflow-hidden">
    <div
        class="absolute top-0 left-0 w-80 h-80 rounded-full bg-teal/10 -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
    <div
        class="absolute bottom-0 right-0 w-60 h-60 rounded-full bg-amber/6 translate-x-1/3 translate-y-1/3 pointer-events-none"></div>

    <div class="max-w-[1300px] mx-auto relative z-10">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-[1.5px] bg-amber"></div>
            <span class="text-[0.72rem] uppercase tracking-[0.18em] text-amber font-semibold">{{ $siteSettings['testimonial_section_title'] ?? 'Explorer Stories' }}</span>
        </div>
        <h2 class="font-display font-bold text-cream text-4xl lg:text-5xl leading-tight mb-2">
            {!! $siteSettings['testimonial_section_subtitle'] ?? 'Straight From<br/>the Campfire' !!}
        </h2>
        <p class="text-cream/55 font-light text-base max-w-xs">{{ $siteSettings['testimonial_section_description'] ?? 'Real adventures, real people, unforgettable moments.' }}</p>

        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($testimonials as $testimonial)
                <div class="bg-cream/4 border border-cream/8 rounded-3xl p-6 lg:p-8">
                    <div class="font-display text-5xl lg:text-6xl text-amber/50 leading-none mb-3">"</div>
                    <p class="text-cream/75 text-sm leading-relaxed italic font-light mb-6">
                        {{ $testimonial['content'] }}
                    </p>
                    <div class="flex items-center gap-3">
                        <div
                            class="w-11 h-11 rounded-full bg-teal-mid flex items-center justify-center font-bebas text-xl text-cream">
                            {{ $testimonial['initials'] }}
                        </div>
                        <div>
                            <div class="font-semibold text-cream text-sm">{{ $testimonial['name'] }}</div>
                            <div class="text-cream/45 text-xs mt-0.5">{{ $testimonial['location'] }} · {{ $testimonial['trip'] }}</div>
                            <div class="text-amber text-sm mt-1">
                                @for($i=0; $i<$testimonial['rating']; $i++)★@endfor
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
