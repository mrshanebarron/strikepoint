@extends('layouts.app')
@section('title', 'Food & Drink')
@section('content')

<section class="relative pt-32 pb-20 px-6 lg:px-8 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?w=1920&q=80" alt="Craft cocktails" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-ink-950/80 via-ink-950/70 to-ink-950"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto">
        <span class="text-xs font-display font-bold uppercase tracking-widest text-neon-cyan">Food & Drink</span>
        <h1 class="font-display font-extrabold text-5xl md:text-6xl mt-3 mb-4">Fuel the <span class="text-neon-cyan">competition</span></h1>
        <p class="text-ink-300 text-lg max-w-xl">Elevated street food, craft cocktails, and 18 taps of beer. Order from your lane or pull up to the bar.</p>
    </div>
</section>

{{-- Menu Categories --}}
<section class="py-24 px-6 lg:px-8" x-data="{ category: 'food' }">
    <div class="max-w-5xl mx-auto">
        {{-- Category Tabs --}}
        <div class="flex justify-center gap-2 mb-12 reveal">
            <button @click="category = 'food'" :class="category === 'food' ? 'bg-neon-lime text-ink-950' : 'bg-ink-900 text-ink-400 hover:text-white'" class="px-6 py-2.5 font-display font-bold text-sm rounded-full uppercase tracking-wider transition-all">Food</button>
            <button @click="category = 'cocktails'" :class="category === 'cocktails' ? 'bg-neon-cyan text-ink-950' : 'bg-ink-900 text-ink-400 hover:text-white'" class="px-6 py-2.5 font-display font-bold text-sm rounded-full uppercase tracking-wider transition-all">Cocktails</button>
            <button @click="category = 'beer'" :class="category === 'beer' ? 'bg-warm-500 text-ink-950' : 'bg-ink-900 text-ink-400 hover:text-white'" class="px-6 py-2.5 font-display font-bold text-sm rounded-full uppercase tracking-wider transition-all">Beer & Wine</button>
        </div>

        {{-- Food --}}
        <div x-show="category === 'food'" x-transition class="space-y-12 reveal">
            <div>
                <h3 class="font-display font-bold text-xl text-neon-lime mb-6 uppercase tracking-wider">Starters & Sharing</h3>
                <div class="space-y-4">
                    @foreach([
                        ['Loaded Nachos', 'Pulled pork, jalapeños, cheese sauce, sour cream, guacamole, pico de gallo', '14'],
                        ['Crispy Wings (12)', 'Choose: Buffalo hot sauce / Korean BBQ / Lemon pepper garlic. Blue cheese dip', '13'],
                        ['Halloumi Fries', 'Panko-crusted halloumi, sriracha mayo, pomegranate seeds', '9'],
                        ['Truffle Fries', 'Triple-cooked fries, truffle oil, parmesan, fresh herbs', '8'],
                    ] as [$name, $desc, $price])
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-ink-800">
                            <div>
                                <h4 class="font-display font-semibold">{{ $name }}</h4>
                                <p class="text-sm text-ink-400">{{ $desc }}</p>
                            </div>
                            <span class="font-display font-bold text-neon-lime shrink-0">£{{ $price }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <h3 class="font-display font-bold text-xl text-neon-lime mb-6 uppercase tracking-wider">Mains</h3>
                <div class="space-y-4">
                    @foreach([
                        ['The StrikePoint Smash Burger', 'Double smashed patty, American cheese, pickles, special sauce, brioche bun. Add bacon +£2', '16'],
                        ['Loaded Tacos (3)', 'Choose: Baja fish / Pulled pork / Charred cauliflower (VG). Slaw, salsa, lime crema', '14'],
                        ['Katsu Chicken Burger', 'Crispy chicken thigh, katsu sauce, pickled ginger slaw, brioche bun', '15'],
                        ['The Big Platter (serves 4-6)', 'Wings, nachos, sliders, fries, onion rings, four dipping sauces', '42'],
                        ['BBQ Pulled Pork Mac & Cheese', '12-hour smoked pork, three-cheese sauce, crispy onions', '15'],
                    ] as [$name, $desc, $price])
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-ink-800">
                            <div>
                                <h4 class="font-display font-semibold">{{ $name }}</h4>
                                <p class="text-sm text-ink-400">{{ $desc }}</p>
                            </div>
                            <span class="font-display font-bold text-neon-lime shrink-0">£{{ $price }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <h3 class="font-display font-bold text-xl text-neon-lime mb-6 uppercase tracking-wider">Late Night (after 10 PM)</h3>
                <div class="space-y-4">
                    @foreach([
                        ['Dirty Fries', 'Cheese sauce, bacon bits, spring onions, jalapeños', '9'],
                        ['Mini Sliders (3)', 'Beef, cheese, pickles, special sauce', '11'],
                        ['Pizza Slice', 'Rotating flavours — ask your server', '5'],
                    ] as [$name, $desc, $price])
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-ink-800">
                            <div>
                                <h4 class="font-display font-semibold">{{ $name }}</h4>
                                <p class="text-sm text-ink-400">{{ $desc }}</p>
                            </div>
                            <span class="font-display font-bold text-neon-lime shrink-0">£{{ $price }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Cocktails --}}
        <div x-show="category === 'cocktails'" x-cloak x-transition class="space-y-12">
            <div>
                <h3 class="font-display font-bold text-xl text-neon-cyan mb-6 uppercase tracking-wider">Signature Cocktails</h3>
                <div class="space-y-4">
                    @foreach([
                        ['The StrikePoint', 'Bourbon, honey-ginger syrup, lemon, Angostura, smoked rosemary', '14'],
                        ['Neon Nights', 'Vodka, blue curaçao, elderflower, lime, prosecco float, edible glitter', '14'],
                        ['Spare Me', 'Gin, cucumber, basil, lime, tonic foam', '13'],
                        ['Gutterball', 'Tequila, passionfruit, vanilla, lime, chilli rim', '13'],
                        ['The Perfect Game', 'Rum, coconut cream, pineapple, lime, toasted coconut', '14'],
                        ['Pin Splitter', 'Whisky, cherry heering, sweet vermouth, orange bitters, luxardo cherry', '14'],
                    ] as [$name, $desc, $price])
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-ink-800">
                            <div>
                                <h4 class="font-display font-semibold">{{ $name }}</h4>
                                <p class="text-sm text-ink-400">{{ $desc }}</p>
                            </div>
                            <span class="font-display font-bold text-neon-cyan shrink-0">£{{ $price }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <h3 class="font-display font-bold text-xl text-neon-cyan mb-6 uppercase tracking-wider">Classics & Pitchers</h3>
                <div class="space-y-4">
                    @foreach([
                        ['Espresso Martini', 'Vodka, coffee liqueur, fresh espresso, vanilla', '13'],
                        ['Margarita', 'Tequila, triple sec, fresh lime, salt rim', '12'],
                        ['Aperol Spritz', 'Aperol, prosecco, soda, orange slice', '11'],
                        ['Pitcher — Any Signature', 'Serves 4-5 glasses. Perfect for the lanes.', '48'],
                        ['Mocktail Selection', 'Ask your server — all signatures available as zero-proof', '7'],
                    ] as [$name, $desc, $price])
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-ink-800">
                            <div>
                                <h4 class="font-display font-semibold">{{ $name }}</h4>
                                <p class="text-sm text-ink-400">{{ $desc }}</p>
                            </div>
                            <span class="font-display font-bold text-neon-cyan shrink-0">£{{ $price }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Beer & Wine --}}
        <div x-show="category === 'beer'" x-cloak x-transition class="space-y-12">
            <div>
                <h3 class="font-display font-bold text-xl text-warm-500 mb-6 uppercase tracking-wider">Craft Beer Wall (18 Taps)</h3>
                <div class="space-y-4">
                    @foreach([
                        ['Camden Hells Lager', 'London lager — clean, crisp, session-friendly. 4.6%', '6.50'],
                        ['Beavertown Neck Oil', 'Session IPA — tropical hops, light body. 4.3%', '7'],
                        ['Pressure Drop Pale Fire', 'Pale ale — citrus forward, dry finish. 4.8%', '7'],
                        ['Guinness', 'The classic. Extra cold pour. 4.2%', '6.50'],
                        ['Rotating Guest Tap', 'Changes weekly — ask your server. Local breweries featured.', '7–9'],
                        ['Peroni Nastro Azzurro', 'Italian lager — crisp and clean. 5.1%', '6'],
                    ] as [$name, $desc, $price])
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-ink-800">
                            <div>
                                <h4 class="font-display font-semibold">{{ $name }}</h4>
                                <p class="text-sm text-ink-400">{{ $desc }}</p>
                            </div>
                            <span class="font-display font-bold text-warm-500 shrink-0">£{{ $price }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <h3 class="font-display font-bold text-xl text-warm-500 mb-6 uppercase tracking-wider">Wine</h3>
                <div class="space-y-4">
                    @foreach([
                        ['House White — Pinot Grigio', 'Italy. Crisp, apple, citrus. Light.', '7 / 28'],
                        ['House Red — Malbec', 'Argentina. Plum, chocolate, smooth tannins.', '7.50 / 30'],
                        ['Prosecco', 'Italy. Bubbles. Celebration fuel.', '8 / 32'],
                        ['Rosé', 'Provence. Dry, strawberry, summer in a glass.', '7.50 / 30'],
                    ] as [$name, $desc, $price])
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-ink-800">
                            <div>
                                <h4 class="font-display font-semibold">{{ $name }}</h4>
                                <p class="text-sm text-ink-400">{{ $desc }}</p>
                            </div>
                            <span class="font-display font-bold text-warm-500 shrink-0">£{{ $price }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-12 px-6 lg:px-8 border-t border-ink-800 pb-32 lg:pb-12">
    <div class="max-w-3xl mx-auto text-center reveal">
        <p class="text-ink-500 text-sm">All prices include VAT. Allergen information available on request. Please inform your server of any dietary requirements. Service charge not included.</p>
    </div>
</section>

@endsection
