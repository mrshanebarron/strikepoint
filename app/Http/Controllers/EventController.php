<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'event_type' => 'required|string',
            'guests' => 'required|integer|min:10|max:500',
            'preferred_date' => 'nullable|date|after:today',
            'message' => 'nullable|string|max:2000',
        ]);

        DB::table('event_inquiries')->insert(array_merge($validated, [
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return back()->with('success', 'Enquiry received! Our events team will be in touch within 24 hours.');
    }
}
