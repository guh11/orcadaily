<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Utama
        User::create([
            'name' => 'Admin Orca Daily',
            'email' => 'admin@orcadaily.com',
            'password' => Hash::make('123'),
            'phone_number' => '081389085219',
            'address' => 'Batam Center, Kepulauan Riau',
            'role' => 'admin',
        ]);

        // Akun Customer Dummy untuk Testing
        User::create([
            'name' => 'Rosa Kocak',
            'email' => 'rosa@gmail.com',
            'password' => Hash::make('123'),
            'phone_number' => '080808080808',
            'address' => 'Nagoya, Batam',
            'role' => 'customer',
        ]);
    }
}