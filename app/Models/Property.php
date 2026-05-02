<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'image', 'price', 'location', 'description', 'status'];

    // Property belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Property has many bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}