<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wilayah;

class WilayahSeeder extends Seeder
{
    public function run()
    {
        Wilayah::create([
            'provinsi' => 'Default',
            'kabupaten' => 'Default',
            'kecamatan' => 'Default',
            'kelurahan' => 'Default',
            'kodepos' => '00000'
        ]);
    }
}