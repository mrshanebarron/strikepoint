<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'StrikePoint — London\'s Premier Competitive Socialising Venue. Bowling, darts, games, craft cocktails.')">
    <title>@yield('title', 'StrikePoint') — London's Premier Competitive Socialising Venue</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Inter:ital,opsz,wght@0,14..32,300..700;1,14..32,300..700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Syne', 'system-ui', 'sans-serif'],
                        body: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        ink: {
                            50: '#f5f5f6',
                            100: '#e6e6e8',
                            200: '#d0d0d3',
                            300: '#aeaeb4',
                            400: '#85858e',
                            500: '#6a6a73',
                            600: '#5a5a62',
                            700: '#4d4d53',
                            800: '#434348',
                            900: '#27272a',
                            950: '#111113',
                        },
                        neon: {
                            lime: '#c8ff00',
                            cyan: '#00f0ff',
                            pink: '#ff3d8a',
                        },
                        warm: {
                            50: '#fdf8f0',
                            100: '#f9eddb',
                            200: '#f2d9b6',
                            300: '#e9be87',
                            400: '#e0a05e',
                            500: '#d8863e',
                        },
                    },
                },
            },
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        ::selection { background: #c8ff00; color: #111113; }
        .reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .gradient-text { background: linear-gradient(135deg, #c8ff00, #00f0ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .glow-lime { box-shadow: 0 0 20px rgba(200, 255, 0, 0.15); }
        .glow-cyan { box-shadow: 0 0 20px rgba(0, 240, 255, 0.15); }
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; bottom: -4px; left: 0; width: 0; height: 2px; background: #c8ff00; transition: width 0.3s ease; }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .booking-cta { transition: all 0.3s ease; }
        .booking-cta:hover { box-shadow: 0 0 30px rgba(200, 255, 0, 0.3); transform: translateY(-1px); }
    </style>
</head>
<body class="bg-ink-950 text-white font-body antialiased">

    {{-- Navigation --}}
    <nav x-data="{ open: false, scrolled: false }"
         x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)"
         :class="scrolled ? 'bg-ink-950/95 backdrop-blur-md shadow-lg shadow-black/20' : 'bg-transparent'"
         class="fixed top-0 inset-x-0 z-50 transition-all duration-500">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 bg-neon-lime rounded-lg flex items-center justify-center rotate-[-3deg]">
                        <svg class="w-5 h-5 text-ink-950" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                        </svg>
                    </div>
                    <span class="font-display font-bold text-xl tracking-tight">Strike<span class="text-neon-lime">Point</span></span>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden lg:flex items-center gap-8">
                    <a href="{{ route('experience') }}" class="nav-link text-sm font-medium {{ request()->routeIs('experience') ? 'text-neon-lime active' : 'text-ink-300 hover:text-white' }}">The Experience</a>
                    <a href="{{ route('menu') }}" class="nav-link text-sm font-medium {{ request()->routeIs('menu') ? 'text-neon-lime active' : 'text-ink-300 hover:text-white' }}">Food & Drink</a>
                    <a href="{{ route('events') }}" class="nav-link text-sm font-medium {{ request()->routeIs('events') ? 'text-neon-lime active' : 'text-ink-300 hover:text-white' }}">Events</a>
                    <a href="{{ route('contact') }}" class="nav-link text-sm font-medium {{ request()->routeIs('contact') ? 'text-neon-lime active' : 'text-ink-300 hover:text-white' }}">Find Us</a>
                </div>

                {{-- CTA --}}
                <div class="hidden lg:block">
                    <a href="{{ route('booking') }}" class="booking-cta inline-flex items-center gap-2 px-6 py-2.5 bg-neon-lime text-ink-950 text-sm font-display font-bold rounded-full uppercase tracking-wider">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                        Book Now
                    </a>
                </div>

                {{-- Mobile toggle --}}
                <button @click="open = !open" class="lg:hidden text-white">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Mobile menu --}}
            <div x-show="open" x-cloak x-transition class="lg:hidden pb-6 border-t border-ink-800">
                <div class="flex flex-col gap-3 pt-4">
                    <a href="{{ route('experience') }}" class="text-sm font-medium text-ink-300 py-2">The Experience</a>
                    <a href="{{ route('menu') }}" class="text-sm font-medium text-ink-300 py-2">Food & Drink</a>
                    <a href="{{ route('events') }}" class="text-sm font-medium text-ink-300 py-2">Events</a>
                    <a href="{{ route('contact') }}" class="text-sm font-medium text-ink-300 py-2">Find Us</a>
                    <a href="{{ route('booking') }}" class="mt-2 px-6 py-3 bg-neon-lime text-ink-950 text-sm font-display font-bold rounded-full text-center uppercase tracking-wider">Book Now</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Sticky mobile Book Now --}}
    <div class="fixed bottom-0 inset-x-0 z-40 lg:hidden p-4 bg-gradient-to-t from-ink-950 via-ink-950/95 to-transparent pointer-events-none">
        <a href="{{ route('booking') }}" class="pointer-events-auto block w-full py-3.5 bg-neon-lime text-ink-950 text-sm font-display font-bold rounded-full text-center uppercase tracking-wider booking-cta">Book Your Session</a>
    </div>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-ink-950 border-t border-ink-800">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <div>
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-8 h-8 bg-neon-lime rounded-lg flex items-center justify-center rotate-[-3deg]">
                            <svg class="w-4 h-4 text-ink-950" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                        </div>
                        <span class="font-display font-bold text-lg">Strike<span class="text-neon-lime">Point</span></span>
                    </div>
                    <p class="text-sm text-ink-400 leading-relaxed">London's premier competitive socialising venue. Bowl, dart, game, eat, drink — all under one roof.</p>
                </div>
                <div>
                    <h4 class="text-xs font-display font-bold uppercase tracking-widest text-neon-lime mb-4">Explore</h4>
                    <ul class="space-y-2 text-sm text-ink-400">
                        <li><a href="{{ route('experience') }}" class="hover:text-white transition-colors">The Experience</a></li>
                        <li><a href="{{ route('menu') }}" class="hover:text-white transition-colors">Food & Drink</a></li>
                        <li><a href="{{ route('events') }}" class="hover:text-white transition-colors">Events & Corporate</a></li>
                        <li><a href="{{ route('booking') }}" class="hover:text-white transition-colors">Book a Session</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-display font-bold uppercase tracking-widest text-neon-lime mb-4">Visit</h4>
                    <ul class="space-y-2 text-sm text-ink-400">
                        <li>Unit 7, The Viaduct</li>
                        <li>Shoreditch, London E1 6PJ</li>
                        <li class="pt-1"><a href="tel:+442079461234" class="hover:text-white transition-colors">020 7946 1234</a></li>
                        <li><a href="mailto:hello@strikepoint.co.uk" class="hover:text-white transition-colors">hello@strikepoint.co.uk</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-display font-bold uppercase tracking-widest text-neon-lime mb-4">Opening Hours</h4>
                    <ul class="space-y-2 text-sm text-ink-400">
                        <li class="flex justify-between"><span>Mon–Thu</span><span class="text-white">4 PM – 12 AM</span></li>
                        <li class="flex justify-between"><span>Friday</span><span class="text-white">12 PM – 2 AM</span></li>
                        <li class="flex justify-between"><span>Saturday</span><span class="text-white">11 AM – 2 AM</span></li>
                        <li class="flex justify-between"><span>Sunday</span><span class="text-white">11 AM – 11 PM</span></li>
                    </ul>
                    <div class="flex gap-3 mt-5">
                        <a href="#" class="w-9 h-9 bg-ink-800 rounded-full flex items-center justify-center hover:bg-neon-lime hover:text-ink-950 transition-all text-ink-400">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 bg-ink-800 rounded-full flex items-center justify-center hover:bg-neon-lime hover:text-ink-950 transition-all text-ink-400">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.11V9a6.33 6.33 0 00-.79-.05A6.34 6.34 0 003.15 15.3a6.34 6.34 0 0010.86 4.43A6.3 6.3 0 0015.82 15V8.5a8.19 8.19 0 004.77 1.53V6.69h-1z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-ink-800 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-ink-500">
                <p>&copy; {{ date('Y') }} StrikePoint London. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-ink-300 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-ink-300 transition-colors">Terms</a>
                    <a href="#" class="hover:text-ink-300 transition-colors">Accessibility</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('visible'); observer.unobserve(entry.target); } });
            }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        });
    </script>
    @stack('scripts')
</body>
</html>
