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

class MassiveDummySeeder extends Seeder
{
    public function run()
    {
        $jurusans = Jurusan::all();
        $gelombangs = Gelombang::all();
        
        if ($jurusans->isEmpty() || $gelombangs->isEmpty()) {
            $this->command->error('Pastikan data jurusan dan gelombang sudah ada!');
            return;
        }

        $kota_list = ['Bandung', 'Cimahi', 'Bekasi', 'Bogor', 'Depok', 'Sukabumi', 'Tasikmalaya', 'Cirebon', 'Garut', 'Subang', 'Karawang', 'Purwakarta', 'Cianjur', 'Majalengka', 'Sumedang', 'Indramayu', 'Kuningan', 'Banjar'];
        $status_list = ['SUBMIT', 'ADM_PASS', 'PAID'];
        
        $nama_siswa = [
            // Nama Laki-laki
            'Ahmad Rizki Pratama', 'Budi Santoso', 'Eko Prasetyo', 'Gilang Ramadhan', 'Indra Gunawan', 
            'Kevin Ananda', 'Muhammad Fadil', 'Oscar Wijaya', 'Qori Alamsyah', 'Surya Pratama',
            'Dimas Aditya', 'Fajar Nugraha', 'Hendra Wijaya', 'Irfan Maulana', 'Joko Susilo',
            'Lukman Hakim', 'Nanda Pratama', 'Rizky Firmansyah', 'Taufik Hidayat', 'Wahyu Setiawan',
            'Aldi Rahman', 'Bayu Saputra', 'Candra Kirana', 'Doni Setiawan', 'Erick Thohir',
            'Faisal Ahmad', 'Galih Permana', 'Haris Gunawan', 'Ivan Kurniawan', 'Jihan Maulana',
            'Krisna Wijaya', 'Luthfi Hakim', 'Maulana Yusuf', 'Naufal Rizki', 'Oka Mahendra',
            'Pandu Winata', 'Qadri Fauzan', 'Reza Pahlevi', 'Satria Budi', 'Teguh Santoso',
            
            // Nama Perempuan  
            'Siti Nurhaliza', 'Dewi Sartika', 'Fitri Handayani', 'Hana Pertiwi', 'Jihan Aulia',
            'Lestari Wulandari', 'Nadia Putri', 'Putri Maharani', 'Rina Safitri', 'Tania Sari',
            'Ayu Lestari', 'Bella Safira', 'Citra Dewi', 'Diana Sari', 'Eka Putri',
            'Fira Amelia', 'Gita Permata', 'Hesti Rahayu', 'Intan Sari', 'Julia Kartika',
            'Kirana Dewi', 'Laras Sati', 'Maya Indira', 'Novi Anggraini', 'Olivia Rahma',
            'Priska Wulan', 'Qonita Zahra', 'Ratna Sari', 'Sari Indah', 'Tiara Putri',
            'Ulfa Khoiriyah', 'Vina Melati', 'Wulan Dari', 'Xenia Putri', 'Yuni Astuti',
            'Zahra Amalia', 'Anisa Rahman', 'Bunga Citra', 'Cinta Lestari', 'Dinda Sari',
            'Elsa Permata', 'Farah Diba', 'Gina Maharani', 'Hilda Putri', 'Ira Wulandari',
            'Jasmine Sari', 'Kania Dewi', 'Linda Sari', 'Mira Cantika', 'Nina Rahayu',
            'Olla Ramona', 'Prita Sari', 'Queen Latifa', 'Rara Jonggrang', 'Sinta Dewi',
            'Tika Sari', 'Uma Sekaran', 'Vera Lestari', 'Winda Sari', 'Yola Permata'
        ];

        $sekolah_asal = [
            'SMP Negeri 1', 'SMP Negeri 2', 'SMP Negeri 3', 'SMP Negeri 4', 'SMP Negeri 5',
            'SMP Negeri 10', 'SMP Negeri 15', 'SMP Negeri 20', 'SMP Negeri 25', 'SMP Negeri 30',
            'SMP Islam Al-Azhar', 'SMP Muhammadiyah', 'SMP Al-Irsyad', 'SMP Daarut Tauhiid',
            'SMP BPI 1', 'SMP BPI 2', 'SMP Pasundan', 'SMP Kartika', 'SMP Taruna Bakti',
            'SMP Santa Angela', 'SMP Santo Aloysius', 'SMP Kristen', 'SMP Advent',
            'SMP Labschool', 'SMP Pembangunan', 'SMP Telkom', 'SMP ITB', 'SMP Unpad'
        ];

        $pekerjaan_ortu = ['PNS', 'TNI/Polri', 'Swasta', 'Wiraswasta', 'Petani', 'Pedagang', 'Guru', 'Dokter', 'Perawat', 'Buruh', 'Sopir', 'Tukang', 'IRT'];

        $total_siswa = 150; // Tambah jadi 150 siswa
        
        for ($i = 1; $i <= $total_siswa; $i++) {
            $nama = $nama_siswa[array_rand($nama_siswa)];
            $kota_siswa = $kota_list[array_rand($kota_list)];
            $jk = (strpos($nama, 'Siti') !== false || strpos($nama, 'Dewi') !== false || 
                   strpos($nama, 'Fitri') !== false || strpos($nama, 'Hana') !== false ||
                   strpos($nama, 'Ayu') !== false || strpos($nama, 'Bella') !== false ||
                   strpos($nama, 'Citra') !== false || strpos($nama, 'Diana') !== false ||
                   strpos($nama, 'Eka') !== false || strpos($nama, 'Fira') !== false ||
                   in_array($nama, ['Jihan Aulia', 'Lestari Wulandari', 'Nadia Putri', 'Putri Maharani', 'Rina Safitri', 'Tania Sari'])) ? 'P' : 'L';

            // Create user
            $user = User::create([
                'nama' => $nama,
                'email' => 'siswa' . str_pad($i + 20, 3, '0', STR_PAD_LEFT) . '@test.com',
                'password' => Hash::make('password'),
                'role' => 'pendaftar',
                'aktif' => 1
            ]);

            // Create pendaftar
            $status = $status_list[array_rand($status_list)];
            $pendaftar = Pendaftar::create([
                'user_id' => $user->id,
                'no_pendaftaran' => 'PPDB' . date('Y') . str_pad($i + 20, 4, '0', STR_PAD_LEFT),
                'jurusan_id' => $jurusans->random()->id,
                'gelombang_id' => $gelombangs->random()->id,
                'status' => $status,
                'tanggal_daftar' => now()->subDays(rand(1, 60))
            ]);

            // Create data siswa
            PendaftarDataSiswa::create([
                'pendaftar_id' => $pendaftar->id,
                'nama' => $nama,
                'nisn' => '00' . str_pad($i + 20, 8, '0', STR_PAD_LEFT),
                'nik' => '32' . str_pad($i + 20, 14, '0', STR_PAD_LEFT),
                'tmp_lahir' => $kota_list[array_rand($kota_list)],
                'tgl_lahir' => '200' . rand(7, 9) . '-' . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
                'jk' => $jk,
                'alamat' => 'Jl. ' . ['Merdeka', 'Sudirman', 'Thamrin', 'Gatot Subroto', 'Ahmad Yani', 'Diponegoro', 'Veteran', 'Pemuda', 'Asia Afrika', 'Braga'][array_rand(['Merdeka', 'Sudirman', 'Thamrin', 'Gatot Subroto', 'Ahmad Yani', 'Diponegoro', 'Veteran', 'Pemuda', 'Asia Afrika', 'Braga'])] . ' No. ' . rand(1, 200) . ', ' . $kota_siswa,
                'wilayah_id' => rand(1, 5)
            ]);

            // Create data ortu
            PendaftarDataOrtu::create([
                'pendaftar_id' => $pendaftar->id,
                'nama_ayah' => ($jk == 'L' ? 'Bapak ' : 'Bapak ') . explode(' ', $nama)[0],
                'pekerjaan_ayah' => $pekerjaan_ortu[array_rand($pekerjaan_ortu)],
                'hp_ayah' => '08' . rand(1, 9) . str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                'nama_ibu' => ($jk == 'L' ? 'Ibu ' : 'Ibu ') . ['Siti', 'Dewi', 'Sri', 'Rina', 'Maya', 'Lina', 'Dina', 'Tina'][array_rand(['Siti', 'Dewi', 'Sri', 'Rina', 'Maya', 'Lina', 'Dina', 'Tina'])],
                'pekerjaan_ibu' => $pekerjaan_ortu[array_rand($pekerjaan_ortu)],
                'hp_ibu' => '08' . rand(1, 9) . str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT)
            ]);

            // Create asal sekolah
            PendaftarAsalSekolah::create([
                'pendaftar_id' => $pendaftar->id,
                'npsn' => '2032' . str_pad($i + 20, 4, '0', STR_PAD_LEFT),
                'nama_sekolah' => $sekolah_asal[array_rand($sekolah_asal)] . ' ' . $kota_siswa,
                'kabupaten' => $kota_siswa,
                'nilai_rata' => rand(7500, 9500) / 100 // 75.00 - 95.00
            ]);

            // Create pembayaran for some students (60% chance)
            if (in_array($status, ['ADM_PASS', 'PAID']) && rand(1, 100) <= 60) {
                $jenis_bayar = ['DP', 'LUNAS', 'CICIL'][array_rand(['DP', 'LUNAS', 'CICIL'])];
                $total_biaya = 500000;
                $jumlah_bayar = $jenis_bayar == 'LUNAS' ? $total_biaya : ($jenis_bayar == 'DP' ? 100000 : rand(150000, 400000));
                
                Pembayaran::create([
                    'pendaftar_id' => $pendaftar->id,
                    'jenis_pembayaran' => $jenis_bayar,
                    'total_biaya' => $total_biaya,
                    'jumlah_bayar' => $jumlah_bayar,
                    'sisa_bayar' => $total_biaya - $jumlah_bayar,
                    'tanggal_bayar' => now()->subDays(rand(1, 30)),
                    'bank_tujuan' => ['BRI', 'BCA', 'MANDIRI', 'BNI', 'CIMB'][array_rand(['BRI', 'BCA', 'MANDIRI', 'BNI', 'CIMB'])],
                    'status' => $status === 'PAID' ? 'VERIFIED' : ['PENDING', 'VERIFIED'][array_rand(['PENDING', 'VERIFIED'])],
                    'bukti_transfer' => 'bukti_' . $pendaftar->no_pendaftaran . '.jpg'
                ]);
            }
        }

        $this->command->info($total_siswa . ' data dummy pendaftar tambahan berhasil dibuat!');
    }
}