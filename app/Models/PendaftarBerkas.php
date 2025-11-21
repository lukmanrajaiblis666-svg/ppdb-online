<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftarBerkas extends Model
{
    use HasFactory;

    protected $table = 'pendaftar_berkas';

    protected $fillable = [
        'pendaftar_id',
        'jenis_berkas',
        'nama_file',
        'file_path',
        'ukuran_kb',
        'status',
        'catatan',
        'verified_by',
        'verified_at'
    ];

    protected $casts = [
        'ukuran_kb' => 'decimal:2',
        'verified_at' => 'datetime'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}