<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pendaftar;
use App\Models\Jurusan;
use App\Models\Gelombang;
use Illuminate\Support\Facades\Hash;

class SimpleDummySeeder extends Seeder
{
    public function run()
    {
        $jurusans = Jurusan::all();
        $gelombangs = Gelombang::all();
        
        if ($jurusans->isEmpty() || $gelombangs->isEmpty()) {
            $this->command->error('Pastikan data jurusan dan gelombang sudah ada!');
            return;
        }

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

            // Create pendaftar
            Pendaftar::create([
                'user_id' => $user->id,
                'no_pendaftaran' => 'PPDB' . date('Y') . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'jurusan_id' => $jurusans->random()->id,
                'gelombang_id' => $gelombangs->random()->id,
                'status' => $status_list[array_rand($status_list)],
                'tanggal_daftar' => now()->subDays(rand(1, 30))
            ]);
        }

        $this->command->info('20 data dummy pendaftar berhasil dibuat!');
    }
}