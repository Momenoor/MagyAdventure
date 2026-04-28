<!-- ══════════════════════════════════ CTA STRIP -->
<section id="contact" class="py-24 px-5 bg-amber relative overflow-hidden diagonal-stripe">
    <div class="max-w-3xl mx-auto text-center relative z-10">
        <h2 class="font-display font-black text-forest leading-tight mb-3" style="font-size:clamp(2rem,5vw,3.8rem)">
            {!! $siteSettings['cta_title'] ?? 'Your Next<br/>Adventure Awaits' !!}
        </h2>
        <p class="text-forest/65 font-light text-base mb-8">
            {{ $siteSettings['cta_description'] ?? 'Join 12,000+ explorers who found their wild side with Magy Adventures.' }}
        </p>
        <div class="flex gap-3 justify-center flex-wrap">
            <a href="{{ $siteSettings['cta_button_url'] ?? '#trips' }}"
               class="inline-flex items-center gap-2 bg-forest text-cream px-8 py-3.5 rounded-full font-semibold text-[0.95rem]
               hover:bg-teal hover:-translate-y-0.5 hover:shadow-forest transition-all no-underline shadow-forest">
                {{ $siteSettings['cta_button_text'] ?? 'Browse All Trips' }} →
            </a>
            <a href="tel:{{ $siteSettings['phone_number'] ?? '+971500000000' }}"
               class="inline-flex items-center gap-2 border border-forest/25 text-forest px-8 py-3.5 rounded-full font-medium text-[0.95rem]
               hover:border-forest hover:bg-forest/8 transition-all no-underline">
                📞 Call Us
            </a>
        </div>
    </div>
</section>
