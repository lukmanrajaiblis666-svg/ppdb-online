<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tanggal_daftar',
        'no_pendaftaran',
        'gelombang_id',
        'jurusan_id',
        'status',
        'status_berkas',
        'status_pembayaran',
        'status_penerimaan',
        'tgl_keputusan',
        'user_keputusan',
        'user_verifikasi_adm',
        'tgl_verifikasi_adm',
        'user_verifikasi_payment',
        'tgl_verifikasi_payment'
    ];

    protected $casts = [
        'tanggal_daftar' => 'datetime',
        'tgl_verifikasi_adm' => 'datetime',
        'tgl_verifikasi_payment' => 'datetime',
        'tgl_keputusan' => 'datetime'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gelombang()
    {
        return $this->belongsTo(Gelombang::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function dataSiswa()
    {
        return $this->hasOne(PendaftarDataSiswa::class);
    }

    public function dataOrtu()
    {
        return $this->hasOne(PendaftarDataOrtu::class);
    }

    public function asalSekolah()
    {
        return $this->hasOne(PendaftarAsalSekolah::class);
    }

    public function berkas()
    {
        return $this->hasMany(PendaftarBerkas::class);
    }

    // Helper method untuk cek kelengkapan berkas
    public function getBerkasCompletenessAttribute()
    {
        $requiredBerkas = ['ktp', 'kk', 'ijazah', 'foto'];
        $approvedBerkas = $this->berkas->where('status', 'approved')->pluck('jenis_berkas')->toArray();
        return count(array_intersect($requiredBerkas, $approvedBerkas));
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    // Helper methods untuk status
    public function getStatusTextAttribute()
    {
        $statuses = [
            'SUBMIT' => 'Menunggu Verifikasi',
            'ADM_PASS' => 'Lulus Administrasi',
            'ADM_REJECT' => 'Tolak Administrasi', 
            'PAID' => 'Sudah Bayar',
            'LULUS' => 'Lulus Seleksi',
            'TIDAK_LULUS' => 'Tidak Lulus',
            'CADANGAN' => 'Cadangan'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function isSubmitted()
    {
        return $this->status === 'SUBMIT';
    }

    public function isLulusAdministrasi()
    {
        return $this->status === 'ADM_PASS';
    }

    public function isPaid()
    {
        return $this->status === 'PAID';
    }
}