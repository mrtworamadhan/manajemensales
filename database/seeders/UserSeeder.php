<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@salaka.com',
            'phone' => '081234567890',
            'role' => 'admin',
            'password' => Hash::make('password123'), // ubah sesuai kebutuhan
        ]);

        // User Konsumen 1
        User::create([
            'name' => 'Konsumen Satu',
            'email' => 'konsumen1@salaka.com',
            'phone' => '081111111111',
            'role' => 'konsumen',
            'password' => Hash::make('konsumen123'),
        ]);

        // User Konsumen 2
        User::create([
            'name' => 'Konsumen Dua',
            'email' => 'konsumen2@salaka.com',
            'phone' => '082222222222',
            'role' => 'konsumen',
            'password' => Hash::make('konsumen123'),
        ]);
    }
}
