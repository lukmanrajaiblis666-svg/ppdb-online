<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Jurusan;
use App\Models\Gelombang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 👇 Pastikan kolom disesuaikan dengan migration (pakai 'name' bukan 'nama')

        // Create default users
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@ppdb.sch.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'aktif' => true,
        ]);

        User::create([
            'name' => 'Verifikator',
            'email' => 'verifikator@ppdb.sch.id',
            'password' => Hash::make('password'),
            'role' => 'verifikator_adm',
            'aktif' => true,
        ]);

        User::create([
            'name' => 'Keuangan',
            'email' => 'keuangan@ppdb.sch.id',
            'password' => Hash::make('password'),
            'role' => 'keuangan',
            'aktif' => true,
        ]);

        // Create sample jurusan
        Jurusan::create(['kode' => 'PPLG', 'nama' => 'Pengembangan Perangkat Lunak dan Gim', 'kuota' => 40]);
        Jurusan::create(['kode' => 'DKV',  'nama' => 'Desain Komunikasi Visual', 'kuota' => 35]);
        Jurusan::create(['kode' => 'ANM',  'nama' => 'Animasi', 'kuota' => 30]);
        Jurusan::create(['kode' => 'PMR',  'nama' => 'Pemasaran', 'kuota' => 45]);
        Jurusan::create(['kode' => 'AKT',  'nama' => 'Akuntansi', 'kuota' => 40]);

        // Create gelombang
        Gelombang::create([
            'nama' => 'Gelombang 1',
            'tahun' => date('Y'),
            'tgl_mulai' => now(),
            'tgl_selesai' => now()->addMonth(),
            'biaya_daftar' => 250000,
        ]);

        Gelombang::create([
            'nama' => 'Gelombang 2',
            'tahun' => date('Y'),
            'tgl_mulai' => now()->addMonth(),
            'tgl_selesai' => now()->addMonths(2),
            'biaya_daftar' => 275000,
        ]);
    }
}
