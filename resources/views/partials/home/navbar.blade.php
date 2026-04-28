<!-- ══════════════════════════════════ NAVBAR -->
<nav x-data="{ mobileMenu: false }"
     class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-6 lg:px-10 h-20
            bg-cream/90 backdrop-blur-xl border-b border-teal/10 transition-all">

    <!-- Logo -->
    <a href="{{ url('/') }}" class="flex items-center gap-2.5 no-underline">
        @if(isset($siteSettings['logo']))
            <img src="{{ asset('storage/' . $siteSettings['logo']) }}" alt="{{ $siteSettings['site_title'] ?? 'Magy Adventures' }}" class="h-12 md:h-16 w-auto">
        @else
            <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-teal flex items-center justify-center text-cream">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 md:w-5 md:h-5">
                    <path d="M3 17l4-8 4 5 3-4 4 7H3z"/>
                    <circle cx="17" cy="7" r="2"/>
                </svg>
            </div>
        @endif
        <div class="font-bebas text-xl md:text-2xl tracking-widest text-teal leading-none uppercase">
            {!! $siteSettings['site_title'] ?? 'MAGY <span class="text-amber">ADVENTURES</span>' !!}
        </div>
    </a>

    <!-- Nav links -->
    <ul class="hidden lg:flex items-center gap-8 list-none">
        <li><a href="#trips"
               class="nav-link text-sm font-medium text-teal tracking-wide hover:text-amber-dark transition-colors no-underline">Trips</a>
        </li>
        <li><a href="#services"
               class="nav-link text-sm font-medium text-teal tracking-wide hover:text-amber-dark transition-colors no-underline">Services</a>
        </li>
        <li><a href="#stories"
               class="nav-link text-sm font-medium text-teal tracking-wide hover:text-amber-dark transition-colors no-underline">Stories</a>
        </li>
        <li><a href="#about"
               class="nav-link text-sm font-medium text-teal tracking-wide hover:text-amber-dark transition-colors no-underline">About</a>
        </li>
        <li><a href="#contact"
               class="nav-link text-sm font-medium text-teal tracking-wide hover:text-amber-dark transition-colors no-underline">Contact</a>
        </li>
    </ul>

    <!-- Actions -->
    <div class="flex items-center gap-3">
        <!-- Cart -->
        <button @click="cartOpen=true"
                class="relative p-2 rounded-full hover:bg-teal/8 transition-colors text-teal text-lg md:text-xl cursor-pointer border-none bg-transparent">
            🛒
            <span x-show="cartCount>0" x-text="cartCount"
                  class="absolute top-1 right-1 w-3.5 h-3.5 md:w-4 md:h-4 rounded-full bg-amber text-white text-[9px] md:text-[10px] font-bold flex items-center justify-center"></span>
        </button>
        <!-- Login -->
        <button @click="loginOpen=true; authTab='login'"
                class="hidden md:block bg-teal text-cream px-5 py-2.5 rounded-full text-sm font-medium tracking-wide
             hover:bg-forest hover:-translate-y-0.5 hover:shadow-forest transition-all cursor-pointer border-none">
            Sign In
        </button>

        <!-- Mobile Menu Toggle -->
        <button @click="mobileMenu = !mobileMenu" class="lg:hidden text-teal p-2 focus:outline-none">
            <template x-if="!mobileMenu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </template>
            <template x-if="mobileMenu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </template>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenu"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         @click.away="mobileMenu = false"
         class="absolute top-20 left-0 right-0 bg-cream shadow-xl lg:hidden flex flex-col p-6 border-b border-teal/10">
        <a href="#trips" @click="mobileMenu = false" class="py-3 text-teal font-medium border-b border-teal/5">Trips</a>
        <a href="#services" @click="mobileMenu = false" class="py-3 text-teal font-medium border-b border-teal/5">Services</a>
        <a href="#stories" @click="mobileMenu = false" class="py-3 text-teal font-medium border-b border-teal/5">Stories</a>
        <a href="#about" @click="mobileMenu = false" class="py-3 text-teal font-medium border-b border-teal/5">About</a>
        <a href="#contact" @click="mobileMenu = false" class="py-3 text-teal font-medium border-b border-teal/5">Contact</a>
        <button @click="loginOpen=true; authTab='login'; mobileMenu = false" class="mt-4 bg-teal text-cream py-3 rounded-xl font-bold">Sign In</button>
    </div>
</nav>
