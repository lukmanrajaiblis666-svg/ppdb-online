<!DOCTYPE html>
<html>
<head>
    <title>Laporan PPDB {{ date('Y') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 15px; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .stats { display: flex; justify-content: space-around; margin: 15px 0; }
        .stat-box { text-align: center; padding: 10px; border: 1px solid #ddd; flex: 1; margin: 0 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 5px; text-align: left; font-size: 10px; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        h1 { font-size: 18px; margin: 10px 0; }
        h3 { font-size: 14px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PPDB {{ date('Y') }}</h1>
        <p>SMK BAKTI NUSANTARA 666</p>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
    </div>
    
    <div class="stats">
        <div class="stat-box">
            <h3>{{ $stats['total_pendaftar'] }}</h3>
            <p>Total Pendaftar</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['lulus_adm'] }}</h3>
            <p>Lulus Administrasi</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['sudah_bayar'] }}</h3>
            <p>Sudah Bayar</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['lulus_seleksi'] }}</h3>
            <p>Lulus Seleksi</p>
        </div>
    </div>
    
    <h3>Data Pendaftar</h3>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">No. Pendaftaran</th>
                <th width="25%">Nama</th>
                <th width="15%">Jurusan</th>
                <th width="15%">Gelombang</th>
                <th width="15%">Status</th>
                <th width="10%">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftars as $index => $pendaftar)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $pendaftar->no_pendaftaran ?? '-' }}</td>
                <td>{{ $pendaftar->dataSiswa->nama ?? $pendaftar->user->nama ?? 'N/A' }}</td>
                <td>{{ $pendaftar->jurusan->kode ?? 'N/A' }}</td>
                <td>{{ $pendaftar->gelombang->nama ?? 'N/A' }}</td>
                <td>{{ $pendaftar->status }}</td>
                <td>{{ $pendaftar->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>