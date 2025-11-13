<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class VerifikatorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        try {
            $stats = [
                'pending' => Pendaftar::where('status', 'SUBMIT')->count(),
                'verified' => Pendaftar::where('status', 'ADM_PASS')->count(),
                'rejected' => Pendaftar::where('status', 'ADM_REJECT')->count(),
                'today' => Pendaftar::whereDate('created_at', today())->count(),
            ];

            $pendaftars = Pendaftar::with(['user', 'dataSiswa', 'jurusan'])
                ->where('status', 'SUBMIT')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return view('verifikator.dashboard', compact('stats', 'pendaftars'));
        } catch (\Exception $e) {
            \Log::error('Error in verifikator dashboard: ' . $e->getMessage());
            $stats = ['pending' => 0, 'verified' => 0, 'rejected' => 0, 'today' => 0];
            return view('verifikator.dashboard', ['stats' => $stats, 'pendaftars' => collect()]);
        }
    }

    public function dataPendaftar()
    {
        try {
            $pendaftars = Pendaftar::with(['user', 'dataSiswa', 'jurusan', 'gelombang'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            return view('verifikator.data-pendaftar', compact('pendaftars'));
        } catch (\Exception $e) {
            \Log::error('Error in verifikator data pendaftar: ' . $e->getMessage());
            return view('verifikator.data-pendaftar', ['pendaftars' => collect()]);
        }
    }

    public function detailPendaftar(Pendaftar $pendaftar)
    {
        try {
            $pendaftar->load(['user', 'dataSiswa', 'dataOrtu', 'asalSekolah', 'jurusan', 'gelombang', 'berkas']);
            return view('verifikator.detail', compact('pendaftar'));
        } catch (\Exception $e) {
            \Log::error('Error in detail pendaftar: ' . $e->getMessage());
            return redirect()->route('verifikator.data-pendaftar')->with('error', 'Terjadi kesalahan.');
        }
    }

    public function verifikasiPendaftar(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'keterangan' => 'nullable|string|max:500'
        ]);

        try {
            $status = $request->action === 'approve' ? 'ADM_PASS' : 'ADM_REJECT';
            
            $pendaftar->update([
                'status' => $status,
                'keterangan_verifikasi' => $request->keterangan
            ]);

            $message = $request->action === 'approve' ? 'Pendaftar berhasil diverifikasi' : 'Pendaftar ditolak';
            return back()->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Error verifikasi pendaftar: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat verifikasi.');
        }
    }

    public function verifikasiPembayaran()
    {
        try {
            $pembayarans = Pembayaran::with(['pendaftar.dataSiswa', 'pendaftar.jurusan'])
                ->where('status', 'PENDING')
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            return view('verifikator.pembayaran', compact('pembayarans'));
        } catch (\Exception $e) {
            \Log::error('Error in verifikasi pembayaran: ' . $e->getMessage());
            return view('verifikator.pembayaran', ['pembayarans' => collect()]);
        }
    }

    public function verifikasiBayar(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'keterangan' => 'nullable|string|max:500'
        ]);

        try {
            $status = $request->action === 'approve' ? 'VERIFIED' : 'REJECTED';
            
            $pembayaran->update([
                'status' => $status,
                'keterangan' => $request->keterangan
            ]);

            // Update status pendaftar jika pembayaran diverifikasi
            if ($status === 'VERIFIED') {
                $pendaftar = $pembayaran->pendaftar;
                if ($pembayaran->jenis_pembayaran === 'LUNAS' || $pembayaran->sisa_bayar == 0) {
                    $pendaftar->update(['status' => 'PAID']);
                }
            }

            $message = $request->action === 'approve' ? 'Pembayaran berhasil diverifikasi' : 'Pembayaran ditolak';
            return back()->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Error verifikasi pembayaran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat verifikasi pembayaran.');
        }
    }
}