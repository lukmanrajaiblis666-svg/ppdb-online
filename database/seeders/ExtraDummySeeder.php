<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pendaftar;
use App\Models\PendaftarDataSiswa;
use App\Models\PendaftarDataOrtu;  
use App\Models\PendaftarAsalSekolah;
use App\Models\Pembayaran;
use App\Models\Jurusan;
use App\Models\Gelombang;
use Illuminate\Support\Facades\Hash;

class ExtraDummySeeder extends Seeder
{
    public function run()
    {
        $jurusans = Jurusan::all();
        $gelombangs = Gelombang::all();
        
        // Generate 100 more students
        $total_siswa = 100;
        $existing_count = Pendaftar::count();
        
        $nama_pool = [
            'Agus Salim', 'Bambang Sutrisno', 'Cahyo Budi', 'Dedi Kurniawan', 'Edi Susanto',
            'Farid Hardian', 'Gunawan Maulana', 'Hadi Pranoto', 'Imam Santoso', 'Joko Widodo',
            'Kunto Aji', 'Lukman Sardi', 'Maman Suherman', 'Nana Sudjana', 'Oman Rohman',
            'Pepen Effendi', 'Qomar Zaman', 'Ridwan Kamil', 'Slamet Riyadi', 'Tono Suratman',
            'Udin Sedunia', 'Vino Bastian', 'Wawan Setiawan', 'Yanto Basuki', 'Zaenal Abidin',
            'Aisyah Putri', 'Bunga Melati', 'Cinta Kuya', 'Diah Permata', 'Erni Susanti',
            'Farah Dilla', 'Gita Savitri', 'Hilda Vitria', 'Indah Sari', 'Juwita Bahar',
            'Kartika Sari', 'Luna Maya', 'Maudy Ayunda', 'Nagita Slavina', 'Olla Ramlan',
            'Prilly Latuconsina', 'Raisa Andriana', 'Sandra Dewi', 'Titi Kamal', 'Uut Permatasari'
        ];
        
        for ($i = 1; $i <= $total_siswa; $i++) {
            $nama = $nama_pool[array_rand($nama_pool)] . ' ' . chr(65 + rand(0, 25));
            
            $user = User::create([
                'nama' => $nama,
                'email' => 'extra' . str_pad($i, 3, '0', STR_PAD_LEFT) . '@test.com',
                'password' => Hash::make('password'),
                'role' => 'pendaftar',
                'aktif' => 1
            ]);

            $status = ['SUBMIT', 'ADM_PASS', 'PAID'][array_rand(['SUBMIT', 'ADM_PASS', 'PAID'])];
            $pendaftar = Pendaftar::create([
                'user_id' => $user->id,
                'no_pendaftaran' => 'PPDB' . date('Y') . str_pad($existing_count + $i, 4, '0', STR_PAD_LEFT),
                'jurusan_id' => $jurusans->random()->id,
                'gelombang_id' => $gelombangs->random()->id,
                'status' => $status,
                'tanggal_daftar' => now()->subDays(rand(1, 90))
            ]);

            // Minimal data creation for performance
            PendaftarDataSiswa::create([
                'pendaftar_id' => $pendaftar->id,
                'nama' => $nama,
                'nisn' => str_pad($existing_count + $i, 10, '0', STR_PAD_LEFT),
                'nik' => '32' . str_pad($existing_count + $i, 14, '0', STR_PAD_LEFT),
                'tmp_lahir' => 'Jakarta',
                'tgl_lahir' => '2008-01-01',
                'jk' => rand(0, 1) ? 'L' : 'P',
                'alamat' => 'Jl. Test No. ' . $i,
                'wilayah_id' => rand(1, 5)
            ]);

            if (rand(1, 100) <= 40) { // 40% chance for payment
                Pembayaran::create([
                    'pendaftar_id' => $pendaftar->id,
                    'jenis_pembayaran' => 'LUNAS',
                    'total_biaya' => 500000,
                    'jumlah_bayar' => 500000,
                    'sisa_bayar' => 0,
                    'tanggal_bayar' => now()->subDays(rand(1, 30)),
                    'bank_tujuan' => 'BRI',
                    'status' => 'VERIFIED',
                    'bukti_transfer' => 'bukti_' . $pendaftar->no_pendaftaran . '.jpg'
                ]);
            }
        }

        $this->command->info($total_siswa . ' data dummy tambahan berhasil dibuat!');
    }
}