<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'date' => 'required|date|after:today',
            'time_slot' => 'required|string',
            'guests' => 'required|integer|min:1|max:30',
            'package' => 'nullable|string',
            'message' => 'nullable|string|max:1000',
        ]);

        $validated['booking_type'] = 'standard';
        DB::table('bookings')->insert(array_merge($validated, [
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return back()->with('success', 'Booking request received! We\'ll confirm your slot within 2 hours.');
    }
}
