<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pendaftar;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\PendaftarDataSiswa;

class PembayaranDummySeeder extends Seeder
{
    public function run()
    {
        // Buat user pendaftar dummy
        $user = User::create([
            'nama' => 'Siswa Demo',
            'email' => 'siswa.demo@test.com',
            'password' => bcrypt('password'),
            'role' => 'pendaftar',
            'aktif' => 1,
        ]);

        // Buat pendaftar dummy
        $pendaftar = Pendaftar::create([
            'user_id' => $user->id,
            'tanggal_daftar' => now(),
            'no_pendaftaran' => 'PPDB-2025-00001',
            'gelombang_id' => 1,
            'jurusan_id' => 1,
            'status' => 'ADM_PASS',
        ]);

        // Buat data siswa
        PendaftarDataSiswa::create([
            'pendaftar_id' => $pendaftar->id,
            'nik' => '1234567890123456',
            'nisn' => '1234567890',
            'nama' => 'Siswa Demo',
            'jk' => 'L',
            'tmp_lahir' => 'Jakarta',
            'tgl_lahir' => '2007-01-01',
            'alamat' => 'Jl. Demo No. 123',
            'wilayah_id' => 1,
        ]);

        // Buat pembayaran dummy
        Pembayaran::create([
            'pendaftar_id' => $pendaftar->id,
            'jenis_pembayaran' => 'DP',
            'total_biaya' => 500000,
            'jumlah_bayar' => 100000,
            'sisa_bayar' => 400000,
            'bukti_transfer' => 'pembayaran/dummy_bukti.jpg',
            'bank_tujuan' => 'BCA',
            'keterangan' => 'Pembayaran DP untuk testing',
            'tanggal_bayar' => now(),
            'status' => 'PENDING'
        ]);

        // Buat pembayaran kedua
        Pembayaran::create([
            'pendaftar_id' => $pendaftar->id,
            'jenis_pembayaran' => 'LUNAS',
            'total_biaya' => 500000,
            'jumlah_bayar' => 500000,
            'sisa_bayar' => 0,
            'bukti_transfer' => 'pembayaran/dummy_bukti2.jpg',
            'bank_tujuan' => 'MANDIRI',
            'keterangan' => 'Pembayaran lunas untuk testing',
            'tanggal_bayar' => now()->addHours(1),
            'status' => 'PENDING'
        ]);
    }
}