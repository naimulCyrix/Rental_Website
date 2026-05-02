<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class PropertyController extends Controller
{
    // Show all approved properties (Homepage)
    public function index()
    {
        $properties = Property::whereIn('status', ['approved', 'booked'])->get();
        return view('home', compact('properties'));
    }

    // Show create form
    public function create()
    {
        if (!session('user_id')) {
            return redirect('/login');
        }
        return view('properties.create');
    }

    // Store new property
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'price' => 'required|numeric',
            'location' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Save image to public/images/properties
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images/properties'), $imageName);

        Property::create([
            'user_id' => session('user_id'),
            'title' => $request->title,
            'price' => $request->price,
            'location' => $request->location,
            'description' => $request->description,
            'image' => 'images/properties/' . $imageName,
            'status' => 'pending'
        ]);

        return redirect('/dashboard')->with('success', 'Property posted! Waiting for admin approval.');
    }

    // Show single property
    public function show($id)
    {
        $property = Property::findOrFail($id);
        return view('properties.show', compact('property'));
    }
}