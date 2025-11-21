<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    use HasFactory;

    protected $fillable = [
        'provinsi',
        'kabupaten',
        'kecamatan',
        'kelurahan',
        'kodepos'
    ];

    public function getNamaAttribute()
    {
        return $this->kelurahan . ', ' . $this->kecamatan . ', ' . $this->kabupaten;
    }
}