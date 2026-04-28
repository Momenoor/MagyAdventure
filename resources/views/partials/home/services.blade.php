<!-- ══════════════════════════════════ SERVICES -->
<section id="services" class="py-28 px-5 max-w-[1300px] mx-auto">

    <div class="flex items-center gap-3 mb-3">
        <div class="w-10 h-[1.5px] bg-amber"></div>
        <span class="text-[0.72rem] uppercase tracking-[0.18em] text-amber-dark font-semibold">{{ $siteSettings['services_section_title'] ?? 'What We Offer' }}</span>
    </div>
    <h2 class="font-display font-bold text-teal text-4xl lg:text-5xl leading-tight mb-2">
        {!! $siteSettings['services_section_subtitle'] ?? 'Everything You Need<br/>for the Wild' !!}
    </h2>
    <p class="text-teal-light font-light text-base leading-relaxed max-w-md">
        {{ $siteSettings['services_section_description'] ?? 'From gear to guides, we handle every detail so you can focus on the adventure.' }}
    </p>

    <!-- 3×2 bento grid -->
    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($services as $service)
            <div class="service-card {{ $service['bg_class'] }} {{ $service['border_class'] ?? '' }} rounded-3xl lg:rounded-4xl p-7 lg:p-9">
                <div class="w-12 h-12 lg:w-14 lg:h-14 rounded-2xl {{ $service['icon_bg_class'] }} flex items-center justify-center text-2xl lg:text-3xl mb-6"><x-icon name="{{ $service['icon'] ?? 'heroicon-o-link' }}" /></div>
                <div class="font-display font-bold {{ $service['title_class'] }} text-lg lg:text-xl leading-snug mb-2">{{ $service['title'] }}</div>
                <p class="{{ $service['text_class'] }} text-sm leading-relaxed font-light">{{ $service['description'] }}</p>
                <a href="{{ $service['url'] }}"
                   class="inline-flex items-center gap-1.5 mt-5 text-[0.7rem] lg:text-xs font-semibold uppercase tracking-wider {{ $service['link_class'] }} hover:gap-2.5 transition-all no-underline">
                   {{ $service['button_text'] }} →
                </a>
            </div>
        @endforeach
    </div>
</section>
