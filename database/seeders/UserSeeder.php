<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // User for Testing 
        User::create([
            'name' => 'New User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password123'),
            'bio' => 'Welcome To My Profile.',
        ]);

        // Random users
        User::factory(10)->create();
    }
}