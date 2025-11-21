<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Verifikator
        User::updateOrCreate(
            ['email' => 'verifikator@ppdb.sch.id'],
            [
                'name' => 'Verifikator Administrasi',
                'role' => 'verifikator_adm',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'aktif' => true,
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
                'aktif' => true,
            ]
        );

        // Kepala Sekolah
        User::updateOrCreate(
            ['email' => 'kepsek@ppdb.sch.id'],
            [
                'name' => 'Kepala Sekolah',
                'role' => 'kepsek',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'aktif' => true,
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
                'aktif' => true,
            ]
        );
    }
}