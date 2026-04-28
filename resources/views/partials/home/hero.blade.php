<!-- ══════════════════════════════════ HERO -->
<section class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden">

    <!-- BG gradients -->
    <div class="absolute inset-0 bg-cream
    [background:radial-gradient(ellipse_80%_60%_at_50%_100%,rgba(45,74,74,0.16)_0%,transparent_70%),
               radial-gradient(ellipse_60%_40%_at_20%_20%,rgba(107,158,138,0.09)_0%,transparent_60%),
               radial-gradient(ellipse_40%_30%_at_80%_10%,rgba(212,151,42,0.07)_0%,transparent_50%),
               #f5e8d2]">
    </div>

    <!-- Mountain SVG landscape -->
    <div class="absolute bottom-0 left-0 right-0 h-[65%] pointer-events-none">
        <svg viewBox="0 0 1440 500" fill="none" xmlns="http://www.w3.org/2000/svg"
             preserveAspectRatio="none"
             class="w-full h-full absolute bottom-0 left-0">
            <polygon points="0,500 240,160 420,300 600,120 780,280 960,100 1140,260 1320,140 1440,200 1440,500"
                     fill="rgba(45,74,74,0.10)"/>
            <polygon points="0,500 180,220 360,340 560,180 760,320 920,150 1100,300 1280,180 1440,260 1440,500"
                     fill="rgba(45,74,74,0.18)"/>
            <polygon points="0,500 120,300 280,400 460,240 640,380 820,200 1000,360 1180,220 1360,340 1440,280 1440,500"
                     fill="rgba(45,74,74,0.30)"/>
            <g fill="rgba(26,46,46,0.42)">
                <polygon points="60,500 80,440 100,500"/>
                <polygon points="90,500 115,420 140,500"/>
                <polygon points="140,500 165,445 190,500"/>
                <polygon points="1280,500 1300,438 1320,500"/>
                <polygon points="1310,500 1335,418 1360,500"/>
                <polygon points="640,500 665,432 690,500"/>
                <polygon points="660,500 690,415 720,500"/>
            </g>
        </svg>
    </div>

    <!-- Hero content -->
    <div class="relative z-10 text-center px-5 max-w-4xl mx-auto">

        <!-- Eyebrow -->
        <div
            class="anim-0 inline-flex items-center gap-2 bg-teal/10 border border-teal/14 rounded-full px-5 py-1.5 text-xs font-medium tracking-[0.12em] uppercase text-teal-mid mb-6">
            <span class="w-3 h-3 rounded-full bg-amber animate-pulse-dot block"></span>
            {{ $siteSettings['site_Slogan'] ?? 'Sport Is Life — UAE\'s Premier Outdoor Adventure' }}
        </div>

        <!-- Title -->
        <h1 class="font-display font-black text-teal leading-[0.95] tracking-[-0.02em]"
            style="font-size:clamp(3.2rem,9vw,7rem)">

    <span class="relative inline-block overflow-hidden">
        {{ $siteSettings['hero_title'] ?? 'Where Wild' }}

        <span class="absolute inset-0 animate-wave bg-gradient-to-r from-transparent via-white/80 via-white/80 to-transparent bg-clip-text text-transparent">
            {{ $siteSettings['hero_title'] ?? 'Where Wild' }}
        </span>
    </span>

            <br/>
            <em class="text-amber block font-display font-black italic">{{ $siteSettings['hero_subtitle'] ?? 'Calls You' }}</em>
        </h1>

        <p class="anim-2 mt-5 text-teal-light font-light text-lg leading-relaxed max-w-md mx-auto">
            {{ $siteSettings['hero_description'] ?? 'Guided camping expeditions, desert treks & mountain escapes crafted for those who live to explore.' }}
        </p>

        <!-- CTA group -->
        <div class="anim-3 mt-9 flex gap-3 justify-center flex-wrap">
            <a href="{{ $siteSettings['hero_button_url'] ?? '#trips' }}"
               class="inline-flex items-center gap-2 bg-amber text-forest px-8 py-3.5 rounded-full font-semibold text-[0.95rem] tracking-wide
               hover:bg-amber-bright hover:-translate-y-0.5 hover:shadow-amber-lg transition-all shadow-amber no-underline">
                {{ $siteSettings['hero_button_text'] ?? 'Explore Trips' }} <span>→</span>
            </a>
            <a href="{{ $siteSettings['hero_secondary_button_url'] ?? '#about' }}"
               class="inline-flex items-center gap-2 border border-teal/25 text-teal px-8 py-3.5 rounded-full font-medium text-[0.95rem] tracking-wide
               hover:border-teal hover:bg-teal/5 transition-all no-underline">
                {{ $siteSettings['hero_secondary_button_text'] ?? 'Our Story' }} <span>↗</span>
            </a>
        </div>
    </div>

    <!-- Stats bar -->
    <div class="anim-4 relative z-10 flex flex-wrap gap-x-10 gap-y-6 justify-center mt-12 px-5">
        <div class="text-center min-w-[100px]">
            <div class="font-bebas text-3xl md:text-4xl text-teal tracking-wider leading-none">480<span class="text-amber">+</span>
            </div>
            <div class="text-[0.65rem] md:text-[0.7rem] uppercase tracking-[0.12em] text-teal-light mt-1">Adventures Led</div>
        </div>
        <div class="text-center min-w-[100px]">
            <div class="font-bebas text-3xl md:text-4xl text-teal tracking-wider leading-none">12<span class="text-amber">k</span>
            </div>
            <div class="text-[0.65rem] md:text-[0.7rem] uppercase tracking-[0.12em] text-teal-light mt-1">Happy Campers</div>
        </div>
        <div class="text-center min-w-[100px]">
            <div class="font-bebas text-3xl md:text-4xl text-teal tracking-wider leading-none">38</div>
            <div class="text-[0.65rem] md:text-[0.7rem] uppercase tracking-[0.12em] text-teal-light mt-1">Destinations</div>
        </div>
        <div class="text-center min-w-[100px]">
            <div class="font-bebas text-3xl md:text-4xl text-teal tracking-wider leading-none">4.9<span class="text-amber">★</span>
            </div>
            <div class="text-[0.65rem] md:text-[0.7rem] uppercase tracking-[0.12em] text-teal-light mt-1">Avg Rating</div>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div
        class="anim-5 absolute bottom-7 left-1/2 -translate-x-1/2 flex flex-col items-center gap-1.5 text-teal-light text-[0.68rem] tracking-[0.16em] uppercase z-10">
        <div class="w-px h-10 bg-gradient-to-b from-teal-light to-transparent animate-scroll-line origin-top"></div>
        Scroll
    </div>
</section>
