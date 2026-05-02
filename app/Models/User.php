<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'password', 'user_type'];
    protected $hidden = ['password'];

    // User has many properties
    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    // User has many bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}