<?php

namespace App\Exports;

use App\Models\Pendaftar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PetaSebaranExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Pendaftar::with(['dataSiswa', 'jurusan', 'user']);
        
        if (!empty($this->filters['jurusan'])) {
            $query->where('jurusan_id', $this->filters['jurusan']);
        }
        
        if (!empty($this->filters['kecamatan'])) {
            $query->whereHas('user', function($q) {
                $q->where('kecamatan', $this->filters['kecamatan']);
            })->orWhereHas('dataSiswa', function($q) {
                $q->where('kecamatan', $this->filters['kecamatan']);
            });
        }
        
        if (!empty($this->filters['kelurahan'])) {
            $query->whereHas('user', function($q) {
                $q->where('kelurahan', $this->filters['kelurahan']);
            })->orWhereHas('dataSiswa', function($q) {
                $q->where('kelurahan', $this->filters['kelurahan']);
            });
        }
        
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No Pendaftaran',
            'Nama',
            'Jurusan',
            'Kecamatan',
            'Kelurahan',
            'Status',
            'Latitude',
            'Longitude',
            'Tanggal Daftar'
        ];
    }

    public function map($pendaftar): array
    {
        return [
            $pendaftar->no_pendaftaran,
            $pendaftar->dataSiswa->nama ?? 'N/A',
            $pendaftar->jurusan->nama ?? 'N/A',
            $pendaftar->user->kecamatan ?? ($pendaftar->dataSiswa->kecamatan ?? 'N/A'),
            $pendaftar->user->kelurahan ?? ($pendaftar->dataSiswa->kelurahan ?? 'N/A'),
            $pendaftar->status === 'PAID' ? 'Sudah Bayar' : ($pendaftar->status === 'ADM_PASS' ? 'Lulus Adm' : 'Pending'),
            $pendaftar->user->latitude ?? ($pendaftar->dataSiswa->latitude ?? ''),
            $pendaftar->user->longitude ?? ($pendaftar->dataSiswa->longitude ?? ''),
            $pendaftar->created_at->format('d/m/Y H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}