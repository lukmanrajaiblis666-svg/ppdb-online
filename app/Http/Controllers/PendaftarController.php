<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Gelombang;
use App\Models\Jurusan;
use App\Models\Wilayah;
use App\Models\PendaftarBerkas;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PendaftarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        try {
            $pendaftar = Pendaftar::with('gelombang')->where('user_id', auth()->id())->first();
            $pembayaran = $pendaftar ? Pembayaran::where('pendaftar_id', $pendaftar->id)->latest()->first() : null;
            $totalBiaya = $pendaftar && $pendaftar->gelombang ? $pendaftar->gelombang->biaya_daftar : 5500000;

            $stats = [
                'is_registered' => $pendaftar ? true : false,
                'status' => $pendaftar ? $pendaftar->status : null,
                'no_pendaftaran' => $pendaftar ? $pendaftar->no_pendaftaran : null,
                'berkas_count' => $pendaftar ? $pendaftar->berkas()->count() : 0,
                'payment_status' => $pembayaran ? $pembayaran->status : null,
                'payment_amount' => $pembayaran ? $pembayaran->jumlah_bayar : 0,
                'remaining_payment' => $pembayaran ? $pembayaran->sisa_bayar : $totalBiaya,
            ];

            return view('pendaftar.dashboard', compact('pendaftar', 'stats', 'pembayaran'));
        } catch (\Exception $e) {
            \Log::error('Error in pendaftar dashboard: ' . $e->getMessage());
            return view('pendaftar.dashboard', ['pendaftar' => null, 'stats' => ['is_registered' => false], 'pembayaran' => null]);
        }
    }

    /** 🧾 Tampilkan Form Pendaftaran */
    public function showFormPendaftaran()
    {
        try {
            $gelombangs = Gelombang::all();
            $jurusans = Jurusan::all();
            $wilayahs = Wilayah::all();

            // Kirim semua data ke view
            return view('pendaftar.form', compact('gelombangs', 'jurusans', 'wilayahs'));
        } catch (\Exception $e) {
            \Log::error('Error in showFormPendaftaran: ' . $e->getMessage());
            return view('pendaftar.form', [
                'gelombangs' => collect(),
                'jurusans' => collect(),
                'wilayahs' => collect(),
            ]);
        }
    }

    /** 📝 Submit Data Pendaftaran */
    public function submitPendaftaran(Request $request)
    {
        $request->validate([
            'gelombang_id' => 'required|exists:gelombangs,id',
            'jurusan_id' => 'required|exists:jurusans,id',
            'nik' => 'required|string|max:20',
            'nisn' => 'required|string|max:20',
            'nama' => 'required|string|max:120',
            'jk' => 'required|in:L,P',
            'tmp_lahir' => 'required|string|max:60',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required|string',
            'wilayah_id' => 'required|exists:wilayahs,id', // ✅ tambahkan validasi wilayah
            'nama_ayah' => 'required|string|max:120',
            'pekerjaan_ayah' => 'required|string|max:100',
            'hp_ayah' => 'nullable|string|max:20',
            'nama_ibu' => 'required|string|max:120',
            'pekerjaan_ibu' => 'required|string|max:100',
            'hp_ibu' => 'nullable|string|max:20',
            'wali_nama' => 'nullable|string|max:120',
            'wali_hp' => 'nullable|string|max:20',
            'npsn' => 'required|string|max:20',
            'nama_sekolah' => 'required|string|max:150',
            'kabupaten' => 'required|string|max:100',
            'nilai_rata' => 'required|numeric|min:0|max:100',
        ]);

        try {
            // Generate nomor pendaftaran unik
            $noPendaftaran = 'PPDB-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);

            // Simpan data utama
            $pendaftar = Pendaftar::create([
                'user_id' => auth()->id(),
                'tanggal_daftar' => now(),
                'no_pendaftaran' => $noPendaftaran,
                'gelombang_id' => $request->gelombang_id,
                'jurusan_id' => $request->jurusan_id,
                'status' => 'SUBMIT',
            ]);

            // Simpan data siswa
            \App\Models\PendaftarDataSiswa::create([
                'pendaftar_id' => $pendaftar->id,
                'nik' => $request->nik,
                'nisn' => $request->nisn,
                'nama' => $request->nama,
                'jk' => $request->jk,
                'tmp_lahir' => $request->tmp_lahir,
                'tgl_lahir' => $request->tgl_lahir,
                'alamat' => $request->alamat,
                'wilayah_id' => $request->wilayah_id, // ✅ ambil dari input form
            ]);

            // Simpan data orang tua
            \App\Models\PendaftarDataOrtu::create([
                'pendaftar_id' => $pendaftar->id,
                'nama_ayah' => $request->nama_ayah,
                'pekerjaan_ayah' => $request->pekerjaan_ayah,
                'hp_ayah' => $request->hp_ayah,
                'nama_ibu' => $request->nama_ibu,
                'pekerjaan_ibu' => $request->pekerjaan_ibu,
                'hp_ibu' => $request->hp_ibu,
                'wali_nama' => $request->wali_nama,
                'wali_hp' => $request->wali_hp,
            ]);

            // Simpan asal sekolah
            \App\Models\PendaftarAsalSekolah::create([
                'pendaftar_id' => $pendaftar->id,
                'npsn' => $request->npsn,
                'nama_sekolah' => $request->nama_sekolah,
                'kabupaten' => $request->kabupaten,
                'nilai_rata' => $request->nilai_rata,
            ]);

            // Tidak perlu membuat berkas kosong lagi
            // Berkas akan dibuat saat upload

            return redirect()->route('pendaftar.dashboard')
                ->with('success', 'Pendaftaran berhasil disubmit dengan nomor: ' . $noPendaftaran);
        } catch (\Exception $e) {
            \Log::error('Error submit pendaftaran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan data pendaftaran.');
        }
    }

    /** 📂 Upload Berkas */
    public function uploadBerkas(Request $request)
    {
        $request->validate([
            'jenis_berkas' => 'required|in:IJAZAH,RAPOR,KIP,KKS,FOTO,AKTA,KK',
            'berkas' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        try {
            $pendaftar = Pendaftar::where('user_id', auth()->id())->first();

            if (!$pendaftar) {
                return back()->with('error', 'Anda belum melakukan pendaftaran!');
            }

            $file = $request->file('berkas');
            $filename = time() . '_' . str_replace(' ', '_', $request->jenis_berkas) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('berkas', $filename, 'public');

            // Cek apakah sudah ada berkas dengan jenis yang sama
            $existingBerkas = PendaftarBerkas::where('pendaftar_id', $pendaftar->id)
                ->where('jenis_berkas', strtolower($request->jenis_berkas))
                ->first();

            if ($existingBerkas) {
                // Update berkas yang sudah ada
                $existingBerkas->update([
                    'nama_file' => $filename,
                    'file_path' => $path,
                    'ukuran_kb' => round($file->getSize() / 1024, 2),
                    'status' => 'pending',
                ]);
            } else {
                // Buat berkas baru
                PendaftarBerkas::create([
                    'pendaftar_id' => $pendaftar->id,
                    'jenis_berkas' => strtolower($request->jenis_berkas),
                    'nama_file' => $filename,
                    'file_path' => $path,
                    'ukuran_kb' => round($file->getSize() / 1024, 2),
                    'status' => 'pending',
                ]);
            }

            return back()->with('success', 'Berkas berhasil diupload!');
        } catch (\Exception $e) {
            \Log::error('Error upload berkas: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat upload berkas.');
        }
    }

    public function statusPendaftaran()
    {
        try {
            $pendaftar = Pendaftar::with(['dataSiswa', 'jurusan', 'gelombang', 'berkas'])
                ->where('user_id', auth()->id())
                ->first();

            $berkas = $pendaftar ? $pendaftar->berkas : collect();

            return view('pendaftar.status', compact('pendaftar', 'berkas'));
        } catch (\Exception $e) {
            \Log::error('Error in statusPendaftaran: ' . $e->getMessage());
            return view('pendaftar.status', ['pendaftar' => null, 'berkas' => collect()]);
        }
    }

    public function showPembayaran()
    {
        try {
            $pendaftar = Pendaftar::with(['dataSiswa', 'jurusan', 'gelombang'])->where('user_id', auth()->id())->first();

            if (!$pendaftar) {
                return redirect()->route('pendaftar.dashboard')
                    ->with('error', 'Anda belum melakukan pendaftaran.');
            }

            $pembayaran = Pembayaran::where('pendaftar_id', $pendaftar->id)->get();
            $totalBiaya = $pendaftar->gelombang->biaya_daftar ?? 5500000;

            return view('pendaftar.pembayaran', compact('pendaftar', 'pembayaran', 'totalBiaya'));
        } catch (\Exception $e) {
            \Log::error('Error in showPembayaran: ' . $e->getMessage());
            return redirect()->route('pendaftar.dashboard')->with('error', 'Terjadi kesalahan.');
        }
    }

    public function submitPembayaran(Request $request)
    {
        $request->validate([
            'jenis_pembayaran' => 'required|in:DP,LUNAS,CICIL',
            'jumlah_bayar' => 'required|numeric|min:1',
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'bank_tujuan' => 'required|in:BCA,MANDIRI',
            'keterangan' => 'nullable|string|max:500'
        ]);

        try {
            $pendaftar = Pendaftar::with('gelombang')->where('user_id', auth()->id())->first();

            if (!$pendaftar) {
                return back()->with('error', 'Anda belum melakukan pendaftaran.');
            }

            $totalBiaya = $pendaftar->gelombang->biaya_daftar ?? 5500000;
            $jumlahBayar = $request->jumlah_bayar;
            $sisaBayar = max(0, $totalBiaya - $jumlahBayar);
            $minDP = $totalBiaya * 0.2; // 20% dari total biaya

            if ($request->jenis_pembayaran === 'DP' && $jumlahBayar < $minDP) {
                return back()->with('error', 'DP minimal Rp ' . number_format($minDP));
            }
            if ($request->jenis_pembayaran === 'LUNAS' && $jumlahBayar < $totalBiaya) {
                return back()->with('error', 'Pembayaran lunas harus Rp ' . number_format($totalBiaya));
            }

            $file = $request->file('bukti_transfer');
            $filename = time() . '_bukti_' . $pendaftar->id . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('pembayaran', $filename, 'public');

            Pembayaran::create([
                'pendaftar_id' => $pendaftar->id,
                'jenis_pembayaran' => $request->jenis_pembayaran,
                'total_biaya' => $totalBiaya,
                'jumlah_bayar' => $jumlahBayar,
                'sisa_bayar' => $sisaBayar,
                'bukti_transfer' => $path,
                'bank_tujuan' => $request->bank_tujuan,
                'keterangan' => $request->keterangan,
                'tanggal_bayar' => now(),
                'status' => 'PENDING'
            ]);

            return back()->with('success', 'Pembayaran berhasil disubmit. Menunggu verifikasi.');
        } catch (\Exception $e) {
            \Log::error('Error submit pembayaran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat submit pembayaran.');
        }
    }

    public function cetakKartu()
    {
        try {
            $pendaftar = Pendaftar::with(['dataSiswa', 'jurusan', 'gelombang', 'user', 'berkas'])
                ->where('user_id', auth()->id())
                ->first();

            if (!$pendaftar) {
                return redirect()->route('pendaftar.dashboard')
                    ->with('error', 'Data pendaftaran tidak ditemukan.');
            }

            return view('pendaftar.kartu-pdf', compact('pendaftar'));
        } catch (\Exception $e) {
            \Log::error('Error cetak kartu: ' . $e->getMessage());
            return back()->with('error', 'Gagal mencetak kartu pendaftaran.');
        }
    }

    public function cetakBuktiBayar()
    {
        try {
            $pendaftar = Pendaftar::with(['dataSiswa', 'jurusan', 'user'])
                ->where('user_id', auth()->id())
                ->first();
            
            $pembayaran = Pembayaran::where('pendaftar_id', $pendaftar->id)
                ->where('status', 'VERIFIED')
                ->latest()
                ->first();

            if (!$pembayaran) {
                return back()->with('error', 'Belum ada pembayaran yang terverifikasi.');
            }

            return view('pendaftar.bukti-bayar-pdf', compact('pendaftar', 'pembayaran'));
        } catch (\Exception $e) {
            \Log::error('Error cetak bukti bayar: ' . $e->getMessage());
            return back()->with('error', 'Gagal mencetak bukti pembayaran.');
        }
    }
}
