@extends('layouts.app')
@section('title', 'Book')
@section('content')

<section class="pt-32 pb-8 px-6 lg:px-8">
    <div class="max-w-3xl mx-auto text-center">
        <span class="text-xs font-display font-bold uppercase tracking-widest text-neon-lime">Book Online</span>
        <h1 class="font-display font-extrabold text-4xl md:text-5xl mt-3 mb-4">Reserve your session</h1>
        <p class="text-ink-400 max-w-lg mx-auto">Choose your experience, pick a time, and you're in. Confirmation sent instantly.</p>
    </div>
</section>

<section class="py-12 px-6 lg:px-8 pb-32 lg:pb-12">
    <div class="max-w-4xl mx-auto">
        {{-- Booking Type Toggle --}}
        <div x-data="{ tab: 'standard' }" class="space-y-8">
            <div class="flex justify-center gap-2 reveal">
                <button @click="tab = 'standard'" :class="tab === 'standard' ? 'bg-neon-lime text-ink-950' : 'bg-ink-900 text-ink-400 hover:text-white'" class="px-6 py-2.5 font-display font-bold text-sm rounded-full uppercase tracking-wider transition-all">Standard Booking</button>
                <button @click="tab = 'event'" :class="tab === 'event' ? 'bg-neon-pink text-white' : 'bg-ink-900 text-ink-400 hover:text-white'" class="px-6 py-2.5 font-display font-bold text-sm rounded-full uppercase tracking-wider transition-all">Event Enquiry (10+)</button>
            </div>

            {{-- Standard Booking Form --}}
            <div x-show="tab === 'standard'" x-transition class="reveal">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-neon-lime/10 border border-neon-lime/30 rounded-xl text-neon-lime text-sm text-center">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('booking.store') }}" method="POST" class="bg-ink-900 border border-ink-800 rounded-2xl p-8 space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Your Name *</label>
                            <input type="text" name="name" required value="{{ old('name') }}" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-lime">
                            @error('name') <p class="text-neon-pink text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Email *</label>
                            <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-lime">
                            @error('email') <p class="text-neon-pink text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Phone</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-lime">
                        </div>
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Date *</label>
                            <input type="date" name="date" required value="{{ old('date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white focus:outline-none focus:border-neon-lime">
                            @error('date') <p class="text-neon-pink text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Guests *</label>
                            <select name="guests" required class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white focus:outline-none focus:border-neon-lime">
                                @for($i = 1; $i <= 9; $i++)
                                    <option value="{{ $i }}" {{ old('guests') == $i ? 'selected' : '' }}>{{ $i }} {{ $i === 1 ? 'guest' : 'guests' }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Preferred Time *</label>
                        <div class="grid grid-cols-3 md:grid-cols-6 gap-2">
                            @foreach(['4:00 PM', '5:00 PM', '6:00 PM', '7:00 PM', '8:00 PM', '9:00 PM', '10:00 PM', '11:00 PM'] as $time)
                                <label class="cursor-pointer">
                                    <input type="radio" name="time_slot" value="{{ $time }}" class="peer hidden" {{ old('time_slot') === $time ? 'checked' : '' }}>
                                    <div class="px-3 py-2 bg-ink-950 border border-ink-700 rounded-lg text-xs text-center text-ink-400 peer-checked:border-neon-lime peer-checked:text-neon-lime peer-checked:bg-neon-lime/5 hover:border-ink-600 transition-colors">{{ $time }}</div>
                                </label>
                            @endforeach
                        </div>
                        @error('time_slot') <p class="text-neon-pink text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Package</label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            @foreach([
                                ['bowling', 'Bowling Session', '90 min • 1 lane • shoes included', '£35pp'],
                                ['darts', 'Darts Session', '60 min • 1 board • all skill levels', '£25pp'],
                                ['ultimate', 'Ultimate Combo', '120 min • bowling + darts + game vault', '£55pp'],
                            ] as [$val, $name, $detail, $price])
                                <label class="cursor-pointer">
                                    <input type="radio" name="package" value="{{ $val }}" class="peer hidden" {{ old('package') === $val ? 'checked' : '' }}>
                                    <div class="p-4 bg-ink-950 border border-ink-700 rounded-xl peer-checked:border-neon-lime peer-checked:bg-neon-lime/5 hover:border-ink-600 transition-colors">
                                        <div class="flex justify-between items-start mb-1">
                                            <span class="font-display font-bold text-sm">{{ $name }}</span>
                                            <span class="text-neon-lime text-sm font-bold">{{ $price }}</span>
                                        </div>
                                        <p class="text-xs text-ink-500">{{ $detail }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Special Requests</label>
                        <textarea name="message" rows="3" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-lime resize-none" placeholder="Birthday celebration, accessibility needs, dietary requirements...">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="w-full py-4 bg-neon-lime text-ink-950 font-display font-bold rounded-full uppercase tracking-wider booking-cta">Confirm Booking Request</button>
                    <p class="text-center text-xs text-ink-500">You'll receive confirmation within 2 hours. No payment required now.</p>
                </form>
            </div>

            {{-- Event Enquiry Form --}}
            <div x-show="tab === 'event'" x-cloak x-transition class="reveal">
                <form action="{{ route('events.store') }}" method="POST" class="bg-ink-900 border border-ink-800 rounded-2xl p-8 space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Your Name *</label>
                            <input type="text" name="name" required class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-pink">
                        </div>
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Email *</label>
                            <input type="email" name="email" required class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-pink">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Phone</label>
                            <input type="tel" name="phone" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-pink">
                        </div>
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Company</label>
                            <input type="text" name="company" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-pink">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Event Type *</label>
                            <select name="event_type" required class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white focus:outline-none focus:border-neon-pink">
                                <option value="">Select type</option>
                                <option value="birthday">Birthday</option>
                                <option value="corporate">Corporate / Team Building</option>
                                <option value="private-hire">Private Hire</option>
                                <option value="celebration">Celebration / Party</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Guests *</label>
                            <input type="number" name="guests" required min="10" max="500" placeholder="10–500" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-pink">
                        </div>
                        <div>
                            <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Preferred Date</label>
                            <input type="date" name="preferred_date" min="{{ date('Y-m-d', strtotime('+7 days')) }}" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white focus:outline-none focus:border-neon-pink">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-display font-bold uppercase tracking-wider text-ink-400 mb-2">Tell us about your event</label>
                        <textarea name="message" rows="4" class="w-full px-4 py-3 bg-ink-950 border border-ink-700 rounded-xl text-sm text-white placeholder:text-ink-600 focus:outline-none focus:border-neon-pink resize-none" placeholder="What are you celebrating? Any specific requirements?"></textarea>
                    </div>
                    <button type="submit" class="w-full py-4 bg-neon-pink text-white font-display font-bold rounded-full uppercase tracking-wider hover:shadow-[0_0_30px_rgba(255,61,138,0.3)] transition-shadow">Send Event Enquiry</button>
                    <p class="text-center text-xs text-ink-500">Our events team will be in touch within 24 hours with a custom proposal.</p>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
