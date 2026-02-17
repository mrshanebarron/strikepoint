@extends('layouts.app')
@section('title', 'Events & Corporate')
@section('content')

<section class="relative pt-32 pb-20 px-6 lg:px-8 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1527529482837-4698179dc6ce?w=1920&q=80" alt="Party celebration" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-ink-950/80 via-ink-950/70 to-ink-950"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto">
        <span class="text-xs font-display font-bold uppercase tracking-widest text-neon-pink">Events & Corporate</span>
        <h1 class="font-display font-extrabold text-5xl md:text-6xl mt-3 mb-4">Make it <span class="text-neon-pink">unforgettable</span></h1>
        <p class="text-ink-300 text-lg max-w-xl">From birthday blowouts to corporate team days, we'll build a package around exactly what you need.</p>
    </div>
</section>

{{-- Event Types --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach([
                ['Birthday Packages', 'neon-pink', 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&q=80', [
                    'Dedicated lanes & darts boards',
                    'Food sharing platters for the group',
                    'Cocktail pitchers or prosecco towers',
                    'Birthday banner & table decoration',
                    'Dedicated party host',
                ], 'From £45pp (min 10 guests)'],
                ['Corporate Team Building', 'neon-cyan', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&q=80', [
                    'Competitive tournaments with leaderboards',
                    'Meeting room access (20 pax)',
                    'AV setup for presentations',
                    'Bespoke catering menus',
                    'Invoice & VAT billing',
                ], 'From £55pp (min 15 guests)'],
                ['Private Hire', 'neon-lime', 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600&q=80', [
                    'Exclusive venue access (up to 300)',
                    'All activities included',
                    'DJ & sound system',
                    'Custom branding & signage',
                    'Full bar & catering options',
                ], 'From £3,500 (venue hire)'],
                ['Celebrations', 'warm-500', 'https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?w=600&q=80', [
                    'Hen & stag parties',
                    'Engagement celebrations',
                    'Graduation parties',
                    'Retirement events',
                    'Custom themed packages',
                ], 'From £40pp (min 10 guests)'],
            ] as [$title, $color, $img, $features, $price])
                <div class="group relative rounded-2xl overflow-hidden reveal">
                    <img src="{{ $img }}" alt="{{ $title }}" class="w-full aspect-[3/2] object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 md:p-8">
                        <h3 class="font-display font-bold text-2xl text-{{ $color }} mb-3">{{ $title }}</h3>
                        <ul class="space-y-1.5 mb-4">
                            @foreach($features as $f)
                                <li class="flex items-center gap-2 text-sm text-ink-300">
                                    <span class="w-1 h-1 bg-{{ $color }} rounded-full shrink-0"></span>
                                    {{ $f }}
                                </li>
                            @endforeach
                        </ul>
                        <span class="text-xs font-display font-bold uppercase tracking-wider text-ink-400">{{ $price }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Capacity & Gallery --}}
<section class="py-20 px-6 lg:px-8 bg-ink-900/50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12 reveal">
            <h2 class="font-display font-bold text-3xl">Venue Capacity</h2>
            <p class="text-ink-400 mt-2">Flexible spaces that adapt to your group size.</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
            @foreach([
                ['Full Venue', '300 guests', 'Standing reception'],
                ['Bowling Wing', '80 guests', '8 lanes + lounge'],
                ['Darts Zone', '60 guests', '12 boards + bar'],
                ['Meeting Room', '20 guests', 'AV + whiteboard'],
            ] as [$area, $cap, $note])
                <div class="bg-ink-900 border border-ink-800 rounded-xl p-5 text-center reveal">
                    <div class="font-display font-extrabold text-2xl gradient-text">{{ $cap }}</div>
                    <div class="font-display font-semibold text-sm text-white mt-1">{{ $area }}</div>
                    <div class="text-xs text-ink-500 mt-1">{{ $note }}</div>
                </div>
            @endforeach
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 reveal">
            @foreach([
                'https://images.unsplash.com/photo-1545334750-0a0a71e42b1b?w=400&q=80',
                'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?w=400&q=80',
                'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=400&q=80',
                'https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=400&q=80',
            ] as $img)
                <img src="{{ $img }}" alt="Venue gallery" class="rounded-xl w-full aspect-square object-cover">
            @endforeach
        </div>
    </div>
</section>

{{-- Event Enquiry --}}
<section class="py-24 px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-10 reveal">
            <h2 class="font-display font-bold text-3xl">Enquire now</h2>
            <p class="text-ink-400 mt-2">Tell us about your event and we'll come back with a custom proposal within 24 hours.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-neon-pink/10 border border-neon-pink/30 rounded-xl text-neon-pink text-sm text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('events.store') }}" method="POST" class="bg-ink-900 border border-ink-800 rounded-2xl p-8 space-y-6 reveal">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white focus:outline-none focus:border-neon-pink">
                </div>
                <div>
                    <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Email *</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white focus:outline-none focus:border-neon-pink">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Event Type *</label>
                    <select name="event_type" required class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white focus:outline-none focus:border-neon-pink">
                        <option value="">Select</option>
                        <option value="birthday">Birthday</option>
                        <option value="corporate">Corporate</option>
                        <option value="private-hire">Private Hire</option>
                        <option value="celebration">Celebration</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Guests *</label>
                    <input type="number" name="guests" required min="10" max="500" placeholder="10–500" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-pink">
                </div>
                <div>
                    <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Preferred Date</label>
                    <input type="date" name="preferred_date" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white focus:outline-none focus:border-neon-pink">
                </div>
            </div>
            <div>
                <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Tell us about your event</label>
                <textarea name="message" rows="4" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-pink resize-none" placeholder="What's the occasion? Any special requirements?"></textarea>
            </div>
            <button type="submit" class="w-full py-4 bg-neon-pink text-white font-display font-bold rounded-full uppercase tracking-wider hover:shadow-[0_0_30px_rgba(255,61,138,0.3)] transition-shadow">Send Enquiry</button>
        </form>
    </div>
</section>

@endsection
