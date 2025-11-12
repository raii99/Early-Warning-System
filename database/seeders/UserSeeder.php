<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Hanya 1 admin untuk Teknik Informatika
        User::create([
            'name' => 'Admin TI',
            'email' => 'admin@ti.ac.id',
            'password' => Hash::make('password123'), // Password konsisten
            'role' => 'admin',
            'program_studi' => 'Teknik Informatika',
        ]);

        // Buat 10 mahasiswa TI saja dengan password yang sama
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'nim' => 'TI2024' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'name' => 'Mahasiswa TI ' . $i,
                'email' => 'mhsti' . $i . '@student.ac.id',
                'password' => Hash::make('password123'), // Password sama semua
                'role' => 'mahasiswa',
                'program_studi' => 'Teknik Informatika',
                'semester' => rand(3, 7), // Semester 3-7 lebih realistis
                'ipk' => round(rand(250, 385) / 100, 2), // IPK 2.50 - 3.85
                'total_sks' => rand(50, 120), // SKS yang realistis
            ]);
        }

        $this->command->info('Seeder berhasil!');
        $this->command->info('Admin: admin@ti.ac.id / password123');
        $this->command->info('Mahasiswa: mhsti1@student.ac.id / password123');
    }
}