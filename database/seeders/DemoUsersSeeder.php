<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DemoUsersSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'nama' => 'Administrator',
                'email' => 'admin@ppdb.sch.id',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'aktif' => 1,
            ],
            [
                'nama' => 'Verifikator Administrasi',
                'email' => 'verifikator@ppdb.sch.id',
                'password' => Hash::make('password'),
                'role' => 'verifikator_adm',
                'aktif' => 1,
            ],
            [
                'nama' => 'Staff Keuangan',
                'email' => 'keuangan@ppdb.sch.id',
                'password' => Hash::make('password'),
                'role' => 'keuangan',
                'aktif' => 1,
            ],
            [
                'nama' => 'Kepala Sekolah',
                'email' => 'kepsek@ppdb.sch.id',
                'password' => Hash::make('password'),
                'role' => 'kepsek',
                'aktif' => 1,
            ],
            [
                'nama' => 'Calon Siswa Demo',
                'email' => 'siswa@ppdb.sch.id',
                'password' => Hash::make('password'),
                'role' => 'pendaftar',
                'aktif' => 1,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}