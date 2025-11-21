<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pendaftar;
use App\Models\PendaftarBerkas;

class BerkasDummySeeder extends Seeder
{
    public function run()
    {
        $pendaftars = Pendaftar::all();
        $jenisBerkas = ['ktp', 'kk', 'ijazah', 'foto'];
        $statuses = ['pending', 'approved', 'rejected'];

        foreach ($pendaftars as $pendaftar) {
            foreach ($jenisBerkas as $jenis) {
                PendaftarBerkas::create([
                    'pendaftar_id' => $pendaftar->id,
                    'jenis_berkas' => $jenis,
                    'nama_file' => $jenis . '_' . $pendaftar->no_pendaftaran . '.pdf',
                    'file_path' => 'berkas/' . $jenis . '_' . $pendaftar->no_pendaftaran . '.pdf',
                    'ukuran_kb' => rand(100, 2000),
                    'status' => $statuses[array_rand($statuses)],
                    'catatan' => rand(0, 1) ? 'Berkas ' . $jenis . ' sudah sesuai' : null,
                ]);
            }
        }
    }
}