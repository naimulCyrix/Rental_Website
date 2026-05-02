<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Property;      // <-- ADD THIS
use App\Models\Booking;       // <-- ADD THIS
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Show register page
    public function registerForm()
    {
        return view('register');
    }

    // Handle register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'user_type' => 'user'
        ]);

        return redirect('/login')->with('success', 'Registered! Please login.');
    }

    // Show login page
    public function loginForm()
    {
        return view('login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session(['user_id' => $user->id, 'user_type' => $user->user_type]);

            if ($user->user_type == 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid email or password');
    }

    // Logout
    public function logout()
    {
        session()->forget(['user_id', 'user_type']);
        return redirect('/');
    }

    // User dashboard
    public function dashboard()
    {
        if (!session('user_id')) {
            return redirect('/login');
        }

        $user = User::find(session('user_id'));
        $myProperties = Property::where('user_id', session('user_id'))->get();
        $myBookings = Booking::where('user_id', session('user_id'))->with('property')->get();

        return view('dashboard', compact('user', 'myProperties', 'myBookings'));
    }
}