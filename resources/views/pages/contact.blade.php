@extends('layouts.app')
@section('title', 'Find Us')
@section('content')

<section class="pt-32 pb-16 px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs font-display font-bold uppercase tracking-widest text-neon-lime">Find Us</span>
        <h1 class="font-display font-extrabold text-4xl md:text-5xl mt-3 mb-4">Come say hello</h1>
        <p class="text-ink-400 text-lg max-w-xl">We're in the heart of Shoreditch. Walk-ins welcome, but booking guarantees your spot.</p>
    </div>
</section>

<section class="py-12 px-6 lg:px-8 pb-32 lg:pb-20">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <div class="space-y-8 reveal">
                <div class="bg-ink-900 border border-ink-800 rounded-2xl p-8">
                    <h3 class="font-display font-bold text-xl mb-6">Location & Hours</h3>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-neon-lime/10 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-neon-lime" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-display font-semibold text-sm mb-1">Address</h4>
                                <p class="text-ink-400 text-sm">Unit 7, The Viaduct<br>Shoreditch, London E1 6PJ</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-neon-lime/10 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-neon-lime" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-display font-semibold text-sm mb-2">Opening Hours</h4>
                                <div class="space-y-1 text-sm">
                                    <div class="flex justify-between gap-8"><span class="text-ink-400">Monday – Thursday</span><span>4 PM – 12 AM</span></div>
                                    <div class="flex justify-between gap-8"><span class="text-ink-400">Friday</span><span>12 PM – 2 AM</span></div>
                                    <div class="flex justify-between gap-8"><span class="text-ink-400">Saturday</span><span>11 AM – 2 AM</span></div>
                                    <div class="flex justify-between gap-8"><span class="text-ink-400">Sunday</span><span>11 AM – 11 PM</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-neon-lime/10 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-neon-lime" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-display font-semibold text-sm mb-1">Contact</h4>
                                <p class="text-ink-400 text-sm">
                                    <a href="tel:+442079461234" class="hover:text-white transition-colors">020 7946 1234</a><br>
                                    <a href="mailto:hello@strikepoint.co.uk" class="hover:text-white transition-colors">hello@strikepoint.co.uk</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-ink-900 border border-ink-800 rounded-2xl p-8">
                    <h3 class="font-display font-bold text-xl mb-4">Getting here</h3>
                    <div class="space-y-3 text-sm text-ink-400">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 bg-orange-600 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0">OG</span>
                            <span><strong class="text-white">Overground</strong> — Shoreditch High Street (2 min walk)</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0">C</span>
                            <span><strong class="text-white">Central Line</strong> — Liverpool Street (8 min walk)</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 bg-ink-700 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0">P</span>
                            <span><strong class="text-white">Parking</strong> — NCP Shoreditch, 5 min walk</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 bg-teal-600 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0">B</span>
                            <span><strong class="text-white">Bus</strong> — Routes 8, 26, 35, 47, 78, 149, 242 (Shoreditch High St stop)</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="reveal" style="transition-delay: 150ms">
                <div class="rounded-2xl overflow-hidden aspect-square lg:aspect-auto lg:h-full bg-ink-900 border border-ink-800">
                    <img src="https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&q=80" alt="Shoreditch London" class="w-full h-full object-cover opacity-70">
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
