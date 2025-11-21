<?php

namespace App\Exports;

use App\Models\Pendaftar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PendaftarExport implements FromCollection, WithHeadings, WithMapping
{
    protected $dari_tanggal;
    protected $sampai_tanggal;

    public function __construct($dari_tanggal = null, $sampai_tanggal = null)
    {
        $this->dari_tanggal = $dari_tanggal;
        $this->sampai_tanggal = $sampai_tanggal;
    }

    public function collection()
    {
        return Pendaftar::with(['user', 'jurusan', 'gelombang', 'dataSiswa'])
            ->when($this->dari_tanggal, function($query) {
                return $query->whereDate('created_at', '>=', $this->dari_tanggal);
            })
            ->when($this->sampai_tanggal, function($query) {
                return $query->whereDate('created_at', '<=', $this->sampai_tanggal);
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No Pendaftaran',
            'Nama Lengkap',
            'Email',
            'No HP',
            'Alamat',
            'Kota',
            'Jurusan',
            'Gelombang',
            'Status',
            'Tanggal Daftar'
        ];
    }

    public function map($pendaftar): array
    {
        return [
            $pendaftar->no_pendaftaran ?? '-',
            $pendaftar->dataSiswa->nama ?? $pendaftar->user->nama ?? '-',
            $pendaftar->user->email ?? '-',
            $pendaftar->dataSiswa->hp ?? $pendaftar->user->hp ?? '-',
            $pendaftar->dataSiswa->alamat ?? $pendaftar->user->alamat ?? '-',
            $pendaftar->dataSiswa->kota ?? $pendaftar->user->kota ?? '-',
            $pendaftar->jurusan->nama ?? '-',
            $pendaftar->gelombang->nama ?? '-',
            $this->getStatusText($pendaftar->status),
            $pendaftar->created_at->format('d/m/Y H:i')
        ];
    }

    private function getStatusText($status)
    {
        $statusMap = [
            'DRAFT' => 'Draft',
            'SUBMITTED' => 'Disubmit',
            'ADM_PASS' => 'Lulus Administrasi',
            'ADM_REJECT' => 'Ditolak Administrasi',
            'PAID' => 'Sudah Bayar',
            'REJECT_PAYMENT' => 'Pembayaran Ditolak',
            'LULUS' => 'Lulus Seleksi',
            'TIDAK_LULUS' => 'Tidak Lulus'
        ];

        return $statusMap[$status] ?? $status;
    }
}