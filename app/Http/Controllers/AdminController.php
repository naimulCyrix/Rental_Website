<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Property;
use App\Models\Booking;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Show admin login
    public function loginForm()
    {
        return view('admin.login');
    }

    // Handle admin login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->where('user_type', 'admin')->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session(['user_id' => $user->id, 'user_type' => 'admin']);
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Invalid admin credentials');
    }

    // Admin dashboard
    public function dashboard()
    {
        if (session('user_type') != 'admin') {
            return redirect('/admin/login');
        }

        $properties = Property::with('user')->latest()->get();
        $bookings = Booking::with(['user', 'property'])->latest()->get();
        $users = User::where('user_type', 'user')->get();

        return view('admin.dashboard', compact('properties', 'bookings', 'users'));
    }

    // Approve property
    public function approveProperty($id)
    {
        Property::find($id)->update(['status' => 'approved']);
        return back()->with('success', 'Property approved');
    }

    // Reject property
    public function rejectProperty($id)
    {
        Property::find($id)->update(['status' => 'rejected']);
        return back()->with('success', 'Property rejected');
    }

    // Approve booking
    public function approveBooking($id)
    {
        $booking = Booking::find($id);
        $booking->update(['status' => 'approved']);
        Property::find($booking->property_id)->update(['status' => 'booked']);
        return back()->with('success', 'Booking approved');
    }

    // Reject booking
    public function rejectBooking($id)
    {
        Booking::find($id)->update(['status' => 'rejected']);
        return back()->with('success', 'Booking rejected');
    }

    // Delete property
    public function deleteProperty($id)
    {
        Property::find($id)->delete();
        return back()->with('success', 'Property deleted');
    }

    // Delete user
    public function deleteUser($id)
    {
        User::find($id)->delete();
        return back()->with('success', 'User deleted');
    }
}