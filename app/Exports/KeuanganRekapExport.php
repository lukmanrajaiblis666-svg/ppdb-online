<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\DB;

class KeuanganRekapExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function collection()
    {
        $rekap_gelombang = DB::table('pembayaran')
            ->join('pendaftars', 'pembayaran.pendaftar_id', '=', 'pendaftars.id')
            ->join('gelombangs', 'pendaftars.gelombang_id', '=', 'gelombangs.id')
            ->where('pembayaran.status', 'VERIFIED')
            ->select('gelombangs.nama', DB::raw('SUM(pembayaran.jumlah_bayar) as total'), DB::raw('COUNT(*) as jumlah'))
            ->groupBy('gelombangs.id', 'gelombangs.nama')
            ->get();

        $rekap_jurusan = DB::table('pembayaran')
            ->join('pendaftars', 'pembayaran.pendaftar_id', '=', 'pendaftars.id')
            ->join('jurusans', 'pendaftars.jurusan_id', '=', 'jurusans.id')
            ->where('pembayaran.status', 'VERIFIED')
            ->select('jurusans.nama', DB::raw('SUM(pembayaran.jumlah_bayar) as total'), DB::raw('COUNT(*) as jumlah'))
            ->groupBy('jurusans.id', 'jurusans.nama')
            ->get();

        $data = collect();
        
        // Header Gelombang
        $data->push(['REKAP PER GELOMBANG', '', '']);
        $data->push(['Gelombang', 'Jumlah Siswa', 'Total Pemasukan']);
        
        foreach ($rekap_gelombang as $item) {
            $data->push([
                $item->nama,
                $item->jumlah . ' siswa',
                'Rp ' . number_format($item->total, 0, ',', '.')
            ]);
        }
        
        $data->push([
            'TOTAL GELOMBANG',
            $rekap_gelombang->sum('jumlah') . ' siswa',
            'Rp ' . number_format($rekap_gelombang->sum('total'), 0, ',', '.')
        ]);
        
        $data->push(['', '', '']); // Empty row
        
        // Header Jurusan
        $data->push(['REKAP PER JURUSAN', '', '']);
        $data->push(['Jurusan', 'Jumlah Siswa', 'Total Pemasukan']);
        
        foreach ($rekap_jurusan as $item) {
            $data->push([
                $item->nama,
                $item->jumlah . ' siswa',
                'Rp ' . number_format($item->total, 0, ',', '.')
            ]);
        }
        
        $data->push([
            'TOTAL JURUSAN',
            $rekap_jurusan->sum('jumlah') . ' siswa',
            'Rp ' . number_format($rekap_jurusan->sum('total'), 0, ',', '.')
        ]);

        return $data;
    }

    public function headings(): array
    {
        return [
            'REKAP KEUANGAN PPDB ' . date('Y'),
            'Tanggal: ' . date('d/m/Y H:i'),
            ''
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            2 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Rekap Keuangan';
    }
}