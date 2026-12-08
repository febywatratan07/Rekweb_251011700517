<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Membuat akun Admin
        User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin', 
            ]
        );

        // 2. Membuat akun Guest (User Biasa)
        User::updateOrCreate(
            ['email' => 'guest@gmail.com'],
            [
                'name' => 'Guest',
                'password' => Hash::make('password123'),
                'role' => 'user', // Role diset sebagai user biasa
            ]
        );
    }
}