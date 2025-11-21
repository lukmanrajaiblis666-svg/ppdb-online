<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard Eksekutif Kepala Sekolah - {{ date('d/m/Y') }}</title>
    <style>
        @media screen {
            .print-controls { position: fixed; top: 10px; right: 10px; z-index: 1000; }
            .print-btn { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-left: 5px; }
            .print-btn:hover { background: #0056b3; }
        }
        @media print {
            .print-controls { display: none !important; }
            body { margin: 0; }
        }
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 15px; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #333; padding-bottom: 15px; }
        .logo { font-size: 20px; font-weight: bold; color: #1e4d8b; }
        .school-name { font-size: 16px; font-weight: bold; margin: 8px 0; }
        .kpi-container { display: flex; justify-content: space-between; margin: 20px 0; }
        .kpi-card { border: 1px solid #ddd; padding: 15px; text-align: center; width: 23%; }
        .kpi-number { font-size: 18px; font-weight: bold; color: #1e4d8b; }
        .kpi-label { font-size: 10px; color: #666; margin-top: 5px; }
        .section-title { background: #f8f9fa; padding: 10px; font-weight: bold; border-left: 4px solid #1e4d8b; margin: 20px 0 10px 0; }
        .data-table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        .data-table th, .data-table td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        .data-table th { background: #f8f9fa; font-weight: bold; }
        .progress-bar { background: #e9ecef; height: 15px; border-radius: 3px; overflow: hidden; }
        .progress-fill { height: 100%; background: #28a745; }
        .progress-fill.warning { background: #ffc107; }
        .progress-fill.danger { background: #dc3545; }
        .stats-grid { display: flex; justify-content: space-between; margin: 15px 0; }
        .stats-item { text-align: center; width: 30%; }
        .footer { text-align: center; margin-top: 30px; font-size: 9px; color: #666; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="print-controls">
        <button class="print-btn" onclick="window.print()">🖨️ Print</button>
        <button class="print-btn" onclick="window.close()">❌ Tutup</button>
    </div>
    <div class="header">
        <div class="logo">📊 DASHBOARD EKSEKUTIF KEPALA SEKOLAH</div>
        <div class="school-name">SMK BAKTI NUSANTARA</div>
        <p>Laporan KPI PPDB Online - {{ date('d F Y') }}</p>
    </div>

    <!-- KPI Cards -->
    <div class="kpi-container">
        <div class="kpi-card">
            <div class="kpi-number">{{ $stats['total_pendaftar'] }}/{{ $stats['total_kuota'] }}</div>
            <div class="kpi-label">Pendaftar vs Kuota<br>{{ number_format($stats['rasio_pendaftar_kuota'], 1) }}%</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-number">{{ $stats['terverifikasi'] }}</div>
            <div class="kpi-label">Terverifikasi<br>{{ number_format($stats['rasio_terverifikasi'], 1) }}%</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-number">{{ $stats['sudah_bayar'] }}</div>
            <div class="kpi-label">Sudah Bayar<br>{{ number_format(($stats['sudah_bayar'] / max($stats['total_pendaftar'], 1)) * 100, 1) }}%</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-number">{{ $stats['lulus_seleksi'] }}</div>
            <div class="kpi-label">Lulus Seleksi<br>{{ number_format(($stats['lulus_seleksi'] / max($stats['total_pendaftar'], 1)) * 100, 1) }}%</div>
        </div>
    </div>

    <!-- Status per Jurusan -->
    <div class="section-title">📚 Status Pendaftaran per Jurusan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Jurusan</th>
                <th>Pendaftar</th>
                <th>Kuota</th>
                <th>Rasio</th>
                <th>Progress</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jurusan_stats as $jurusan)
            <tr>
                <td>{{ $jurusan['nama'] }}</td>
                <td>{{ $jurusan['jumlah'] }}</td>
                <td>{{ $jurusan['kuota'] }}</td>
                <td>{{ number_format($jurusan['rasio'], 1) }}%</td>
                <td>
                    <div class="progress-bar">
                        <div class="progress-fill {{ $jurusan['rasio'] > 100 ? 'danger' : ($jurusan['rasio'] > 80 ? 'warning' : '') }}" 
                             style="width: {{ min($jurusan['rasio'], 100) }}%"></div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Komposisi Asal Wilayah -->
    <div class="section-title">🗺️ Komposisi Asal Wilayah (Top 10)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Wilayah</th>
                <th>Jumlah Pendaftar</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach(array_slice($asal_sekolah_stats, 0, 10) as $index => $wilayah)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $wilayah['wilayah'] }}</td>
                <td>{{ $wilayah['jumlah'] }}</td>
                <td>{{ number_format(($wilayah['jumlah'] / max($stats['total_pendaftar'], 1)) * 100, 1) }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Indikator Kinerja Utama -->
    <div class="section-title">📈 Indikator Kinerja Utama</div>
    <div class="stats-grid">
        <div class="stats-item">
            <div class="kpi-number" style="color: {{ $stats['rasio_pendaftar_kuota'] > 100 ? '#dc3545' : '#28a745' }}">
                {{ number_format($stats['rasio_pendaftar_kuota'], 1) }}%
            </div>
            <div class="kpi-label">Tingkat Peminat</div>
        </div>
        <div class="stats-item">
            <div class="kpi-number" style="color: #1e4d8b">{{ number_format($stats['rasio_terverifikasi'], 1) }}%</div>
            <div class="kpi-label">Tingkat Verifikasi</div>
        </div>
        <div class="stats-item">
            <div class="kpi-number" style="color: #28a745">{{ number_format(($stats['sudah_bayar'] / max($stats['total_pendaftar'], 1)) * 100, 1) }}%</div>
            <div class="kpi-label">Tingkat Pembayaran</div>
        </div>
    </div>

    <div class="footer">
        <p><strong>LAPORAN DASHBOARD EKSEKUTIF PPDB {{ date('Y') }}</strong></p>
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }} | SMK Bakti Nusantara</p>
        <p>Data real-time per tanggal cetak | Untuk keperluan monitoring dan evaluasi</p>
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