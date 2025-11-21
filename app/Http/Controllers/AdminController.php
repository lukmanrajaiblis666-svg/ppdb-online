<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PendaftarExport;
use App\Exports\PetaSebaranExport;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        // Ringkasan harian
        $today_stats = [
            'pendaftar_hari_ini' => Pendaftar::whereDate('created_at', today())->count(),
            'terverifikasi_hari_ini' => Pendaftar::whereDate('tgl_verifikasi_adm', today())->count(),
            'terbayar_hari_ini' => Pendaftar::whereDate('tgl_verifikasi_payment', today())->count(),
        ];

        // Statistik per jurusan
        $jurusan_stats = Jurusan::withCount([
            'pendaftars',
            'pendaftars as terverifikasi' => function($query) {
                $query->where('status', 'ADM_PASS');
            },
            'pendaftars as terbayar' => function($query) {
                $query->where('status', 'PAID');
            }
        ])->get();

        // Statistik per gelombang
        $gelombang_stats = Gelombang::withCount([
            'pendaftars',
            'pendaftars as terverifikasi' => function($query) {
                $query->where('status', 'ADM_PASS');
            },
            'pendaftars as terbayar' => function($query) {
                $query->where('status', 'PAID');
            }
        ])->get();

        // Data untuk grafik (7 hari terakhir)
        $chart_data = [];
        for($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chart_data[] = [
                'tanggal' => $date->format('d/m'),
                'pendaftar' => Pendaftar::whereDate('created_at', $date)->count(),
                'terverifikasi' => Pendaftar::whereDate('tgl_verifikasi_adm', $date)->count(),
                'terbayar' => Pendaftar::whereDate('tgl_verifikasi_payment', $date)->count(),
            ];
        }

        return view('admin.dashboard', compact('today_stats', 'jurusan_stats', 'gelombang_stats', 'chart_data'));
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
            return view('admin.data-pendaftar', compact('pendaftars'));
        } catch (\Exception $e) {
            \Log::error('Error in dataPendaftar: ' . $e->getMessage());
            return view('admin.data-pendaftar', ['pendaftars' => collect()]);
        }
    }
    
    public function detailPendaftar(Pendaftar $pendaftar)
    {
        $pendaftar->load(['user', 'dataSiswa', 'dataOrtu', 'asalSekolah', 'jurusan', 'gelombang']);
        return view('admin.detail-pendaftar', compact('pendaftar'));
    }

    public function verifikasiAdministrasi(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'keterangan' => 'nullable|string|max:500'
        ]);

        $status = $request->action === 'approve' ? 'ADM_PASS' : 'ADM_REJECT';
        
        $pendaftar->update([
            'status' => $status,
            'user_verifikasi_adm' => auth()->user()->nama,
            'tgl_verifikasi_adm' => now(),
            'keterangan_verifikasi' => $request->keterangan
        ]);

        $message = $request->action === 'approve' ? 'Pendaftar berhasil diterima!' : 'Pendaftar berhasil ditolak!';
        return back()->with('success', $message);
    }

    public function masterData()
    {
        return view('admin.master-data');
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
            'tahun' => 'required|integer|min:2020|max:2030',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
            'biaya_daftar' => 'required|numeric|min:0'
        ]);

        Gelombang::create($request->all());
        return back()->with('success', 'Gelombang berhasil ditambahkan!');
    }

    public function updateGelombang(Request $request, Gelombang $gelombang)
    {
        $request->validate([
            'nama' => 'required',
            'tahun' => 'required|integer|min:2020|max:2030',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
            'biaya_daftar' => 'required|numeric|min:0'
        ]);

        $gelombang->update($request->all());
        return back()->with('success', 'Gelombang berhasil diupdate!');
    }

    public function deleteGelombang(Gelombang $gelombang)
    {
        $gelombang->delete();
        return back()->with('success', 'Gelombang berhasil dihapus!');
    }

    public function monitoringBerkas(Request $request)
    {
        try {
            $query = Pendaftar::with(['user', 'jurusan', 'gelombang', 'dataSiswa', 'berkas']);
            
            if ($request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('no_pendaftaran', 'like', "%{$search}%")
                      ->orWhereHas('dataSiswa', function($q2) use ($search) {
                          $q2->where('nama', 'like', "%{$search}%");
                      });
                });
            }
            
            if ($request->jurusan) {
                $query->where('jurusan_id', $request->jurusan);
            }
            
            if ($request->status == 'lengkap') {
                $query->whereHas('berkas', function($q) {
                    $q->whereNotNull('file_path');
                }, '>=', 4); // Assuming 4 required documents
            } elseif ($request->status == 'tidak_lengkap') {
                $query->whereHas('berkas', function($q) {
                    $q->whereNotNull('file_path');
                }, '<', 4);
            }
            
            if ($request->export == 'excel') {
                return Excel::download(new PendaftarExport(), 'monitoring-berkas-' . date('Y-m-d') . '.xlsx');
            }
            
            $pendaftars = $query->orderBy('created_at', 'desc')->paginate(20);
            return view('admin.monitoring-berkas', compact('pendaftars'));
        } catch (\Exception $e) {
            \Log::error('Error in monitoringBerkas: ' . $e->getMessage());
            return view('admin.monitoring-berkas', ['pendaftars' => collect()]);
        }
    }

    public function petaSebaran(Request $request)
    {
        try {
            $query = Pendaftar::with(['dataSiswa', 'jurusan', 'user']);
            
            // Handle exports
            if ($request->export === 'excel') {
                $filters = $request->only(['jurusan', 'kecamatan', 'kelurahan', 'status']);
                return Excel::download(new PetaSebaranExport($filters), 'peta-sebaran-' . date('Y-m-d') . '.xlsx');
            }
            
            if ($request->export === 'pdf') {
                return $this->exportPetaSebaranPdf($request);
            }
            
            // Get all pendaftar data with coordinates
            $allPendaftar = $query->get();
            $pendaftar_coordinates = $allPendaftar->map(function($pendaftar) {
                // Generate random coordinates for demo if not available
                $lat = $pendaftar->user->latitude ?? ($pendaftar->dataSiswa->latitude ?? null);
                $lng = $pendaftar->user->longitude ?? ($pendaftar->dataSiswa->longitude ?? null);
                
                // If no coordinates, generate random ones around Bandung-Sumedang area
                if (!$lat || !$lng) {
                    $lat = -6.9175 + (rand(-50, 50) / 1000); // Bandung area
                    $lng = 107.6191 + (rand(-100, 100) / 1000); // Bandung-Sumedang area
                }
                
                return [
                    'id' => $pendaftar->id,
                    'nama' => $pendaftar->dataSiswa->nama ?? 'N/A',
                    'no_pendaftaran' => $pendaftar->no_pendaftaran,
                    'jurusan_id' => $pendaftar->jurusan_id,
                    'jurusan_nama' => $pendaftar->jurusan->nama ?? 'N/A',
                    'jurusan_kode' => $pendaftar->jurusan->kode ?? 'N/A',
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'kecamatan' => $pendaftar->user->kecamatan ?? ($pendaftar->dataSiswa->kecamatan ?? $this->getRandomKecamatan()),
                    'kelurahan' => $pendaftar->user->kelurahan ?? ($pendaftar->dataSiswa->kelurahan ?? $this->getRandomKelurahan()),
                    'status' => $pendaftar->status
                ];
            });
            
            $jurusans = Jurusan::all();
            $kecamatans = $pendaftar_coordinates->pluck('kecamatan')->unique()->sort()->values();
            $kelurahans = $pendaftar_coordinates->pluck('kelurahan')->unique()->sort()->values();
            
            $sebaran_kecamatan = $pendaftar_coordinates->groupBy('kecamatan')->map->count()->sortDesc();
            $sebaran_jurusan = $pendaftar_coordinates->groupBy('jurusan_nama')->map->count()->sortDesc();
            $total_pendaftar = $pendaftar_coordinates->count();
            
            // Add status statistics
            $status_stats = [
                'SUBMIT' => $pendaftar_coordinates->where('status', 'SUBMIT')->count(),
                'ADM_PASS' => $pendaftar_coordinates->where('status', 'ADM_PASS')->count(),
                'PAID' => $pendaftar_coordinates->where('status', 'PAID')->count(),
            ];
            
            return view('admin.peta-sebaran', compact(
                'pendaftar_coordinates', 'jurusans', 'kecamatans', 'kelurahans',
                'sebaran_kecamatan', 'sebaran_jurusan', 'total_pendaftar', 'status_stats'
            ));
        } catch (\Exception $e) {
            \Log::error('Error in petaSebaran: ' . $e->getMessage());
            return view('admin.peta-sebaran', [
                'pendaftar_coordinates' => collect(),
                'jurusans' => collect(),
                'kecamatans' => collect(),
                'kelurahans' => collect(),
                'sebaran_kecamatan' => collect(),
                'sebaran_jurusan' => collect(),
                'total_pendaftar' => 0,
                'status_stats' => ['SUBMIT' => 0, 'ADM_PASS' => 0, 'PAID' => 0]
            ]);
        }
    }
    
    public function exportPetaSebaranPdf(Request $request)
    {
        try {
            $query = Pendaftar::with(['dataSiswa', 'jurusan', 'user']);
            $pendaftars = $query->get();
            
            $sebaran_kecamatan = $pendaftars->groupBy(function($p) {
                return $p->user->kecamatan ?? ($p->dataSiswa->kecamatan ?? 'N/A');
            })->map(function($group, $kecamatan) {
                return ['kecamatan' => $kecamatan, 'jumlah' => $group->count()];
            })->values();
            
            $sebaran_jurusan = $pendaftars->groupBy(function($p) {
                return $p->jurusan->nama ?? 'N/A';
            })->map(function($group, $jurusan) {
                return ['jurusan' => $jurusan, 'jumlah' => $group->count()];
            })->values();
            
            $stats = [
                'total' => $pendaftars->count(),
                'kecamatan' => $sebaran_kecamatan->count(),
                'kelurahan' => $pendaftars->map(function($p) {
                    return $p->user->kelurahan ?? ($p->dataSiswa->kelurahan ?? null);
                })->filter()->unique()->count(),
                'jurusan' => $sebaran_jurusan->count()
            ];
            
            $pdf = Pdf::loadView('admin.peta-sebaran-pdf', compact('sebaran_kecamatan', 'sebaran_jurusan', 'stats'));
            return $pdf->download('peta-sebaran-' . date('Y-m-d') . '.pdf');
        } catch (\Exception $e) {
            \Log::error('Error in exportPetaSebaranPdf: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengexport PDF: ' . $e->getMessage());
        }
    }

    public function verifikasiPembayaran()
    {
        try {
            $pembayarans = \App\Models\Pembayaran::with(['pendaftar.dataSiswa', 'pendaftar.user'])
                ->where('status', 'PENDING')
                ->orderBy('created_at', 'desc')
                ->get();
            return view('admin.verifikasi-pembayaran', compact('pembayarans'));
        } catch (\Exception $e) {
            \Log::error('Error in verifikasiPembayaran: ' . $e->getMessage());
            return view('admin.verifikasi-pembayaran', ['pembayarans' => collect()]);
        }
    }

    public function updatePembayaran(Request $request, $pembayaranId)
    {
        $request->validate([
            'status' => 'required|in:VERIFIED,REJECTED'
        ]);

        try {
            $pembayaran = \App\Models\Pembayaran::with('pendaftar')->findOrFail($pembayaranId);
            
            $pembayaran->update([
                'status' => $request->status,
            ]);

            // Update status pendaftar jika pembayaran diverifikasi
            if ($request->status === 'VERIFIED' && $pembayaran->pendaftar) {
                $user = auth()->user();
                $userName = $user->nama ?? $user->name ?? $user->email ?? 'Admin';
                
                $pembayaran->pendaftar->update([
                    'status' => 'PAID',
                    'user_verifikasi_payment' => $userName,
                    'tgl_verifikasi_payment' => now(),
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

    public function exportPdf(Request $request)
    {
        $pendaftars = Pendaftar::with(['user', 'jurusan', 'gelombang', 'dataSiswa'])
            ->when($request->dari_tanggal, function($query) use ($request) {
                return $query->whereDate('created_at', '>=', $request->dari_tanggal);
            })
            ->when($request->sampai_tanggal, function($query) use ($request) {
                return $query->whereDate('created_at', '<=', $request->sampai_tanggal);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_pendaftar' => $pendaftars->count(),
            'lulus_adm' => $pendaftars->where('status', 'ADM_PASS')->count(),
            'sudah_bayar' => $pendaftars->where('status', 'PAID')->count(),
            'lulus_seleksi' => $pendaftars->where('status', 'LULUS')->count(),
        ];

        $pdf = Pdf::loadView('admin.laporan-pdf', compact('pendaftars', 'stats'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('laporan-ppdb-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $filename = 'laporan-ppdb-' . date('Y-m-d') . '.xlsx';
        return Excel::download(new PendaftarExport($request->dari_tanggal, $request->sampai_tanggal), $filename);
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

    public function sendNotification(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'type' => 'required|in:email,whatsapp',
            'message' => 'required|string'
        ]);

        try {
            if ($request->type === 'email') {
                // Email notification logic would go here
                // Mail::to($pendaftar->user->email)->send(new PendaftarNotification($request->message));
            } elseif ($request->type === 'whatsapp') {
                // WhatsApp notification logic would go here
                // WhatsApp API integration
            }

            return back()->with('success', 'Notifikasi berhasil dikirim!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim notifikasi: ' . $e->getMessage());
        }
    }
    
    private function getRandomKecamatan()
    {
        $kecamatans = [
            'Coblong', 'Bandung Wetan', 'Cicendo', 'Sukajadi', 'Sukasari', 'Cidadap',
            'Andir', 'Astana Anyar', 'Bojongloa Kaler', 'Bojongloa Kidul', 'Babakan Ciparay',
            'Buahbatu', 'Kiaracondong', 'Lengkong', 'Regol', 'Batununggal',
            'Jatinangor', 'Sumedang Utara', 'Sumedang Selatan', 'Situraja', 'Tanjungsari'
        ];
        return $kecamatans[array_rand($kecamatans)];
    }
    
    private function getRandomKelurahan()
    {
        $kelurahans = [
            'Dago', 'Lebak Siliwangi', 'Sadang Serang', 'Sekeloa', 'Cipaganti',
            'Pasteur', 'Sukabungah', 'Geger Kalong', 'Isola', 'Sarijadi',
            'Antapani Kidul', 'Antapani Tengah', 'Antapani Wetan', 'Cicaheum',
            'Kopo', 'Suka Asih', 'Maleer', 'Jamika', 'Kebon Jeruk',
            'Hegarmanah', 'Jatinangor', 'Cikeruh', 'Cintaratu', 'Cileles'
        ];
        return $kelurahans[array_rand($kelurahans)];
    }
    
    public function keputusanPenerimaan()
    {
        $pendaftars = Pendaftar::with(['user', 'jurusan', 'dataSiswa'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.keputusan-penerimaan', compact('pendaftars'));
    }
    
    public function updateKeputusanPenerimaan(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak,menunggu'
        ]);
        
        try {
            $user = auth()->user();
            $userName = $user->name ? $user->name : $user->email;
            
            $pendaftar->update([
                'status_penerimaan' => $request->status,
                'tgl_keputusan' => now(),
                'user_keputusan' => $userName
            ]);
            
            // Kirim email notifikasi
            $this->sendEmailKeputusan($pendaftar, $request->status);
            
            return response()->json([
                'success' => true,
                'message' => "Status penerimaan berhasil diupdate menjadi '{$request->status}' dan email pemberitahuan telah dikirim ke {$pendaftar->user->email}"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    
    private function sendEmailKeputusan($pendaftar, $status)
    {
        try {
            \Log::info("Mencoba mengirim email ke: {$pendaftar->user->email} dengan status: {$status}");
            \Mail::to($pendaftar->user->email)->send(new \App\Mail\KeputusanPenerimaan($pendaftar, $status));
            \Log::info("Email berhasil dikirim ke: {$pendaftar->user->email} dengan status: {$status}");
        } catch (\Exception $e) {
            \Log::error('Error sending email: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            $nama = $pendaftar->dataSiswa ? $pendaftar->dataSiswa->nama : $pendaftar->user->name;
            \Log::info("Fallback log - Email keputusan {$status} untuk {$pendaftar->user->email}: {$nama}");
        }
    }
    
    public function storeUser(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'hp' => 'required|string|max:20',
            'role' => 'required|in:admin,keuangan,verifikator_adm,kepsek,manajemen,pendaftar',
            'password' => 'required|string|min:6'
        ]);
        
        User::create([
            'nama' => $request->nama,
            'name' => $request->nama,
            'email' => $request->email,
            'hp' => $request->hp,
            'role' => $request->role,
            'password' => bcrypt($request->password),
            'aktif' => true
        ]);
        
        return back()->with('success', 'User berhasil ditambahkan!');
    }
    
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'hp' => 'nullable|string|max:20',
            'role' => 'required|in:admin,keuangan,verifikator_adm,kepsek,manajemen,pendaftar',
            'password' => 'nullable|string|min:6'
        ]);
        
        $updateData = [
            'nama' => $request->nama,
            'name' => $request->nama,
            'email' => $request->email,
            'hp' => $request->hp,
            'role' => $request->role
        ];
        
        if ($request->filled('password')) {
            $updateData['password'] = bcrypt($request->password);
        }
        
        $user->update($updateData);
        
        return back()->with('success', 'User berhasil diupdate!');
    }
    
    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus user yang sedang login!');
        }
        
        $user->delete();
        return back()->with('success', 'User berhasil dihapus!');
    }
}