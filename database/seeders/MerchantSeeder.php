<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MerchantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Merchant::updateOrCreate(
            ['email' => 'merchant@moniedc.com'],
            [
                'nama_toko' => 'Toko Demo',
                'id_mesin' => 'DEMO001',
                'alamat_toko' => 'Jl. Demo No. 123, Jakarta',
                'nama_pemilik' => 'Merchant Demo',
                'no_hp' => '081234567890',
                'password' => Hash::make('merchant123'),
                'status' => 'approved',
            ]
        );
    }
}
