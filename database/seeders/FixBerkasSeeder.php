<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pendaftar;
use App\Models\PendaftarBerkas;

class FixBerkasSeeder extends Seeder
{
    public function run()
    {
        $correctBerkas = ['ijazah', 'rapor', 'kip', 'kks', 'akta', 'kk', 'foto'];
        $pendaftars = Pendaftar::all();

        foreach ($pendaftars as $pendaftar) {
            $existingBerkas = $pendaftar->berkas->pluck('jenis_berkas')->toArray();
            
            // Hapus berkas yang tidak diperlukan (ktp, skhun)
            PendaftarBerkas::where('pendaftar_id', $pendaftar->id)
                ->whereIn('jenis_berkas', ['ktp', 'skhun'])
                ->delete();
            
            // Tambahkan berkas yang hilang
            foreach ($correctBerkas as $jenis) {
                if (!in_array($jenis, $existingBerkas)) {
                    PendaftarBerkas::create([
                        'pendaftar_id' => $pendaftar->id,
                        'jenis_berkas' => $jenis,
                        'status' => 'pending'
                    ]);
                }
            }
        }
        
        $this->command->info('Berkas telah diperbaiki sesuai kebutuhan: ijazah, rapor, KIP (opsional), KKS, akta, KK, pas foto.');
    }
}