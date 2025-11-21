<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManajemenController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        try {
            // KPI Utama
            $total_pendaftar = Pendaftar::count();
            $total_kuota = Jurusan::sum('kuota') ?: 216;
            $terverifikasi = Pendaftar::whereIn('status', ['PAID', 'LULUS'])->count();
            $sudah_bayar = Pendaftar::where('status', 'PAID')->count();
            $lulus_seleksi = Pendaftar::where('status', 'LULUS')->count();
            
            $stats = [
                'total_pendaftar' => $total_pendaftar,
                'total_kuota' => $total_kuota,
                'rasio_pendaftar_kuota' => $total_kuota > 0 ? ($total_pendaftar / $total_kuota) * 100 : 0,
                'terverifikasi' => $terverifikasi,
                'rasio_terverifikasi' => $total_pendaftar > 0 ? ($terverifikasi / $total_pendaftar) * 100 : 0,
                'sudah_bayar' => $sudah_bayar,
                'lulus_seleksi' => $lulus_seleksi,
            ];

            // Tren harian (7 hari terakhir)
            $daily_stats = [];
            for($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $count = Pendaftar::whereDate('created_at', $date->toDateString())->count();
                $daily_stats[] = [
                    'tanggal' => $date->format('d M'),
                    'jumlah' => $count
                ];
            }

            // Komposisi asal wilayah dari user pendaftar
            $asal_sekolah_stats = User::where('role', 'pendaftar')
                ->whereNotNull('kota')
                ->select('kota', DB::raw('count(*) as jumlah'))
                ->groupBy('kota')
                ->orderBy('jumlah', 'desc')
                ->limit(5)
                ->get()
                ->map(function($item) {
                    return [
                        'wilayah' => $item->kota,
                        'jumlah' => $item->jumlah
                    ];
                })
                ->toArray();

            // Distribusi Jurusan dengan kuota
            $jurusan_stats = Jurusan::select('id', 'nama', 'kuota')
                ->withCount('pendaftars')
                ->get()
                ->map(function($jurusan) {
                    return [
                        'nama' => $jurusan->nama,
                        'jumlah' => $jurusan->pendaftars_count,
                        'kuota' => $jurusan->kuota,
                        'rasio' => $jurusan->kuota > 0 ? ($jurusan->pendaftars_count / $jurusan->kuota) * 100 : 0
                    ];
                })
                ->toArray();

            return view('manajemen.dashboard', compact('stats', 'daily_stats', 'asal_sekolah_stats', 'jurusan_stats'));
        } catch (\Exception $e) {
            \Log::error('Error in manajemen dashboard: ' . $e->getMessage());
            $stats = ['total_pendaftar' => 0, 'total_kuota' => 216, 'rasio_pendaftar_kuota' => 0, 'terverifikasi' => 0, 'rasio_terverifikasi' => 0, 'sudah_bayar' => 0, 'lulus_seleksi' => 0];
            $daily_stats = [];
            $asal_sekolah_stats = [];
            $jurusan_stats = [];
            return view('manajemen.dashboard', compact('stats', 'daily_stats', 'asal_sekolah_stats', 'jurusan_stats'));
        }
    }

    public function analisisDomisili()
    {
        try {
            $total_pendaftar = User::where('role', 'pendaftar')->count();
            
            $domisili_raw = User::where('role', 'pendaftar')
                ->whereNotNull('kota')
                ->select('kota', DB::raw('count(*) as jumlah'))
                ->groupBy('kota')
                ->orderBy('jumlah', 'desc')
                ->get();

            $domisili_stats = $domisili_raw->map(function($item) use ($total_pendaftar) {
                return [
                    'kota' => $item->kota,
                    'jumlah' => $item->jumlah,
                    'persentase' => $total_pendaftar > 0 ? ($item->jumlah / $total_pendaftar) * 100 : 0
                ];
            })->toArray();

            $kota_terbanyak = count($domisili_stats) > 0 ? $domisili_stats[0] : null;

            return view('manajemen.analisis-domisili', compact('total_pendaftar', 'domisili_stats', 'kota_terbanyak'));
        } catch (\Exception $e) {
            \Log::error('Error in analisis domisili: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data domisili');
        }
    }
    
    public function dataPendaftar(Request $request)
    {
        try {
            $query = Pendaftar::with(['user', 'jurusan', 'gelombang', 'dataSiswa', 'dataOrtu', 'asalSekolah']);
            
            if ($request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('no_pendaftaran', 'like', "%{$search}%")
                      ->orWhereHas('dataSiswa', function($q2) use ($search) {
                          $q2->where('nama', 'like', "%{$search}%");
                      })
                      ->orWhereHas('user', function($q3) use ($search) {
                          $q3->where('email', 'like', "%{$search}%");
                      });
                });
            }
            
            $pendaftars = $query->orderBy('created_at', 'desc')->paginate(20);
            return view('manajemen.data-pendaftar', compact('pendaftars'));
        } catch (\Exception $e) {
            \Log::error('Error in manajemen dataPendaftar: ' . $e->getMessage());
            return view('manajemen.data-pendaftar', ['pendaftars' => collect()]);
        }
    }
    
    public function detailPendaftar(Pendaftar $pendaftar)
    {
        $pendaftar->load(['user', 'dataSiswa', 'dataOrtu', 'asalSekolah', 'jurusan', 'gelombang']);
        return view('admin.detail-pendaftar', compact('pendaftar'));
    }

    public function printDashboard()
    {
        try {
            // KPI Utama - sama dengan dashboard utama
            $total_pendaftar = Pendaftar::count();
            $total_kuota = Jurusan::sum('kuota') ?: 216;
            $terverifikasi = Pendaftar::whereIn('status', ['PAID', 'LULUS'])->count();
            $sudah_bayar = Pendaftar::where('status', 'PAID')->count();
            $lulus_seleksi = Pendaftar::where('status', 'LULUS')->count();
            
            $stats = [
                'total_pendaftar' => $total_pendaftar,
                'total_kuota' => $total_kuota,
                'rasio_pendaftar_kuota' => $total_kuota > 0 ? ($total_pendaftar / $total_kuota) * 100 : 0,
                'terverifikasi' => $terverifikasi,
                'rasio_terverifikasi' => $total_pendaftar > 0 ? ($terverifikasi / $total_pendaftar) * 100 : 0,
                'sudah_bayar' => $sudah_bayar,
                'lulus_seleksi' => $lulus_seleksi,
            ];

            // Distribusi Jurusan dengan kuota
            $jurusan_stats = Jurusan::select('id', 'nama', 'kuota')
                ->withCount('pendaftars')
                ->get()
                ->map(function($jurusan) {
                    return [
                        'nama' => $jurusan->nama,
                        'jumlah' => $jurusan->pendaftars_count,
                        'kuota' => $jurusan->kuota,
                        'rasio' => $jurusan->kuota > 0 ? ($jurusan->pendaftars_count / $jurusan->kuota) * 100 : 0
                    ];
                })
                ->toArray();

            // Komposisi asal wilayah
            $asal_sekolah_stats = User::where('role', 'pendaftar')
                ->whereNotNull('kota')
                ->select('kota', DB::raw('count(*) as jumlah'))
                ->groupBy('kota')
                ->orderBy('jumlah', 'desc')
                ->get()
                ->map(function($item) {
                    return [
                        'wilayah' => $item->kota,
                        'jumlah' => $item->jumlah
                    ];
                })
                ->toArray();

            return view('manajemen.dashboard-print', compact('stats', 'jurusan_stats', 'asal_sekolah_stats'));
        } catch (\Exception $e) {
            \Log::error('Error print dashboard: ' . $e->getMessage());
            return back()->with('error', 'Gagal mencetak dashboard.');
        }
    }

    public function printDomisili()
    {
        try {
            $total_pendaftar = User::where('role', 'pendaftar')->count();
            
            $domisili_stats = User::where('role', 'pendaftar')
                ->whereNotNull('kota')
                ->select('kota', DB::raw('count(*) as jumlah'))
                ->groupBy('kota')
                ->orderBy('jumlah', 'desc')
                ->get()
                ->map(function($item) use ($total_pendaftar) {
                    return [
                        'kota' => $item->kota,
                        'jumlah' => $item->jumlah,
                        'persentase' => $total_pendaftar > 0 ? ($item->jumlah / $total_pendaftar) * 100 : 0
                    ];
                })
                ->toArray();

            return view('manajemen.domisili-print', compact('total_pendaftar', 'domisili_stats'));
        } catch (\Exception $e) {
            \Log::error('Error print domisili: ' . $e->getMessage());
            return back()->with('error', 'Gagal mencetak analisis domisili.');
        }
    }
}