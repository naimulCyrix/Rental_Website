<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@rental.com',
            'password' => bcrypt('admin123'),
            'user_type' => 'admin'
        ]);
    }
}