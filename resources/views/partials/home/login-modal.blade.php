<!-- ══════════════════════════════════ LOGIN MODAL -->
<div x-show="loginOpen" @click.self="loginOpen=false" x-cloak
     class="fixed inset-0 bg-forest/70 backdrop-blur-lg z-[200] flex items-center justify-center p-5">
    <div class="bg-cream rounded-4xl w-full max-w-md p-10 relative shadow-modal">
        <button @click="loginOpen=false"
                class="absolute top-5 right-5 w-9 h-9 rounded-full hover:bg-teal/8 flex items-center justify-center text-teal-light text-lg transition-colors border-none bg-transparent cursor-pointer">
            ✕
        </button>

        <div class="font-display font-black text-teal text-3xl"
             x-text="authTab==='login' ? 'Welcome Back' : 'Join the Tribe'"></div>
        <div class="text-teal-light text-sm mt-1 mb-6"
             x-text="authTab==='login' ? 'Sign in to manage your adventures.' : 'Create an account to start exploring.'"></div>

        <!-- Tabs -->
        <div class="flex border-b border-teal/10 mb-7">
            <button @click="authTab='login'"
                    :class="authTab==='login' ? 'text-teal border-amber font-bold' : 'text-teal-light border-transparent'"
                    class="modal-tab flex-1 py-2.5 text-sm border-b-2 -mb-px bg-transparent cursor-pointer font-body">
                Sign In
            </button>
            <button @click="authTab='register'"
                    :class="authTab==='register' ? 'text-teal border-amber font-bold' : 'text-teal-light border-transparent'"
                    class="modal-tab flex-1 py-2.5 text-sm border-b-2 -mb-px bg-transparent cursor-pointer font-body">
                Create Account
            </button>
        </div>

        <!-- Login form -->
        <div x-show="authTab==='login'">
            <div class="mb-4">
                <label class="block text-xs font-semibold uppercase tracking-wider text-teal mb-1.5">Email</label>
                <input type="email" placeholder="you@email.com"
                       class="form-input w-full bg-teal/5 border border-teal/15 rounded-xl px-4 py-3 text-sm text-teal font-body transition-all"/>
            </div>
            <div class="mb-5">
                <label class="block text-xs font-semibold uppercase tracking-wider text-teal mb-1.5">Password</label>
                <input type="password" placeholder="••••••••"
                       class="form-input w-full bg-teal/5 border border-teal/15 rounded-xl px-4 py-3 text-sm text-teal font-body transition-all"/>
            </div>
            <button
                class="w-full bg-amber text-forest py-3.5 rounded-2xl font-bold text-base hover:bg-amber-bright transition-colors border-none cursor-pointer font-body">
                Sign In →
            </button>
            <div class="relative text-center text-xs text-teal-light my-4">
                <span class="relative z-10 bg-cream px-3">or continue with</span>
                <div class="absolute top-1/2 left-0 right-0 h-px bg-teal/12 -translate-y-1/2"></div>
            </div>
            <button
                class="w-full border border-teal/18 text-teal py-3.5 rounded-2xl font-medium text-sm hover:bg-teal/5 transition-colors border-solid cursor-pointer font-body bg-transparent">
                🌐 Continue with Google
            </button>
        </div>

        <!-- Register form -->
        <div x-show="authTab==='register'">
            <div class="mb-4">
                <label class="block text-xs font-semibold uppercase tracking-wider text-teal mb-1.5">Full Name</label>
                <input type="text" placeholder="Your name"
                       class="form-input w-full bg-teal/5 border border-teal/15 rounded-xl px-4 py-3 text-sm text-teal font-body transition-all"/>
            </div>
            <div class="mb-4">
                <label class="block text-xs font-semibold uppercase tracking-wider text-teal mb-1.5">Email</label>
                <input type="email" placeholder="you@email.com"
                       class="form-input w-full bg-teal/5 border border-teal/15 rounded-xl px-4 py-3 text-sm text-teal font-body transition-all"/>
            </div>
            <div class="mb-5">
                <label class="block text-xs font-semibold uppercase tracking-wider text-teal mb-1.5">Password</label>
                <input type="password" placeholder="Create a password"
                       class="form-input w-full bg-teal/5 border border-teal/15 rounded-xl px-4 py-3 text-sm text-teal font-body transition-all"/>
            </div>
            <button
                class="w-full bg-amber text-forest py-3.5 rounded-2xl font-bold text-base hover:bg-amber-bright transition-colors border-none cursor-pointer font-body">
                Create Account →
            </button>
            <div class="relative text-center text-xs text-teal-light my-4">
                <span class="relative z-10 bg-cream px-3">or</span>
                <div class="absolute top-1/2 left-0 right-0 h-px bg-teal/12 -translate-y-1/2"></div>
            </div>
            <button
                class="w-full border border-teal/18 text-teal py-3.5 rounded-2xl font-medium text-sm hover:bg-teal/5 transition-colors border-solid cursor-pointer font-body bg-transparent">
                🌐 Sign up with Google
            </button>
        </div>
    </div>
</div>
