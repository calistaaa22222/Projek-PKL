<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat akun Super Admin default (hanya kalau belum ada)
        User::firstOrCreate(
            ['email' => 'bpssumut42@gmail.com'], // cek by email
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin123'), // password default
                'role' => 'admin',
            ]
        );

        // Kalau mau nambah dummy data lain, bisa tambahin di sini
        // \App\Models\User::factory(10)->create();
    }
}
