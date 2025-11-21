<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\Wilayah;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        // Users sudah dibuat di DemoUsersSeeder, skip bagian ini

        // Jurusan sesuai spesifikasi
        $jurusans = [
            ['kode' => 'PPLG', 'nama' => 'Pengembangan Perangkat Lunak dan Gim', 'kuota' => 72],
            ['kode' => 'DKV', 'nama' => 'Desain Komunikasi Visual', 'kuota' => 36],
            ['kode' => 'ANM', 'nama' => 'Animasi', 'kuota' => 36],
            ['kode' => 'PMR', 'nama' => 'Pemasaran', 'kuota' => 36],
            ['kode' => 'AKT', 'nama' => 'Akuntansi', 'kuota' => 36]
        ];

        foreach ($jurusans as $jurusan) {
            Jurusan::create($jurusan);
        }

        // Gelombang sesuai spesifikasi
        $gelombangs = [
            [
                'nama' => 'Gelombang 1',
                'tahun' => date('Y'),
                'tgl_mulai' => date('Y') . '-01-01',
                'tgl_selesai' => date('Y') . '-03-31',
                'biaya_daftar' => 500000
            ],
            [
                'nama' => 'Gelombang 2',
                'tahun' => date('Y'),
                'tgl_mulai' => date('Y') . '-04-01',
                'tgl_selesai' => date('Y') . '-06-30',
                'biaya_daftar' => 500000
            ],
            [
                'nama' => 'Gelombang 3',
                'tahun' => date('Y'),
                'tgl_mulai' => date('Y') . '-07-01',
                'tgl_selesai' => date('Y') . '-08-31',
                'biaya_daftar' => 500000
            ]
        ];

        foreach ($gelombangs as $gelombang) {
            Gelombang::create($gelombang);
        }

        // Wilayah sesuai spesifikasi
        $wilayahs = [
            ['provinsi' => 'Jawa Barat', 'kabupaten' => 'Bandung', 'kecamatan' => 'Coblong', 'kelurahan' => 'Dago', 'kodepos' => '40135'],
            ['provinsi' => 'Jawa Barat', 'kabupaten' => 'Bandung', 'kecamatan' => 'Sukasari', 'kelurahan' => 'Geger Kalong', 'kodepos' => '40153'],
            ['provinsi' => 'Jawa Barat', 'kabupaten' => 'Cimahi', 'kecamatan' => 'Cimahi Utara', 'kelurahan' => 'Citeureup', 'kodepos' => '40512'],
            ['provinsi' => 'Jawa Barat', 'kabupaten' => 'Bandung Barat', 'kecamatan' => 'Lembang', 'kelurahan' => 'Lembang', 'kodepos' => '40391'],
            ['provinsi' => 'Jawa Barat', 'kabupaten' => 'Sumedang', 'kecamatan' => 'Sumedang Utara', 'kelurahan' => 'Kotakaler', 'kodepos' => '45323']
        ];

        foreach ($wilayahs as $wilayah) {
            Wilayah::create($wilayah);
        }
    }
}
