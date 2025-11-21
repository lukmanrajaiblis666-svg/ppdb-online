<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'pendaftar_id',
        'jenis_pembayaran',
        'total_biaya',
        'jumlah_bayar',
        'sisa_bayar',
        'status',
        'bukti_transfer',
        'bank_tujuan',
        'keterangan',
        'tanggal_bayar'
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}