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

class DummyPendaftarSeeder extends Seeder
{
    public function run()
    {
        $jurusans = Jurusan::all();
        $gelombangs = Gelombang::all();
        
        if ($jurusans->isEmpty() || $gelombangs->isEmpty()) {
            $this->command->error('Pastikan data jurusan dan gelombang sudah ada!');
            return;
        }

        $kota_list = ['Bandung', 'Cimahi', 'Bekasi', 'Bogor', 'Depok', 'Sukabumi', 'Tasikmalaya', 'Cirebon'];
        $status_list = ['SUBMIT', 'ADM_PASS', 'PAID'];
        
        $nama_siswa = [
            'Ahmad Rizki Pratama', 'Siti Nurhaliza', 'Budi Santoso', 'Dewi Sartika',
            'Eko Prasetyo', 'Fitri Handayani', 'Gilang Ramadhan', 'Hana Pertiwi',
            'Indra Gunawan', 'Jihan Aulia', 'Kevin Ananda', 'Lestari Wulandari',
            'Muhammad Fadil', 'Nadia Putri', 'Oscar Wijaya', 'Putri Maharani',
            'Qori Alamsyah', 'Rina Safitri', 'Surya Pratama', 'Tania Sari'
        ];

        foreach ($nama_siswa as $index => $nama) {
            // Create user
            $user = User::create([
                'nama' => $nama,
                'email' => 'siswa' . ($index + 1) . '@test.com',
                'password' => Hash::make('password'),
                'role' => 'pendaftar',
                'aktif' => 1
            ]);
            
            $kota_siswa = $kota_list[array_rand($kota_list)];

            // Create pendaftar
            $pendaftar = Pendaftar::create([
                'user_id' => $user->id,
                'no_pendaftaran' => 'PPDB' . date('Y') . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'jurusan_id' => $jurusans->random()->id,
                'gelombang_id' => $gelombangs->random()->id,
                'status' => $status_list[array_rand($status_list)],
                'tanggal_daftar' => now()->subDays(rand(1, 30))
            ]);

            // Create data siswa
            PendaftarDataSiswa::create([
                'pendaftar_id' => $pendaftar->id,
                'nama' => $nama,
                'nisn' => '00' . str_pad($index + 1, 8, '0', STR_PAD_LEFT),
                'nik' => '32' . str_pad($index + 1, 14, '0', STR_PAD_LEFT),
                'tmp_lahir' => $kota_list[array_rand($kota_list)],
                'tgl_lahir' => '2008-' . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
                'jk' => rand(0, 1) ? 'L' : 'P',
                'alamat' => 'Jl. Contoh No. ' . ($index + 1) . ', ' . $kota_siswa,
                'wilayah_id' => 1
            ]);

            // Create data ortu
            PendaftarDataOrtu::create([
                'pendaftar_id' => $pendaftar->id,
                'nama_ayah' => 'Bapak ' . explode(' ', $nama)[0],
                'pekerjaan_ayah' => ['PNS', 'Swasta', 'Wiraswasta', 'Petani'][array_rand(['PNS', 'Swasta', 'Wiraswasta', 'Petani'])],
                'hp_ayah' => '08' . str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                'nama_ibu' => 'Ibu ' . explode(' ', $nama)[0],
                'pekerjaan_ibu' => ['IRT', 'PNS', 'Swasta', 'Guru'][array_rand(['IRT', 'PNS', 'Swasta', 'Guru'])],
                'hp_ibu' => '08' . str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT)
            ]);

            // Create asal sekolah
            PendaftarAsalSekolah::create([
                'pendaftar_id' => $pendaftar->id,
                'npsn' => '2032' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'nama_sekolah' => 'SMP Negeri ' . rand(1, 50),
                'kabupaten' => $kota_siswa,
                'nilai_rata' => rand(75, 95) + (rand(0, 99) / 100)
            ]);

            // Create pembayaran for some students
            if (in_array($pendaftar->status, ['ADM_PASS', 'PAID'])) {
                Pembayaran::create([
                    'pendaftar_id' => $pendaftar->id,
                    'jenis_pembayaran' => 'LUNAS',
                    'total_biaya' => 500000,
                    'jumlah_bayar' => 500000,
                    'sisa_bayar' => 0,
                    'tanggal_bayar' => now()->subDays(rand(1, 15)),
                    'bank_tujuan' => 'BRI',
                    'status' => $pendaftar->status === 'PAID' ? 'VERIFIED' : 'PENDING',
                    'bukti_transfer' => 'bukti_' . $pendaftar->no_pendaftaran . '.jpg'
                ]);
            }
        }

        $this->command->info('20 data dummy pendaftar berhasil dibuat!');
    }
}