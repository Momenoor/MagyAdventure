<!-- ══════════════════════════════════ CART SIDEBAR -->
<div x-show="cartOpen" @click="cartOpen=false" x-cloak
     class="fixed inset-0 bg-forest/45 backdrop-blur-sm z-[140] cursor-pointer"></div>

<div :class="{'open': cartOpen}"
     class="cart-sidebar fixed top-0 right-0 w-[380px] max-w-full h-screen bg-cream z-[150] flex flex-col shadow-modal">
    <!-- Header -->
    <div class="flex items-center justify-between px-7 py-5 border-b border-teal/10">
        <div class="font-display font-bold text-teal text-2xl">Your Cart</div>
        <button @click="cartOpen=false"
                class="w-9 h-9 rounded-full hover:bg-teal/8 flex items-center justify-center text-teal-light text-lg transition-colors border-none bg-transparent cursor-pointer">
            ✕
        </button>
    </div>

    <!-- Items -->
    <div class="flex-1 overflow-y-auto px-7 py-4">
        <template x-if="cartItems.length===0">
            <div class="text-center py-12">
                <div class="text-5xl mb-4 opacity-35">🏕️</div>
                <div class="text-teal-light text-sm font-light">No adventures booked yet.<br/>Find your next trip below!
                </div>
                <a href="#trips" @click="cartOpen=false"
                   class="inline-flex items-center gap-1.5 mt-6 bg-amber text-forest px-5 py-2.5 rounded-full text-sm font-semibold shadow-amber hover:bg-amber-bright transition-all no-underline">
                    Browse Events →
                </a>
            </div>
        </template>

        <template x-for="item in cartItems" :key="item.id">
            <div class="flex gap-3 py-4 border-b border-teal/8 items-start">
                <div class="w-14 h-14 rounded-2xl bg-teal flex items-center justify-center text-2xl flex-shrink-0"
                     x-text="item.icon"></div>
                <div class="flex-1">
                    <div class="font-display font-bold text-teal text-base leading-snug" x-text="item.name"></div>
                    <div class="text-teal-light text-xs mt-0.5" x-text="item.date"></div>
                    <div class="font-bebas text-xl text-amber tracking-wider mt-1" x-text="'AED '+item.price"></div>
                </div>
                <button @click="removeItem(item.id)"
                        class="text-teal/30 hover:text-red-500 transition-colors text-base border-none bg-transparent cursor-pointer">
                    ✕
                </button>
            </div>
        </template>
    </div>

    <!-- Footer -->
    <div x-show="cartItems.length>0" class="px-7 py-5 border-t border-teal/10">
        <div class="flex items-center justify-between mb-4">
            <span class="text-teal-light text-sm">Total</span>
            <span class="font-bebas text-3xl text-teal tracking-wider" x-text="'AED '+cartTotal"></span>
        </div>
        <button
            class="w-full bg-teal text-cream py-4 rounded-2xl font-bold text-base tracking-wide hover:bg-forest transition-colors border-none cursor-pointer font-body">
            Proceed to Checkout →
        </button>
    </div>
</div>
