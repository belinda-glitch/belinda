<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Service::create([
            'name' => 'Instalasi Jaringan Fiber Optic',
            'description' => 'Layanan pemasangan kabel fiber optic untuk perumahan dan perkantoran dengan kecepatan tinggi.',
            'price' => 2500000,
        ]);

        \App\Models\Service::create([
            'name' => 'Pemeliharaan Jaringan (Maintenance)',
            'description' => 'Pemeliharaan rutin dan perbaikan infrastruktur jaringan telekomunikasi.',
            'price' => 500000,
        ]);

        \App\Models\Service::create([
            'name' => 'Instalasi Wireless Point-to-Point',
            'description' => 'Pemasangan koneksi nirkabel jarak jauh untuk area yang sulit dijangkau kabel.',
            'price' => 1500000,
        ]);

        // Add Admin User
        \App\Models\User::create([
            'name' => 'Administrator EfhaNet',
            'email' => 'admin@efhanet.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}
