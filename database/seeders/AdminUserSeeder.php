<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin SafePath',
            'email' => 'admin@safepath.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Officer User
        User::create([
            'name' => 'Petugas Keamanan',
            'email' => 'officer@safepath.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'officer',
        ]);

        // Create Regular User
        User::create([
            'name' => 'John Doe',
            'email' => 'user@safepath.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
