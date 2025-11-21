<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peta Sebaran Pendaftar</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .stats { margin: 20px 0; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .stat-box { border: 1px solid #ddd; padding: 10px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .mb-2 { margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PETA SEBARAN PENDAFTAR</h2>
        <h3>SMK BAKTI NUSANTARA</h3>
        <p>Tanggal: {{ date('d/m/Y H:i') }}</p>
    </div>

    <div class="stats">
        <h4>STATISTIK SEBARAN</h4>
        <div class="stats-grid">
            <div class="stat-box">
                <strong>{{ $stats['total'] }}</strong><br>
                <small>Total Pendaftar</small>
            </div>
            <div class="stat-box">
                <strong>{{ $stats['kecamatan'] }}</strong><br>
                <small>Kecamatan</small>
            </div>
            <div class="stat-box">
                <strong>{{ $stats['kelurahan'] }}</strong><br>
                <small>Kelurahan</small>
            </div>
            <div class="stat-box">
                <strong>{{ $stats['jurusan'] }}</strong><br>
                <small>Jurusan</small>
            </div>
        </div>
    </div>

    <h4>SEBARAN PER KECAMATAN</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kecamatan</th>
                <th>Jumlah</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sebaran_kecamatan as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item['kecamatan'] }}</td>
                <td class="text-center">{{ $item['jumlah'] }}</td>
                <td class="text-center">{{ number_format(($item['jumlah'] / $stats['total']) * 100, 1) }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>SEBARAN PER JURUSAN</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jurusan</th>
                <th>Jumlah</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sebaran_jurusan as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item['jurusan'] }}</td>
                <td class="text-center">{{ $item['jumlah'] }}</td>
                <td class="text-center">{{ number_format(($item['jumlah'] / $stats['total']) * 100, 1) }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Bandung, {{ date('d F Y') }}</p>
        <p style="margin-top: 60px;">
            <strong>Kepala Sekolah</strong><br>
            SMK Bakti Nusantara
        </p>
    </div>
</body>
</html>