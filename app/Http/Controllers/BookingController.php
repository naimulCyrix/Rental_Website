<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    // Store booking request
    public function store(Request $request)
    {
        if (!session('user_id')) {
            return redirect('/login');
        }

        $request->validate([
            'property_id' => 'required',
            'message' => 'required'
        ]);

        Booking::create([
            'user_id' => session('user_id'),
            'property_id' => $request->property_id,
            'message' => $request->message,
            'status' => 'pending'
        ]);

        return redirect('/dashboard')->with('success', 'Booking request sent!');
    }
}