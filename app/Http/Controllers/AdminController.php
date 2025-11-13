<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $stats = [
            'total_pendaftar' => Pendaftar::count(),
            'pendaftar_baru' => Pendaftar::whereDate('created_at', today())->count(),
            'lulus_administrasi' => Pendaftar::where('status', 'ADM_PASS')->count(),
            'sudah_bayar' => Pendaftar::where('status', 'PAID')->count(),
        ];

        $pendaftars = Pendaftar::with(['user', 'jurusan', 'gelombang'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendaftars'));
    }

    public function dataPendaftar()
    {
        try {
            $pendaftars = Pendaftar::with(['user', 'jurusan', 'gelombang', 'dataSiswa', 'dataOrtu', 'asalSekolah'])
                ->orderBy('created_at', 'desc')
                ->get();
            return view('admin.data-pendaftar', compact('pendaftars'));
        } catch (\Exception $e) {
            \Log::error('Error in dataPendaftar: ' . $e->getMessage());
            return view('admin.data-pendaftar', ['pendaftars' => collect()]);
        }
    }

    public function verifikasiAdministrasi(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'status' => 'required|in:ADM_PASS,ADM_REJECT',
            'catatan' => 'nullable|string|max:255'
        ]);

        $pendaftar->update([
            'status' => $request->status,
            'user_verifikasi_adm' => auth()->user()->name,
            'tgl_verifikasi_adm' => now(),
        ]);

        if ($request->catatan) {
            $pendaftar->berkas()->update(['valid' => false, 'catatan' => $request->catatan]);
        }

        return back()->with('success', 'Verifikasi administrasi berhasil!');
    }

    public function masterJurusan()
    {
        try {
            $jurusans = Jurusan::withCount('pendaftars')->orderBy('kode')->get();
            return view('admin.master-jurusan', compact('jurusans'));
        } catch (\Exception $e) {
            \Log::error('Error in masterJurusan: ' . $e->getMessage());
            return view('admin.master-jurusan', ['jurusans' => collect()]);
        }
    }

    public function storeJurusan(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:jurusans',
            'nama' => 'required',
            'kuota' => 'required|integer|min:1'
        ]);

        Jurusan::create($request->all());
        return back()->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function updateJurusan(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'kode' => 'required|unique:jurusans,kode,' . $jurusan->id,
            'nama' => 'required',
            'kuota' => 'required|integer|min:1'
        ]);

        $jurusan->update($request->all());
        return back()->with('success', 'Jurusan berhasil diupdate!');
    }

    public function deleteJurusan(Jurusan $jurusan)
    {
        $jurusan->delete();
        return back()->with('success', 'Jurusan berhasil dihapus!');
    }

    public function masterGelombang()
    {
        $gelombangs = Gelombang::orderBy('nama')->get();
        return view('admin.master-gelombang', compact('gelombangs'));
    }

    public function storeGelombang(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after:tgl_mulai'
        ]);

        Gelombang::create($request->all());
        return back()->with('success', 'Gelombang berhasil ditambahkan!');
    }

    public function verifikasiPembayaran()
    {
        try {
            $pendaftars = Pendaftar::whereIn('status', ['ADM_PASS', 'PAID'])
                ->orderBy('created_at', 'desc')
                ->get();
            return view('admin.verifikasi-pembayaran', compact('pendaftars'));
        } catch (\Exception $e) {
            \Log::error('Error in verifikasiPembayaran: ' . $e->getMessage());
            return view('admin.verifikasi-pembayaran', ['pendaftars' => collect()]);
        }
    }

    public function updatePembayaran(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'status' => 'required|in:PAID,REJECT_PAYMENT'
        ]);

        $pendaftar->update([
            'status' => $request->status,
            'user_verifikasi_payment' => auth()->user()->name,
            'tgl_verifikasi_payment' => now(),
        ]);

        return back()->with('success', 'Status pembayaran berhasil diupdate!');
    }

    public function laporan()
    {
        try {
            $stats = [
                'total_pendaftar' => Pendaftar::count(),
                'lulus_adm' => Pendaftar::where('status', 'ADM_PASS')->count(),
                'sudah_bayar' => Pendaftar::where('status', 'PAID')->count(),
                'lulus_seleksi' => Pendaftar::where('status', 'LULUS')->count(),
            ];

            $jurusan_stats = Jurusan::withCount('pendaftars')->get();
            return view('admin.laporan', compact('stats', 'jurusan_stats'));
        } catch (\Exception $e) {
            \Log::error('Error in laporan: ' . $e->getMessage());
            $stats = ['total_pendaftar' => 0, 'lulus_adm' => 0, 'sudah_bayar' => 0, 'lulus_seleksi' => 0];
            return view('admin.laporan', ['stats' => $stats, 'jurusan_stats' => collect()]);
        }
    }
}