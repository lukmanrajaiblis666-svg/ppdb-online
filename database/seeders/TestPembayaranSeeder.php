<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pendaftar;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\PendaftarDataSiswa;
use App\Models\Jurusan;
use App\Models\Gelombang;

class TestPembayaranSeeder extends Seeder
{
    public function run()
    {
        // Pastikan ada jurusan dan gelombang
        $jurusan = Jurusan::first();
        if (!$jurusan) {
            $jurusan = Jurusan::create([
                'kode' => 'PPLG',
                'nama' => 'Pengembangan Perangkat Lunak dan Gim',
                'kuota' => 36,
                'aktif' => true
            ]);
        }

        $gelombang = Gelombang::first();
        if (!$gelombang) {
            $gelombang = Gelombang::create([
                'nama' => 'Gelombang 1',
                'tgl_mulai' => now()->subDays(30),
                'tgl_selesai' => now()->addDays(30),
                'aktif' => true
            ]);
        }

        // Buat beberapa user dan pendaftar untuk testing
        for ($i = 1; $i <= 5; $i++) {
            // Cek apakah user sudah ada
            $email = "test.pembayaran{$i}@example.com";
            $user = User::where('email', $email)->first();
            
            if (!$user) {
                $user = User::create([
                    'nama' => "Test Pembayaran {$i}",
                    'email' => $email,
                    'password' => bcrypt('password'),
                    'role' => 'pendaftar',
                    'aktif' => 1,
                ]);
            }

            // Cek apakah pendaftar sudah ada
            $pendaftar = Pendaftar::where('user_id', $user->id)->first();
            
            if (!$pendaftar) {
                $pendaftar = Pendaftar::create([
                    'user_id' => $user->id,
                    'tanggal_daftar' => now()->subDays(rand(1, 10)),
                    'no_pendaftaran' => 'PPDB-2025-' . str_pad($i + 1000, 5, '0', STR_PAD_LEFT),
                    'gelombang_id' => $gelombang->id,
                    'jurusan_id' => $jurusan->id,
                    'status' => 'ADM_PASS',
                ]);

                // Buat data siswa
                PendaftarDataSiswa::create([
                    'pendaftar_id' => $pendaftar->id,
                    'nik' => '123456789012345' . $i,
                    'nisn' => '123456789' . $i,
                    'nama' => "Test Pembayaran Siswa {$i}",
                    'jk' => $i % 2 == 0 ? 'P' : 'L',
                    'tmp_lahir' => 'Jakarta',
                    'tgl_lahir' => '2007-01-0' . $i,
                    'alamat' => "Jl. Test No. {$i}",
                    'wilayah_id' => 1,
                ]);
            }

            // Hapus pembayaran lama jika ada
            Pembayaran::where('pendaftar_id', $pendaftar->id)->delete();

            // Buat pembayaran baru dengan status PENDING
            $jenisPembayaran = ['DP', 'LUNAS', 'CICIL'];
            $bankTujuan = ['BCA', 'MANDIRI', 'BRI', 'BNI'];
            
            Pembayaran::create([
                'pendaftar_id' => $pendaftar->id,
                'jenis_pembayaran' => $jenisPembayaran[array_rand($jenisPembayaran)],
                'total_biaya' => 500000,
                'jumlah_bayar' => rand(100000, 500000),
                'sisa_bayar' => rand(0, 400000),
                'bukti_transfer' => 'pembayaran/test_bukti_' . $i . '.jpg',
                'bank_tujuan' => $bankTujuan[array_rand($bankTujuan)],
                'keterangan' => "Pembayaran test {$i} untuk verifikasi",
                'tanggal_bayar' => now()->subHours(rand(1, 24)),
                'status' => 'PENDING'
            ]);
        }

        echo "✅ Test pembayaran data berhasil dibuat!\n";
    }
}