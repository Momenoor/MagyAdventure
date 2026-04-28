<!-- ══════════════════════════════════ FOOTER -->
<footer class="bg-forest py-20 px-5">
    <div class="max-w-[1300px] mx-auto">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12 mb-14">
            <!-- Brand -->
            <div class="flex flex-col items-center sm:items-start text-center sm:text-left">
                <div class="flex items-center gap-2.5 mb-4">
                    @if(isset($siteSettings['logo']))
                        <img src="{{ asset('storage/' . $siteSettings['logo']) }}" alt="{{ $siteSettings['site_title'] ?? 'Magy Adventures' }}" class="h-10 w-auto">
                    @else
                        <div class="w-10 h-10 rounded-full bg-teal flex items-center justify-center text-xl">⛰️</div>
                    @endif
                    <div class="font-bebas text-2xl tracking-widest text-cream leading-none uppercase">
                        {!! $siteSettings['site_title'] ?? 'MAGY <span class="text-amber">ADVENTURES</span>' !!}
                    </div>
                </div>
                <p class="text-cream/50 text-sm leading-relaxed max-w-[260px]">
                    {{ $siteSettings['footer_text'] ?? 'UAE\'s premier camping and outdoor adventure company. Sport is life — we live by it.' }}
                </p>
                <div class="flex flex-wrap gap-2 mt-5">
                    @if(isset($siteSettings['social_links']))
                        @foreach($siteSettings['social_links'] as $link)
                            @php
                                $platform = \App\Enums\SocialMedia::tryFrom($link['name']);
                                $icon = $platform->getIcon();
                            @endphp
                            <a href="{{ $link['url'] }}" target="_blank"
                               class="w-8 h-8  bg-cream/6  flex items-center justify-center text-cream/60 hover:text-amber-500 transition-all no-underline text-sm"
                               title="{{ $platform ? $platform->getLabel() : $link['name'] }}">
                                <x-icon name="{{ $platform ? $platform->getIcon() : 'link' }}" />
                            </a>
                        @endforeach
                    @else
                        <a href="#"
                           class="w-9 h-9 rounded-full bg-cream/6 border border-cream/10 flex items-center justify-center text-cream/60 hover:bg-amber hover:border-amber hover:text-forest transition-all no-underline text-sm">📷</a>
                        <a href="#"
                           class="w-9 h-9 rounded-full bg-cream/6 border border-cream/10 flex items-center justify-center text-cream/60 hover:bg-amber hover:border-amber hover:text-forest transition-all no-underline text-sm">🎵</a>
                        <a href="#"
                           class="w-9 h-9 rounded-full bg-cream/6 border border-cream/10 flex items-center justify-center text-cream/60 hover:bg-amber hover:border-amber hover:text-forest transition-all no-underline text-sm">💬</a>
                        <a href="#"
                           class="w-9 h-9 rounded-full bg-cream/6 border border-cream/10 flex items-center justify-center text-cream/60 hover:bg-amber hover:border-amber hover:text-forest transition-all no-underline text-sm">📘</a>
                    @endif
                </div>
            </div>

            <!-- Adventures -->
            <div class="text-center sm:text-left">
                <div class="font-bebas text-base tracking-widest text-cream mb-4">Adventures</div>
                <ul class="space-y-2.5 list-none">
                    <li><a href="#" class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">Desert
                            Camping</a></li>
                    <li><a href="#" class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">Mountain
                            Treks</a></li>
                    <li><a href="#" class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">Water
                            Activities</a></li>
                    <li><a href="#" class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">Overnight
                            Safari</a></li>
                    <li><a href="#" class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">International
                            Tours</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div class="text-center sm:text-left">
                <div class="font-bebas text-base tracking-widest text-cream mb-4">Company</div>
                <ul class="space-y-2.5 list-none">
                    <li><a href="#" class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">About
                            Us</a></li>
                    <li><a href="#" class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">Our
                            Guides</a></li>
                    <li><a href="#" class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">Safety
                            Policy</a></li>
                    <li><a href="#"
                           class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">Blog</a></li>
                    <li><a href="#" class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">Careers</a>
                    </li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="text-center sm:text-left">
                <div class="font-bebas text-base tracking-widest text-cream mb-4">Contact</div>
                <ul class="space-y-2.5 list-none">
                    <li><a href="tel:{{ $siteSettings['phone_number'] ?? '+97150000000' }}"
                           class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">📞 {{ $siteSettings['phone_number'] ?? '+971 50 000 0000' }}</a></li>
                    <li><a href="mailto:{{ $siteSettings['email'] ?? 'hello@magyadventures.ae' }}"
                           class="text-cream/50 text-sm hover:text-amber transition-colors no-underline">✉️
                            {{ $siteSettings['email'] ?? 'hello@magyadventures.ae' }}</a></li>
                    <li><span class="text-cream/50 text-sm">📍 {{ $siteSettings['address'] ?? 'Sharjah, UAE' }}</span></li>
                    <li><span class="text-cream/50 text-sm">🕐 {{ $siteSettings['working_time'] ?? 'Mon–Sat 9am–7pm' }}</span></li>
                    <li>
                        <button @click.prevent="loginOpen=true"
                                class="text-cream/50 text-sm hover:text-amber transition-colors bg-transparent border-none cursor-pointer p-0 font-body">
                            🔐 My Account
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom bar -->
        <div
            class="border-t border-cream/8 pt-7 flex flex-wrap items-center justify-between gap-4 text-cream/45 text-xs">
            <span>{!!  str_replace('{year}',date('Y'),$siteSettings['footer_copyright']) ?? '© ' . date('Y') . ' Magy Adventures. All rights reserved.' !!}</span>
            <div class="flex gap-5">
                <a href="#" class="text-cream/45 hover:text-amber transition-colors no-underline">Privacy</a>
                <a href="#" class="text-cream/45 hover:text-amber transition-colors no-underline">Terms</a>
                <a href="#" class="text-cream/45 hover:text-amber transition-colors no-underline">Cookies</a>
            </div>
        </div>
    </div>
</footer>
