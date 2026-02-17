@extends('layouts.app')
@section('title', 'StrikePoint')
@section('content')

{{-- Hero --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1545334750-0a0a71e42b1b?w=1920&q=80" alt="Bowling lanes with neon lighting" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-ink-950/70 via-ink-950/50 to-ink-950"></div>
    </div>
    <div class="relative z-10 text-center px-6 max-w-4xl mx-auto">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-ink-900/60 backdrop-blur-sm border border-ink-700/50 rounded-full text-xs font-medium text-neon-lime uppercase tracking-widest mb-8 reveal">
            <span class="w-2 h-2 bg-neon-lime rounded-full animate-pulse"></span>
            Now Open — Shoreditch, London
        </div>
        <h1 class="font-display font-extrabold text-5xl md:text-7xl lg:text-8xl leading-[0.9] tracking-tight mb-6 reveal" style="transition-delay: 100ms">
            Play Hard.<br>
            <span class="gradient-text">Eat Well.</span><br>
            Drink Better.
        </h1>
        <p class="text-lg md:text-xl text-ink-300 max-w-lg mx-auto mb-10 reveal" style="transition-delay: 200ms">London's new competitive socialising venue. Bowling, darts, games, craft cocktails, and street food — all under one spectacular roof.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center reveal" style="transition-delay: 300ms">
            <a href="{{ route('booking') }}" class="booking-cta px-8 py-4 bg-neon-lime text-ink-950 font-display font-bold rounded-full uppercase tracking-wider">Book Your Session</a>
            <a href="{{ route('experience') }}" class="px-8 py-4 bg-ink-800/50 backdrop-blur-sm text-white font-display font-semibold rounded-full border border-ink-700/50 hover:bg-ink-700/50 transition-all uppercase tracking-wider">Explore the Venue</a>
        </div>
    </div>
    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <svg class="w-5 h-5 text-ink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
    </div>
</section>

{{-- Experience Overview --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="text-xs font-display font-bold uppercase tracking-widest text-neon-lime">The Experience</span>
            <h2 class="font-display font-bold text-4xl md:text-5xl mt-3">More than a night out</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['Boutique Bowling', '8 championship lanes with LED scoring, custom ball weights, and competitive league modes. Not your average lanes.', 'https://images.unsplash.com/photo-1553306126-9b5a5e719458?w=600&q=80', 'neon-lime'],
                ['Social Darts', '12 augmented darts boards with interactive games, instant replays, and group tournaments. Beginners to pros.', 'https://images.unsplash.com/photo-1636572481773-6a63ae48e5a7?w=600&q=80', 'neon-cyan'],
                ['The Game Vault', 'Shuffleboard, beer pong, foosball, arcade cabinets, and rotating seasonal games. Something for everyone.', 'https://images.unsplash.com/photo-1511882150382-421056c89033?w=600&q=80', 'neon-pink'],
            ] as [$title, $desc, $img, $color])
                <div class="group relative rounded-2xl overflow-hidden aspect-[3/4] reveal">
                    <img src="{{ $img }}" alt="{{ $title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 md:p-8">
                        <h3 class="font-display font-bold text-2xl mb-2 text-{{ $color }}">{{ $title }}</h3>
                        <p class="text-ink-300 text-sm leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-10 reveal">
            <a href="{{ route('experience') }}" class="inline-flex items-center gap-2 text-sm font-display font-semibold text-neon-lime hover:text-white transition-colors uppercase tracking-wider">
                See the full experience <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- Food & Drink Teaser --}}
<section class="py-24 px-6 lg:px-8 bg-ink-900/50">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <span class="text-xs font-display font-bold uppercase tracking-widest text-neon-cyan">Food & Drink</span>
                <h2 class="font-display font-bold text-4xl md:text-5xl mt-3 mb-6">Fuel the competition</h2>
                <p class="text-ink-300 leading-relaxed mb-6">Our kitchen serves elevated street food designed for sharing — loaded tacos, smashed burgers, crispy wings, and seasonal plates. Pair with craft cocktails built around house-made syrups and local spirits.</p>
                <div class="grid grid-cols-2 gap-4 mb-8">
                    @foreach(['Signature Cocktails', 'Craft Beer Wall', 'Sharing Platters', 'Late-Night Menu'] as $item)
                        <div class="flex items-center gap-2 text-sm text-ink-200">
                            <span class="w-1.5 h-1.5 bg-neon-cyan rounded-full"></span>
                            {{ $item }}
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 text-sm font-display font-semibold text-neon-cyan hover:text-white transition-colors uppercase tracking-wider">
                    View full menu <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            <div class="grid grid-cols-2 gap-4 reveal" style="transition-delay: 150ms">
                <img src="https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=400&q=80" alt="Craft cocktail" class="rounded-xl w-full aspect-square object-cover">
                <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80" alt="Gourmet burger" class="rounded-xl w-full aspect-square object-cover mt-8">
            </div>
        </div>
    </div>
