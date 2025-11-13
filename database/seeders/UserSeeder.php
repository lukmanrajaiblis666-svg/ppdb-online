<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@ppdb.sch.id'],
            [
                'name' => 'Administrator',
                'role' => 'admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Verifikator
        User::updateOrCreate(
            ['email' => 'verifikator@ppdb.sch.id'],
            [
                'name' => 'Verifikator Administrasi',
                'role' => 'verifikator_adm',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Keuangan
        User::updateOrCreate(
            ['email' => 'keuangan@ppdb.sch.id'],
            [
                'name' => 'Staff Keuangan',
                'role' => 'keuangan',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Manajemen
        User::updateOrCreate(
            ['email' => 'manajemen@ppdb.sch.id'],
            [
                'name' => 'Tim Manajemen',
                'role' => 'manajemen',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Pendaftar
        User::updateOrCreate(
            ['email' => 'siswa@ppdb.sch.id'],
            [
                'name' => 'Calon Siswa',
                'role' => 'pendaftar',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}