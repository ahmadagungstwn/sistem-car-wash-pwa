<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin Utama
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@carwash.test',
            'password' => Hash::make('password'), // Ganti dengan password yang lebih kuat
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // 2. Akun Customer Service (CS)
        User::create([
            'name' => 'CS Cabang A',
            'email' => 'cs.cabang.a@carwash.test',
            'password' => Hash::make('password'),
            'role' => 'cs',
            'email_verified_at' => now(),
        ]);

        // 3. Tambahkan beberapa user CS dummy
        User::factory(3)->create(['role' => 'cs']);
    }
}