</section>

{{-- Events Teaser --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1 reveal">
                <img src="https://images.unsplash.com/photo-1527529482837-4698179dc6ce?w=800&q=80" alt="Group event celebration" class="rounded-2xl w-full aspect-[4/3] object-cover">
            </div>
            <div class="order-1 lg:order-2 reveal" style="transition-delay: 150ms">
                <span class="text-xs font-display font-bold uppercase tracking-widest text-neon-pink">Events & Corporate</span>
                <h2 class="font-display font-bold text-4xl md:text-5xl mt-3 mb-6">Birthdays to board meetings</h2>
                <p class="text-ink-300 leading-relaxed mb-6">From birthday blowouts to corporate team-building, StrikePoint transforms any occasion. Private hire available for groups of 10 to 300. Custom packages, dedicated hosts, and catering included.</p>
                <div class="space-y-3 mb-8">
                    @foreach([
                        ['Birthday Packages', 'Dedicated lanes + food platters + cocktail pitchers + birthday extras'],
                        ['Corporate Events', 'Team-building activities + meeting space + AV setup + bespoke menus'],
                        ['Private Hire', 'Exclusive venue access for up to 300 guests'],
                    ] as [$label, $detail])
                        <div class="bg-ink-900/50 border border-ink-800 rounded-lg p-4">
                            <h4 class="font-display font-semibold text-sm text-white">{{ $label }}</h4>
                            <p class="text-xs text-ink-400 mt-1">{{ $detail }}</p>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('events') }}" class="inline-flex items-center gap-2 text-sm font-display font-semibold text-neon-pink hover:text-white transition-colors uppercase tracking-wider">
                    Plan your event <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Stats / Social Proof --}}
<section class="py-16 px-6 lg:px-8 border-y border-ink-800">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            @foreach([
                ['8', 'Bowling Lanes'],
                ['12', 'Darts Boards'],
                ['15+', 'Cocktails'],
                ['300', 'Max Capacity'],
            ] as [$num, $label])
                <div class="reveal">
                    <div class="font-display font-extrabold text-4xl md:text-5xl gradient-text">{{ $num }}</div>
                    <div class="text-xs font-display uppercase tracking-widest text-ink-400 mt-1">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Newsletter + Location --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <div class="reveal">
                <span class="text-xs font-display font-bold uppercase tracking-widest text-neon-lime">Stay Connected</span>
                <h2 class="font-display font-bold text-3xl mt-3 mb-4">Get the inside line</h2>
                <p class="text-ink-400 text-sm mb-6">Early access to events, exclusive offers, and first dibs on new experiences. No spam — just the good stuff.</p>
                <form class="flex gap-3">
                    <input type="email" placeholder="your@email.com" class="flex-1 px-4 py-3 bg-ink-900 border border-ink-700 rounded-full text-sm text-white placeholder:text-ink-500 focus:outline-none focus:border-neon-lime">
                    <button type="button" class="px-6 py-3 bg-neon-lime text-ink-950 font-display font-bold text-sm rounded-full uppercase tracking-wider hover:bg-neon-cyan transition-colors">Subscribe</button>
                </form>
            </div>
            <div class="reveal" style="transition-delay: 150ms">
                <span class="text-xs font-display font-bold uppercase tracking-widest text-neon-lime">Find Us</span>
                <h2 class="font-display font-bold text-3xl mt-3 mb-4">Shoreditch, London</h2>
                <div class="space-y-2 text-sm text-ink-400 mb-4">
                    <p>Unit 7, The Viaduct, Shoreditch, London E1 6PJ</p>
                    <p>2 min walk from Shoreditch High Street station</p>
                </div>
                <div class="rounded-xl overflow-hidden aspect-[2/1] bg-ink-900 border border-ink-800">
                    <img src="https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&q=80" alt="Shoreditch London" class="w-full h-full object-cover opacity-60">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Final CTA --}}
<section class="py-24 px-6 lg:px-8 bg-gradient-to-b from-ink-950 to-ink-900">
    <div class="max-w-3xl mx-auto text-center reveal">
        <h2 class="font-display font-extrabold text-4xl md:text-6xl mb-4">Ready to <span class="gradient-text">play?</span></h2>
        <p class="text-ink-400 text-lg mb-8">Walk-ins welcome, but booking guarantees your lanes and boards.</p>
        <a href="{{ route('booking') }}" class="booking-cta inline-flex items-center gap-3 px-10 py-4 bg-neon-lime text-ink-950 font-display font-bold text-lg rounded-full uppercase tracking-wider">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
            Book Now
        </a>
    </div>
</section>

@endsection
