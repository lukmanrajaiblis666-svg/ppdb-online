<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu Pendaftaran - {{ $pendaftar->no_pendaftaran }}</title>
    <style>
        @media screen {
            .print-controls { position: fixed; top: 10px; right: 10px; z-index: 1000; }
            .print-btn { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-left: 5px; }
            .print-btn:hover { background: #0056b3; }
        }
        @media print {
            body { margin: 0; padding: 15px; }
            .no-print, .print-controls { display: none !important; }
            .navbar, .sidebar, .header-nav, .footer-nav { display: none !important; }
        }
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; background: white; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #1e4d8b; }
        .school-name { font-size: 18px; font-weight: bold; margin: 10px 0; }
        .card-container { border: 2px solid #333; padding: 20px; margin: 20px 0; }
        .card-title { background: #1e4d8b; color: white; padding: 10px; text-align: center; font-weight: bold; margin: -20px -20px 20px -20px; }
        .data-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .data-table td { padding: 8px; border-bottom: 1px solid #ddd; }
        .data-table .label { font-weight: bold; width: 30%; }
        .qr-section { text-align: center; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #666; }
        .foto-container { float: right; width: 100px; height: 130px; border: 2px solid #333; margin: 0 0 15px 15px; display: flex; align-items: center; justify-content: center; background: #f9f9f9; }
        .foto-container img { width: 100%; height: 100%; object-fit: cover; }
        .foto-placeholder { text-align: center; color: #666; font-size: 10px; padding: 5px; }
        .content-with-foto { overflow: hidden; min-height: 150px; }
        .data-table { width: calc(100% - 130px); }
    </style>
</head>
<body>
    <div class="print-controls">
        <button class="print-btn" onclick="window.print()">🖨️ Print</button>
        <button class="print-btn" onclick="window.close()">❌ Tutup</button>
    </div>
    <div class="header">
        <div class="logo">🎓 PPDB ONLINE</div>
        <div class="school-name">SMK BAKTI NUSANTARA</div>
        <p>Jl. Pendidikan No. 123, Bandung | Telp: (022) 123-4567</p>
    </div>

    <div class="card-container">
        <div class="card-title">KARTU PENDAFTARAN PESERTA DIDIK BARU</div>
        
        <div class="content-with-foto">
            @php
                $fotoBerkas = $pendaftar->berkas->where('jenis_berkas', 'foto')->first();
                $fotoExists = false;
                $fotoBase64 = null;
                
                if ($fotoBerkas && $fotoBerkas->file_path) {
                    $fotoPath = storage_path('app/public/' . $fotoBerkas->file_path);
                    if (file_exists($fotoPath)) {
                        try {
                            $fotoContent = file_get_contents($fotoPath);
                            if ($fotoContent !== false) {
                                $fotoBase64 = base64_encode($fotoContent);
                                $fotoExists = true;
                            }
                        } catch (Exception $e) {
                            // Foto tidak bisa dibaca
                        }
                    }
                }
            @endphp
            
            <div class="foto-container">
                @if($fotoExists && $fotoBase64)
                    <img src="data:image/jpeg;base64,{{ $fotoBase64 }}" alt="Pas Foto">
                @else
                    <div class="foto-placeholder">
                        📷<br>
                        <small>Pas Foto<br>3x4</small>
                    </div>
                @endif
            </div>
        
        <table class="data-table">
            <tr>
                <td class="label">No. Pendaftaran</td>
                <td>: {{ $pendaftar->no_pendaftaran }}</td>
            </tr>
            <tr>
                <td class="label">Nama Lengkap</td>
                <td>: {{ $pendaftar->dataSiswa->nama ?? $pendaftar->user->nama }}</td>
            </tr>
            <tr>
                <td class="label">NIK</td>
                <td>: {{ $pendaftar->dataSiswa->nik ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">NISN</td>
                <td>: {{ $pendaftar->dataSiswa->nisn ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td>: {{ $pendaftar->dataSiswa->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
                <td class="label">Tempat, Tanggal Lahir</td>
                <td>: {{ $pendaftar->dataSiswa->tmp_lahir ?? '-' }}, {{ $pendaftar->dataSiswa->tgl_lahir ? date('d/m/Y', strtotime($pendaftar->dataSiswa->tgl_lahir)) : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td>: {{ $pendaftar->dataSiswa->alamat ?? $pendaftar->user->alamat }}</td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td>: {{ $pendaftar->user->email }}</td>
            </tr>
            <tr>
                <td class="label">No. HP</td>
                <td>: {{ $pendaftar->user->hp }}</td>
            </tr>
            <tr>
                <td class="label">Jurusan Pilihan</td>
                <td>: {{ $pendaftar->jurusan->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Gelombang</td>
                <td>: {{ $pendaftar->gelombang->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td>: {{ $pendaftar->status }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Daftar</td>
                <td>: {{ $pendaftar->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
        </div>

        <div class="qr-section">
            <p><strong>Kode QR Verifikasi</strong></p>
            <div style="border: 1px solid #ccc; width: 100px; height: 100px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                QR: {{ $pendaftar->no_pendaftaran }}
            </div>
        </div>
    </div>

    <div class="footer">
        <p><strong>PENTING:</strong></p>
        <p>• Kartu ini wajib dibawa saat verifikasi dokumen</p>
        <p>• Pas foto di kartu sesuai dengan yang diupload saat pendaftaran</p>
        <p>• Simpan kartu ini dengan baik sampai proses pendaftaran selesai</p>
        <p>• Hubungi panitia jika ada kesalahan data</p>
        <br>
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>