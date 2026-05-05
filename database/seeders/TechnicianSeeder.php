<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Technician;
use Illuminate\Support\Facades\Hash;

class TechnicianSeeder extends Seeder
{
    public function run()
    {
        Technician::insert([
            [
                'nama' => 'Teknisi A',
                'email' => 'teknisi.a@moniedc.com',
                'no_hp' => '081234567890',
                'password' => Hash::make('password123'),
                'password_plain' => 'password123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Teknisi B',
                'email' => 'teknisi.b@moniedc.com',
                'no_hp' => '081298765432',
                'password' => Hash::make('password123'),
                'password_plain' => 'password123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Teknisi C',
                'email' => 'teknisi.c@moniedc.com',
                'no_hp' => '081212345678',
                'password' => Hash::make('password123'),
                'password_plain' => 'password123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
} 