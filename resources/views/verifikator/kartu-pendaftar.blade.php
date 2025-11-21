<!DOCTYPE html>
<html>
<head>
    <title>Kartu Pendaftar - {{ $pendaftar->no_pendaftaran }}</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 20px; 
            background: #f5f5f5;
        }
        .kartu-container {
            width: 350px;
            height: 220px;
            margin: 0 auto;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
        }
        .kartu-container::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .header {
            text-align: center;
            color: white;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }
        .header h3 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
        }
        .header h4 {
            margin: 2px 0;
            font-size: 12px;
            font-weight: normal;
            opacity: 0.9;
        }
        .content {
            display: flex;
            gap: 15px;
            position: relative;
            z-index: 2;
        }
        .foto-container {
            width: 80px;
            height: 100px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .foto-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .foto-placeholder {
            color: #ccc;
            font-size: 12px;
            text-align: center;
            padding: 10px;
        }
        .data {
            flex: 1;
            color: white;
        }
        .data-row {
            margin-bottom: 8px;
            font-size: 11px;
        }
        .data-label {
            font-weight: bold;
            opacity: 0.8;
        }
        .data-value {
            font-weight: bold;
            margin-top: 2px;
        }
        .no-pendaftaran {
            background: rgba(255,255,255,0.2);
            padding: 4px 8px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 12px;
            letter-spacing: 1px;
        }
        .status-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        .footer {
            position: absolute;
            bottom: 10px;
            right: 15px;
            color: rgba(255,255,255,0.7);
            font-size: 9px;
        }
        @media print {
            body { background: white; }
            .kartu-container { 
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="kartu-container">
        <div class="status-badge">
            @if($pendaftar->status === 'ADM_PASS')
                VERIFIED
            @elseif($pendaftar->status === 'PAID')
                PAID
            @else
                PENDING
            @endif
        </div>
        
        <div class="header">
            <h3>SMK BAKTI NUSANTARA 666</h3>
            <h4>KARTU PENDAFTAR PPDB {{ date('Y') }}</h4>
        </div>
        
        <div class="content">
            <div class="foto-container">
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
                
                @if($fotoExists && $fotoBase64)
                    <img src="data:image/jpeg;base64,{{ $fotoBase64 }}" alt="Pas Foto" style="width: 100%; height: 100%; object-fit: cover;">
                @elseif($fotoBerkas && $fotoBerkas->file_path)
                    <img src="{{ url('storage/' . $fotoBerkas->file_path) }}" alt="Pas Foto" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div class="foto-placeholder">
                        📷<br>
                        <small>Pas Foto<br>3x4</small>
                    </div>
                @endif
            </div>
            
            <div class="data">
                <div class="data-row">
                    <div class="data-label">No. Pendaftaran</div>
                    <div class="data-value no-pendaftaran">{{ $pendaftar->no_pendaftaran }}</div>
                </div>
                
                <div class="data-row">
                    <div class="data-label">Nama Lengkap</div>
                    <div class="data-value">{{ $pendaftar->dataSiswa->nama ?? 'Belum diisi' }}</div>
                </div>
                
                <div class="data-row">
                    <div class="data-label">Jurusan</div>
                    <div class="data-value">{{ $pendaftar->jurusan->kode ?? 'Belum dipilih' }}</div>
                </div>
                
                <div class="data-row">
                    <div class="data-label">Tanggal Lahir</div>
                    <div class="data-value">
                        @if($pendaftar->dataSiswa && $pendaftar->dataSiswa->tgl_lahir)
                            {{ $pendaftar->dataSiswa->tgl_lahir->format('d/m/Y') }}
                        @else
                            Belum diisi
                        @endif
                    </div>
                </div>
                
                <div class="data-row">
                    <div class="data-label">Asal Sekolah</div>
                    <div class="data-value">{{ $pendaftar->asalSekolah->nama_sekolah ?? 'Belum diisi' }}</div>
                </div>
            </div>
        </div>
        
        <div class="footer">
            Dicetak: {{ date('d/m/Y H:i') }}
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>