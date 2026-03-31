<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah petugas sudah ada
        $petugas = User::where('email', 'petugas@gmail.com')->first();
        
        if (!$petugas) {
            User::create([
                'name' => 'Petugas Test',
                'email' => 'petugas@gmail.com',
                'no_telepon' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'petugas'
            ]);
            
            echo "Petugas berhasil dibuat!\n";
            echo "Email: petugas@gmail.com\n";
            echo "Password: password\n";
        } else {
            echo "Petugas sudah ada!\n";
        }
    }
}
