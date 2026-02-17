@extends('layouts.app')
@section('title', 'The Experience')
@section('content')

<section class="pt-32 pb-16 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto text-center">
        <span class="text-xs font-display font-bold uppercase tracking-widest text-neon-lime">The Experience</span>
        <h1 class="font-display font-extrabold text-5xl md:text-6xl mt-3 mb-4">What to expect</h1>
        <p class="text-ink-400 text-lg max-w-xl mx-auto">First time? Here's the journey from door to dance floor. Regulars? You already know.</p>
    </div>
</section>

{{-- Venue Journey --}}
<section class="py-12 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-24">
        @foreach([
            ['01', 'Arrive & Check In', 'Step through the neon-lit entrance into the atrium bar. Check in at the host stand, grab your first drink, and get your lane or board assignment. Your host briefs you on the games and gets your group set up.', 'https://images.unsplash.com/photo-1572116469696-31de0f17cc34?w=800&q=80', 'neon-lime'],
            ['02', 'Choose Your Game', 'Eight boutique bowling lanes with automated scoring and LED effects. Twelve augmented darts boards with 20+ game modes. Plus shuffleboard, beer pong, foosball, and our rotating game vault. Play one, play them all.', 'https://images.unsplash.com/photo-1553306126-9b5a5e719458?w=800&q=80', 'neon-cyan'],
            ['03', 'Eat & Drink', 'Order from your lane via QR code or flag down your server. Our kitchen runs all night — smashed burgers, loaded tacos, sharing platters, and late-night bites. The cocktail menu changes seasonally, and the craft beer wall pours 18 taps.', 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?w=800&q=80', 'neon-pink'],
            ['04', 'Stay Late', 'After 10 PM, the lights drop, the DJ booth opens, and StrikePoint becomes a late-night destination. Keep playing, keep dancing, keep the night going. Last orders at 1:30 AM on weekends.', 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=800&q=80', 'neon-lime'],
        ] as $i => [$num, $title, $desc, $img, $color])
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal">
                <div class="{{ $i % 2 === 1 ? 'lg:order-2' : '' }}">
                    <img src="{{ $img }}" alt="{{ $title }}" class="rounded-2xl w-full aspect-[4/3] object-cover">
                </div>
                <div class="{{ $i % 2 === 1 ? 'lg:order-1' : '' }}">
                    <span class="font-display font-extrabold text-6xl text-ink-800">{{ $num }}</span>
                    <h2 class="font-display font-bold text-3xl text-{{ $color }} -mt-4 mb-4">{{ $title }}</h2>
                    <p class="text-ink-300 leading-relaxed">{{ $desc }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Activities Detail --}}
<section class="py-24 px-6 lg:px-8 bg-ink-900/50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <h2 class="font-display font-bold text-4xl">Activities & Games</h2>
            <p class="text-ink-400 mt-3">Something for every skill level. Beginners welcome, pros challenged.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['Boutique Bowling', '8 lanes', 'Championship-grade lanes with dynamic LED lighting, custom ball weights from 6-16 lbs, and automated scoring with replay cam. League night every Wednesday.', 'neon-lime'],
                ['Augmented Darts', '12 boards', 'Projection-mapped dartboards with 20+ game modes — from classic 501 to zombie survival. Instant scoring, slow-mo replays, and group tournaments.', 'neon-cyan'],
                ['Shuffleboard', '4 tables', '12-foot regulation shuffleboard tables. Easy to learn, impossible to master. Tournament brackets available for groups of 8+.', 'neon-pink'],
                ['Beer Pong', '6 tables', 'LED-lit beer pong tables with house rules and tournament mode. Swap beer for cocktails or mocktails — no judgement.', 'neon-lime'],
                ['Arcade Vault', '15+ cabinets', 'Retro arcade cabinets, modern racing sims, VR booths, and air hockey tables. Tokens included with every booking.', 'neon-cyan'],
                ['Seasonal Specials', 'Rotating', 'Every quarter we introduce a new game or experience. Past hits: axe throwing, mini golf, karaoke pods, and curling.', 'neon-pink'],
            ] as [$name, $count, $desc, $color])
                <div class="bg-ink-900 border border-ink-800 rounded-xl p-6 hover:border-{{ $color }}/30 transition-colors reveal">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-display font-bold text-lg">{{ $name }}</h3>
                        <span class="text-xs font-display font-semibold text-{{ $color }} uppercase tracking-wider">{{ $count }}</span>
                    </div>
                    <p class="text-ink-400 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Practical Info --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <h2 class="font-display font-bold text-3xl text-center mb-12 reveal">Before you visit</h2>
        <div class="space-y-4">
            @foreach([
                ['Do I need to book?', 'Walk-ins are welcome but we can\'t guarantee availability, especially on Friday and Saturday evenings. Booking guarantees your lanes and boards for your full session.'],
                ['What\'s the age policy?', 'Under 18s welcome until 8 PM when accompanied by an adult. After 8 PM, StrikePoint is 18+ only. Valid ID required.'],
                ['What should I wear?', 'Whatever you\'re comfortable in. We provide bowling shoes (included in booking). No dress code — trainers, heels, whatever works.'],
                ['How long is a session?', 'Standard sessions are 90 minutes for bowling (1 lane) or 60 minutes for darts (1 board). You can add time at checkout or on the day if availability allows.'],
                ['Can I bring my own food/drink?', 'No outside food or drink, but our kitchen and bars are open throughout your session with table service available.'],
                ['Is there parking?', 'No dedicated parking. Nearest car park is NCP Shoreditch (5 min walk). We recommend the Overground — Shoreditch High Street is 2 minutes away.'],
            ] as $index => [$q, $a])
                <div class="bg-ink-900 border border-ink-800 rounded-xl reveal" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full text-left px-6 py-4 flex items-center justify-between">
                        <span class="font-display font-semibold text-sm">{{ $q }}</span>
                        <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 text-ink-500 transition-transform shrink-0 ml-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-collapse>
                        <div class="px-6 pb-4 text-sm text-ink-400 leading-relaxed">{{ $a }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 px-6 lg:px-8 bg-gradient-to-b from-ink-950 to-ink-900">
    <div class="max-w-3xl mx-auto text-center reveal">
        <h2 class="font-display font-extrabold text-4xl mb-4">Seen enough? <span class="gradient-text">Let's go.</span></h2>
        <p class="text-ink-400 mb-8">Book online in 60 seconds. Walk-ins welcome but booking guarantees your spot.</p>
        <a href="{{ route('booking') }}" class="booking-cta inline-flex items-center gap-3 px-10 py-4 bg-neon-lime text-ink-950 font-display font-bold rounded-full uppercase tracking-wider">Book Now</a>
    </div>
</section>

@endsection
