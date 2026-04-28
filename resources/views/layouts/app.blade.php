<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>{{ $siteSettings['site_title'] ?? 'Magy Adventures' }} — {{ $siteSettings['site_Slogan'] ?? 'Sport Is Life' }}</title>
    @if(isset($siteSettings['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $siteSettings['favicon']) }}">
    @endif

    <!-- Tailwind Play CDN with custom config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: {DEFAULT: '#f5e8d2', dark: '#e8d4b4', darker: '#d8c4a4'},
                        teal: {DEFAULT: '#2d4a4a', mid: '#3d6060', light: '#5a8080', lighter: '#7a9a9a'},
                        sage: {DEFAULT: '#6b9e8a', light: '#8cb4a0'},
                        amber: {DEFAULT: '#d4972a', bright: '#f0a828', dark: '#a87020'},
                        forest: {DEFAULT: '#1a2e2e', mid: '#243a3a'},
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                        bebas: ['"Bebas Neue"', 'cursive'],
                        body: ['"DM Sans"', 'sans-serif'],
                    },
                    backgroundImage: {
                        'noise': "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3CfeColorMatrix type='saturate' values='0'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)' opacity='0.05'/%3E%3C/svg%3E\")",
                        'diagonal': "repeating-linear-gradient(-45deg, transparent, transparent 40px, rgba(212,151,42,0.15) 40px, rgba(212,151,42,0.15) 41px)",
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.8s ease both',
                        'fade-up-d1': 'fadeUp 0.9s 0.1s ease both',
                        'fade-up-d2': 'fadeUp 0.9s 0.2s ease both',
                        'fade-up-d3': 'fadeUp 0.9s 0.3s ease both',
                        'fade-up-d4': 'fadeUp 0.9s 0.4s ease both',
                        'pulse-dot': 'pulseDot 2s infinite',
                        'scroll-line': 'scrollLine 2s infinite',
                        'wave': 'wave 10s linear infinite',
                    },
                    keyframes: {
                        fadeUp: {
                            from: {opacity: '0', transform: 'translateY(28px)'},
                            to: {opacity: '1', transform: 'translateY(0)'}
                        },
                        pulseDot: {
                            '0%,100%': {opacity: '1', transform: 'scale(1)'},
                            '50%': {opacity: '0.4', transform: 'scale(1.4)'}
                        },
                        scrollLine: {
                            '0%': {opacity: '0', transform: 'scaleY(0) translateY(-10px)'},
                            '50%': {opacity: '1', transform: 'scaleY(1) translateY(0)'},
                            '100%': {opacity: '0', transform: 'scaleY(1) translateY(10px)'}
                        },
                        wave: {'0%': {transform: 'translateX(-100%)'}, '100%': {transform: 'translateX(100%)'},},
                    },
                    boxShadow: {
                        'amber': '0 6px 24px rgba(212,151,42,0.35)',
                        'amber-lg': '0 10px 40px rgba(212,151,42,0.45)',
                        'forest': '0 6px 24px rgba(26,46,46,0.3)',
                        'card': '0 20px 60px rgba(0,0,0,0.18)',
                        'card-lg': '0 30px 90px rgba(0,0,0,0.24)',
                        'modal': '0 40px 100px rgba(0,0,0,0.4)',
                    },
                    borderRadius: {'2xl': '1rem', '3xl': '1.5rem', '4xl': '2rem'},
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&family=Bebas+Neue&display=swap" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.3/cdn.min.js" defer></script>

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    @stack('styles')
</head>

<body class="bg-cream text-teal overflow-x-hidden" x-data="welcomeData">
    @include('partials.home.navbar')
    @include('partials.home.announcements')
    @yield('content')

    <script src="{{ asset('js/home.js') }}"></script>
    @stack('scripts')
</body>
</html>
