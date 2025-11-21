<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pendaftar;
use App\Models\PendaftarBerkas;

class UpdateBerkasSeeder extends Seeder
{
    public function run()
    {
        $requiredBerkas = ['ktp', 'kk', 'ijazah', 'foto', 'rapor', 'skhun', 'akta'];
        $pendaftars = Pendaftar::all();

        foreach ($pendaftars as $pendaftar) {
            $existingBerkas = $pendaftar->berkas->pluck('jenis_berkas')->toArray();
            
            foreach ($requiredBerkas as $jenis) {
                if (!in_array($jenis, $existingBerkas)) {
                    PendaftarBerkas::create([
                        'pendaftar_id' => $pendaftar->id,
                        'jenis_berkas' => $jenis,
                        'status' => 'pending'
                    ]);
                }
            }
        }
        
        $this->command->info('Berkas yang hilang telah ditambahkan untuk semua pendaftar.');
    }
}