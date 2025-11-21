<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Pembayaran;
use App\Models\PendaftarBerkas;
use App\Models\LogAktivitas;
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

    public function dataPendaftar(Request $request)
    {
        try {
            $query = Pendaftar::with(['user', 'dataSiswa', 'jurusan', 'gelombang', 'berkas', 'pembayarans']);
            
            // Filter by search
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
            
            // Filter by status
            if ($request->status) {
                $query->where('status', $request->status);
            }
            
            // Filter by jurusan
            if ($request->jurusan) {
                $query->where('jurusan_id', $request->jurusan);
            }
            
            $pendaftars = $query->orderBy('created_at', 'desc')->paginate(20);
            $pendaftars->appends($request->query());

            return view('verifikator.data-pendaftar', compact('pendaftars'));
        } catch (\Exception $e) {
            \Log::error('Error in verifikator data pendaftar: ' . $e->getMessage());
            return view('verifikator.data-pendaftar', ['pendaftars' => collect()]);
        }
    }

    public function detailPendaftar(Pendaftar $pendaftar)
    {
        try {
            $pendaftar->load(['user', 'dataSiswa', 'dataOrtu', 'asalSekolah', 'jurusan', 'gelombang', 'berkas', 'pembayaran']);
            
            // Get verification logs
            $logs = collect();
            try {
                $logs = LogAktivitas::where('aktivitas', 'Verifikasi Administrasi')
                    ->orderBy('id', 'desc')
                    ->limit(10)
                    ->get();
            } catch (\Exception $e) {
                \Log::info('LogAktivitas query failed: ' . $e->getMessage());
            }
                
            return view('verifikator.detail', compact('pendaftar', 'logs'));
        } catch (\Exception $e) {
            \Log::error('Error in detail pendaftar: ' . $e->getMessage());
            return redirect()->route('verifikator.data-pendaftar')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function verifikasiPendaftar(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,revision',
            'keterangan' => 'nullable|string|max:500',
            'berkas_status' => 'nullable|array',
            'berkas_catatan' => 'nullable|array'
        ]);

        try {
            $status = match($request->action) {
                'approve' => 'ADM_PASS',
                'reject' => 'ADM_REJECT',
                'revision' => 'REVISION'
            };
            
            $pendaftar->update([
                'status' => $status,
                'user_verifikasi_adm' => auth()->user()->name,
                'tgl_verifikasi_adm' => now(),
                'keterangan_verifikasi' => $request->keterangan
            ]);

            // Update berkas status if provided
            if ($request->berkas_status) {
                foreach ($request->berkas_status as $berkasId => $berkasStatus) {
                    PendaftarBerkas::where('id', $berkasId)->update([
                        'status' => $berkasStatus,
                        'catatan' => $request->berkas_catatan[$berkasId] ?? null,
                        'verified_by' => auth()->user()->name,
                        'verified_at' => now()
                    ]);
                }
            }

            // Log aktivitas
            LogAktivitas::create([
                'user_id' => auth()->id(),
                'aktivitas' => 'Verifikasi Administrasi',
                'deskripsi' => "Verifikasi pendaftar {$pendaftar->no_pendaftaran} - Status: {$status}",
                'data' => json_encode([
                    'pendaftar_id' => $pendaftar->id,
                    'status_lama' => $pendaftar->getOriginal('status'),
                    'status_baru' => $status,
                    'keterangan' => $request->keterangan
                ])
            ]);

            $message = match($request->action) {
                'approve' => 'Pendaftar berhasil diverifikasi dan diterima',
                'reject' => 'Pendaftar ditolak',
                'revision' => 'Pendaftar diminta untuk perbaikan'
            };
            
            return back()->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Error verifikasi pendaftar: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat verifikasi.');
        }
    }

    public function verifikasiPembayaran()
    {
        try {
            $pembayarans = Pembayaran::with([
                'pendaftar' => function($query) {
                    $query->with(['dataSiswa', 'jurusan']);
                }
            ])
            ->where('status', 'PENDING')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
            return view('verifikator.pembayaran', compact('pembayarans'));
        } catch (\Exception $e) {
            \Log::error('Error in verifikasi pembayaran: ' . $e->getMessage());
            
            // Return empty collection with proper pagination structure
            $pembayarans = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]), 0, 20, 1, ['path' => request()->url()]
            );
            
            return view('verifikator.pembayaran', compact('pembayarans'));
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
            
            $pembayaran->load('pendaftar');
            
            $pembayaran->update([
                'status' => $status,
                'keterangan' => $request->keterangan
            ]);

            // Update status pendaftar jika pembayaran diverifikasi
            if ($status === 'VERIFIED' && $pembayaran->pendaftar) {
                $pendaftar = $pembayaran->pendaftar;
                if ($pembayaran->jenis_pembayaran === 'LUNAS' || $pembayaran->sisa_bayar == 0) {
                    $updateData = [
                        'status' => 'PAID',
                        'user_verifikasi_payment' => auth()->user()->nama ?? auth()->user()->name ?? auth()->user()->email,
                        'tgl_verifikasi_payment' => now()
                    ];
                    
                    // Check if keterangan_verifikasi column exists
                    if (\Schema::hasColumn('pendaftars', 'keterangan_verifikasi')) {
                        $updateData['keterangan_verifikasi'] = 'Pembayaran telah diverifikasi';
                    }
                    
                    $pendaftar->update($updateData);
                }
            }

            // Log aktivitas
            if (class_exists('\App\Models\LogAktivitas')) {
                LogAktivitas::create([
                    'user_id' => auth()->id(),
                    'aktivitas' => 'Verifikasi Pembayaran',
                    'deskripsi' => "Verifikasi pembayaran {$pembayaran->pendaftar->no_pendaftaran} - Status: {$status}",
                    'waktu' => now(),
                    'data' => json_encode([
                        'pembayaran_id' => $pembayaran->id,
                        'pendaftar_id' => $pembayaran->pendaftar_id,
                        'status' => $status,
                        'keterangan' => $request->keterangan
                    ])
                ]);
            }

            $message = $request->action === 'approve' ? 'Pembayaran berhasil diverifikasi' : 'Pembayaran ditolak';
            return back()->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Error verifikasi pembayaran: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Terjadi kesalahan saat verifikasi pembayaran: ' . $e->getMessage());
        }
    }

    public function updateBerkas(Request $request, PendaftarBerkas $berkas)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'catatan' => 'nullable|string|max:255'
        ]);

        try {
            $berkas->update([
                'status' => $request->status,
                'catatan' => $request->catatan,
                'verified_by' => auth()->user()->name,
                'verified_at' => now()
            ]);

            // Log aktivitas (sementara dinonaktifkan karena masalah struktur tabel)
            try {
                LogAktivitas::create([
                    'user_id' => auth()->id(),
                    'aktivitas' => 'Update Status Berkas',
                    'deskripsi' => "Update berkas {$berkas->jenis_berkas} - Status: {$request->status}",
                    'data' => json_encode([
                        'berkas_id' => $berkas->id,
                        'pendaftar_id' => $berkas->pendaftar_id,
                        'status' => $request->status,
                        'catatan' => $request->catatan
                    ])
                ]);
            } catch (\Exception $e) {
                \Log::info('Log aktivitas skipped: ' . $e->getMessage());
            }

            return response()->json(['success' => true, 'message' => 'Status berkas berhasil diupdate']);
        } catch (\Exception $e) {
            \Log::error('Error update berkas: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan'], 500);
        }
    }

    public function updateBerkasById(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'catatan' => 'nullable|string|max:255'
        ]);

        try {
            $berkas = PendaftarBerkas::findOrFail($id);
            
            $berkas->update([
                'status' => $request->status,
                'catatan' => $request->catatan,
                'verified_by' => auth()->user()->name,
                'verified_at' => now()
            ]);

            return response()->json(['success' => true, 'message' => 'Status berkas berhasil diupdate']);
        } catch (\Exception $e) {
            \Log::error('Error update berkas by ID: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function showBukti($filename)
    {
        $path = storage_path('app/public/pembayaran/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan');
        }
        
        return response()->file($path);
    }

    public function cetakDataPendaftar(Request $request)
    {
        try {
            $query = Pendaftar::with(['user', 'dataSiswa', 'jurusan', 'gelombang']);
            
            if ($request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('no_pendaftaran', 'like', "%{$search}%")
                      ->orWhereHas('dataSiswa', function($q2) use ($search) {
                          $q2->where('nama', 'like', "%{$search}%");
                      });
                });
            }
            
            if ($request->status) {
                $query->where('status', $request->status);
            }
            
            if ($request->jurusan) {
                $query->where('jurusan_id', $request->jurusan);
            }
            
            $pendaftars = $query->orderBy('created_at', 'desc')->get();
            
            return view('verifikator.cetak-pendaftar', compact('pendaftars'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mencetak data: ' . $e->getMessage());
        }
    }

    public function cetakPembayaran()
    {
        try {
            $pembayarans = Pembayaran::with(['pendaftar.dataSiswa', 'pendaftar.jurusan'])
                ->where('status', 'PENDING')
                ->orderBy('created_at', 'desc')
                ->get();
                
            return view('verifikator.cetak-pembayaran', compact('pembayarans'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mencetak data: ' . $e->getMessage());
        }
    }

    public function cetakKartu(Pendaftar $pendaftar)
    {
        try {
            $pendaftar->load(['dataSiswa', 'jurusan', 'asalSekolah', 'berkas']);
            return view('verifikator.kartu-pendaftar', compact('pendaftar'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mencetak kartu: ' . $e->getMessage());
        }
    }

    public function showBerkas($filename)
    {
        $path = storage_path('app/public/berkas/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan');
        }
        
        return response()->file($path);
    }

    public function deleteBerkas($id)
    {
        try {
            $berkas = PendaftarBerkas::findOrFail($id);
            
            // Hapus file dari storage jika ada
            if ($berkas->file_path && \Storage::disk('public')->exists($berkas->file_path)) {
                \Storage::disk('public')->delete($berkas->file_path);
            }
            
            // Reset berkas ke status kosong
            $berkas->update([
                'nama_file' => null,
                'file_path' => null,
                'ukuran_kb' => null,
                'status' => 'pending',
                'catatan' => null,
                'verified_by' => null,
                'verified_at' => null
            ]);

            return response()->json(['success' => true, 'message' => 'Berkas berhasil dihapus']);
        } catch (\Exception $e) {
            \Log::error('Error delete berkas: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function editBerkas($id)
    {
        try {
            $berkas = PendaftarBerkas::with('pendaftar')->findOrFail($id);
            return view('verifikator.edit-berkas', compact('berkas'));
        } catch (\Exception $e) {
            return back()->with('error', 'Berkas tidak ditemukan');
        }
    }

    public function updateFileBerkas(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'catatan' => 'nullable|string|max:500'
        ]);

        try {
            $berkas = PendaftarBerkas::findOrFail($id);
            
            // Hapus file lama jika ada
            if ($berkas->file_path && \Storage::disk('public')->exists($berkas->file_path)) {
                \Storage::disk('public')->delete($berkas->file_path);
            }
            
            // Upload file baru
            $file = $request->file('file');
            $filename = time() . '_' . str_replace(' ', '_', $berkas->jenis_berkas) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('berkas', $filename, 'public');
            
            // Update berkas
            $berkas->update([
                'nama_file' => $filename,
                'file_path' => $path,
                'ukuran_kb' => round($file->getSize() / 1024, 2),
                'catatan' => $request->catatan,
                'verified_by' => auth()->user()->name,
                'verified_at' => now()
            ]);

            return redirect()->back()->with('success', 'File berkas berhasil diupdate');
        } catch (\Exception $e) {
            \Log::error('Error update file berkas: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat update file');
        }
    }
}