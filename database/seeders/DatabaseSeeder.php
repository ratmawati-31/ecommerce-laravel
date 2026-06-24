<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data Akun Admin
        DB::table('admins')->insert([
            'name' => 'Admin Utama',
            'username' => 'admin',       // <-- Mengisi kolom username admin
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123456789'),
        ]);

        // Data Akun User
        DB::table('users')->insert([
            'name' => 'User Biasa',
            'email' => 'user@gmail.com',
            'password' => bcrypt('123456789'),
            'point' => 100,              // <-- Mengisi kolom point user sesuai modul
        ]);
    }
}