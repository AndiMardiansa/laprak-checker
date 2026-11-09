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
        // 1. Akun Administrator Sistem
        User::firstOrCreate(
            ['email' => 'admin@laprak.test'],
            [
                'name' => 'Administrator LAPRAK',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        // 2. Akun Dosen Pengampu Praktikum
        User::firstOrCreate(
            ['email' => 'dosen@laprak.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.Kom.',
                'password' => Hash::make('password'),
                'role' => User::ROLE_DOSEN,
                'email_verified_at' => now(),
            ]
        );

        // 3. Akun Asisten Praktikum
        User::firstOrCreate(
            ['email' => 'asisten@laprak.test'],
            [
                'name' => 'Ahmad Pratama, S.Kom.',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ASISTEN,
                'email_verified_at' => now(),
            ]
        );
    }
}
