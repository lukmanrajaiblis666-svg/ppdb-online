<!DOCTYPE html>
<html>
<head>
    <title>Rekap Keuangan PPDB {{ date('Y') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .total-row { background-color: #e8f4fd; font-weight: bold; }
        .section { margin: 30px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REKAP KEUANGAN PPDB {{ date('Y') }}</h1>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
    </div>
    
    <div class="section">
        <h2>Rekap Per Gelombang</h2>
        <table>
            <thead>
                <tr>
                    <th>Gelombang</th>
                    <th>Jumlah Siswa</th>
                    <th>Total Pemasukan</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalGelombangSiswa = 0;
                    $totalGelombangUang = 0;
                @endphp
                @foreach($rekap_gelombang as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jumlah }} siswa</td>
                    <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>
                @php
                    $totalGelombangSiswa += $item->jumlah;
                    $totalGelombangUang += $item->total;
                @endphp
                @endforeach
                <tr class="total-row">
                    <td><strong>TOTAL</strong></td>
                    <td><strong>{{ $totalGelombangSiswa }} siswa</strong></td>
                    <td><strong>Rp {{ number_format($totalGelombangUang, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="section">
        <h2>Rekap Per Jurusan</h2>
        <table>
            <thead>
                <tr>
                    <th>Jurusan</th>
                    <th>Jumlah Siswa</th>
                    <th>Total Pemasukan</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalJurusanSiswa = 0;
                    $totalJurusanUang = 0;
                @endphp
                @foreach($rekap_jurusan as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jumlah }} siswa</td>
                    <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>
                @php
                    $totalJurusanSiswa += $item->jumlah;
                    $totalJurusanUang += $item->total;
                @endphp
                @endforeach
                <tr class="total-row">
                    <td><strong>TOTAL</strong></td>
                    <td><strong>{{ $totalJurusanSiswa }} siswa</strong></td>
                    <td><strong>Rp {{ number_format($totalJurusanUang, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 50px; text-align: right;">
        <p>Dicetak oleh: {{ auth()->user()->nama ?? 'Staff Keuangan' }}</p>
        <p>Jabatan: Staff Keuangan</p>
    </div>
</body>
</html>