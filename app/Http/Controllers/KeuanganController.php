<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pendaftar;
use App\Models\Gelombang;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeuanganController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $stats = [
            'pending_verifikasi' => Pembayaran::where('status', 'PENDING')->count(),
            'total_pemasukan' => Pembayaran::where('status', 'VERIFIED')->sum('jumlah_bayar'),
            'verified_today' => Pembayaran::where('status', 'VERIFIED')->whereDate('updated_at', today())->count(),
            'total_tagihan' => Pendaftar::whereIn('status', ['ADM_PASS', 'PAID'])->count() * 5500000,
        ];

        return view('keuangan.dashboard', compact('stats'));
    }

    public function verifikasiPembayaran(Request $request)
    {
        $query = Pembayaran::with(['pendaftar.dataSiswa', 'pendaftar.user', 'pendaftar.jurusan', 'pendaftar.gelombang']);
        
        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'PENDING');
        }
        
        // Filter by search
        if ($request->search) {
            $search = $request->search;
            $query->whereHas('pendaftar', function($q) use ($search) {
                $q->where('no_pendaftaran', 'like', "%{$search}%")
                  ->orWhereHas('dataSiswa', function($q2) use ($search) {
                      $q2->where('nama', 'like', "%{$search}%");
                  });
            });
        }
        
        $pembayarans = $query->orderBy('created_at', 'desc')->paginate(20);
        $pembayarans->appends($request->query());
        
        return view('keuangan.verifikasi-pembayaran', compact('pembayarans'));
    }

    public function updatePembayaran(Request $request, $pembayaranId)
    {
        $request->validate([
            'status' => 'required|in:VERIFIED,REJECTED',
            'alasan' => 'required_if:status,REJECTED|string|max:255'
        ]);

        try {
            $pembayaran = Pembayaran::with('pendaftar')->findOrFail($pembayaranId);
            
            $pembayaran->update([
                'status' => $request->status,
                'keterangan' => $request->status === 'REJECTED' ? $request->alasan : $pembayaran->keterangan,
                'verified_by' => auth()->user()->nama ?? auth()->user()->name ?? auth()->user()->email,
                'verified_at' => now()
            ]);

            if ($request->status === 'VERIFIED' && $pembayaran->pendaftar) {
                $pembayaran->pendaftar->update([
                    'status' => 'PAID',
                    'user_verifikasi_payment' => auth()->user()->nama ?? auth()->user()->name ?? auth()->user()->email,
                    'tgl_verifikasi_payment' => now(),
                ]);
            }

            // Log aktivitas
            if (class_exists('\App\Models\LogAktivitas')) {
                \App\Models\LogAktivitas::create([
                    'user_id' => auth()->id(),
                    'aktivitas' => 'Verifikasi Pembayaran',
                    'deskripsi' => "Verifikasi pembayaran {$pembayaran->pendaftar->no_pendaftaran} - Status: {$request->status}",
                    'waktu' => now(),
                    'data' => json_encode([
                        'pembayaran_id' => $pembayaran->id,
                        'pendaftar_id' => $pembayaran->pendaftar_id,
                        'status' => $request->status,
                        'alasan' => $request->alasan ?? null
                    ])
                ]);
            }

            $message = $request->status === 'VERIFIED' ? 'Pembayaran berhasil diverifikasi!' : 'Pembayaran ditolak!';
            return back()->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Error updating pembayaran: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui pembayaran: ' . $e->getMessage());
        }
    }

    public function rekapKeuangan(Request $request)
    {
        $gelombangs = Gelombang::all();
        $jurusans = Jurusan::all();
        
        // Base query
        $baseQuery = DB::table('pembayaran')
            ->join('pendaftars', 'pembayaran.pendaftar_id', '=', 'pendaftars.id')
            ->where('pembayaran.status', 'VERIFIED');
            
        // Filter by date range
        if ($request->dari_tanggal) {
            $baseQuery->whereDate('pembayaran.created_at', '>=', $request->dari_tanggal);
        }
        if ($request->sampai_tanggal) {
            $baseQuery->whereDate('pembayaran.created_at', '<=', $request->sampai_tanggal);
        }
        
        // Rekap per gelombang
        $rekap_gelombang = (clone $baseQuery)
            ->join('gelombangs', 'pendaftars.gelombang_id', '=', 'gelombangs.id')
            ->select('gelombangs.nama', 'gelombangs.biaya_daftar', DB::raw('SUM(pembayaran.jumlah_bayar) as total'), DB::raw('COUNT(*) as jumlah'))
            ->groupBy('gelombangs.id', 'gelombangs.nama', 'gelombangs.biaya_daftar')
            ->get();

        // Rekap per jurusan
        $rekap_jurusan = (clone $baseQuery)
            ->join('jurusans', 'pendaftars.jurusan_id', '=', 'jurusans.id')
            ->select('jurusans.kode', 'jurusans.nama', DB::raw('SUM(pembayaran.jumlah_bayar) as total'), DB::raw('COUNT(*) as jumlah'))
            ->groupBy('jurusans.id', 'jurusans.kode', 'jurusans.nama')
            ->get();
            
        // Rekap per periode (bulanan)
        $rekap_periode = (clone $baseQuery)
            ->select(
                DB::raw('YEAR(pembayaran.created_at) as tahun'),
                DB::raw('MONTH(pembayaran.created_at) as bulan'),
                DB::raw('SUM(pembayaran.jumlah_bayar) as total'),
                DB::raw('COUNT(*) as jumlah')
            )
            ->groupBy(DB::raw('YEAR(pembayaran.created_at)'), DB::raw('MONTH(pembayaran.created_at)'))
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        return view('keuangan.rekap-keuangan', compact('rekap_gelombang', 'rekap_jurusan', 'rekap_periode', 'gelombangs', 'jurusans'));
    }

    public function exportRekap(Request $request)
    {
        $type = $request->get('type', 'excel');
        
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
        
        if ($type === 'pdf') {
            return view('keuangan.rekap-pdf', compact('rekap_gelombang', 'rekap_jurusan'));
        }
        
        if ($type === 'excel') {
            return $this->exportToCSV($rekap_gelombang, $rekap_jurusan);
        }
        
        return back()->with('error', 'Tipe export tidak valid');
    }

    public function showBukti($filename)
    {
        $path = storage_path('app/public/pembayaran/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan');
        }
        
        return response()->file($path);
    }
    
    private function exportToCSV($rekap_gelombang, $rekap_jurusan)
    {
        $filename = 'rekap-keuangan-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($rekap_gelombang, $rekap_jurusan) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, ['REKAP KEUANGAN PPDB ' . date('Y')]);
            fputcsv($file, ['Tanggal: ' . date('d/m/Y H:i')]);
            fputcsv($file, ['']);
            
            // Rekap Gelombang
            fputcsv($file, ['REKAP PER GELOMBANG']);
            fputcsv($file, ['Gelombang', 'Jumlah Siswa', 'Total Pemasukan']);
            
            foreach ($rekap_gelombang as $item) {
                fputcsv($file, [
                    $item->nama,
                    $item->jumlah . ' siswa',
                    'Rp ' . number_format($item->total, 0, ',', '.')
                ]);
            }
            
            fputcsv($file, [
                'TOTAL GELOMBANG',
                $rekap_gelombang->sum('jumlah') . ' siswa',
                'Rp ' . number_format($rekap_gelombang->sum('total'), 0, ',', '.')
            ]);
            
            fputcsv($file, ['']);
            
            // Rekap Jurusan
            fputcsv($file, ['REKAP PER JURUSAN']);
            fputcsv($file, ['Jurusan', 'Jumlah Siswa', 'Total Pemasukan']);
            
            foreach ($rekap_jurusan as $item) {
                fputcsv($file, [
                    $item->nama,
                    $item->jumlah . ' siswa',
                    'Rp ' . number_format($item->total, 0, ',', '.')
                ]);
            }
            
            fputcsv($file, [
                'TOTAL JURUSAN',
                $rekap_jurusan->sum('jumlah') . ' siswa',
                'Rp ' . number_format($rekap_jurusan->sum('total'), 0, ',', '.')
            ]);
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}