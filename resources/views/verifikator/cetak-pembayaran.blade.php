<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Pembayaran - {{ date('d/m/Y H:i') }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .text-right { text-align: right; }
        .footer { margin-top: 30px; text-align: right; }
        .summary { margin-top: 20px; padding: 10px; border: 1px solid #000; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN KONFIRMASI PEMBAYARAN</h2>
        <h3>PPDB Online {{ date('Y') }}/{{ date('Y')+1 }}</h3>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong> {{ date('d/m/Y H:i:s') }}<br>
        <strong>Dicetak oleh:</strong> {{ auth()->user()->nama }}<br>
        <strong>Total Pembayaran Pending:</strong> {{ $pembayarans->count() }} transaksi
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Pendaftaran</th>
                <th>Nama Siswa</th>
                <th>Jurusan</th>
                <th>Jenis Pembayaran</th>
                <th>Jumlah Bayar</th>
                <th>Bank Tujuan</th>
                <th>Tanggal Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayarans as $index => $pembayaran)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $pembayaran->pendaftar->no_pendaftaran ?? '-' }}</td>
                <td>{{ $pembayaran->pendaftar->dataSiswa->nama ?? '-' }}</td>
                <td>{{ $pembayaran->pendaftar->jurusan->kode ?? '-' }}</td>
                <td>{{ $pembayaran->jenis_pembayaran }}</td>
                <td class="text-right">Rp {{ number_format($pembayaran->jumlah_bayar) }}</td>
                <td>{{ $pembayaran->bank_tujuan ?? '-' }}</td>
                <td>{{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</td>
                <td>{{ $pembayaran->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <strong>RINGKASAN:</strong><br>
        Total Transaksi: {{ $pembayarans->count() }}<br>
        Total Nominal: Rp {{ number_format($pembayarans->sum('jumlah_bayar')) }}<br>
        Jenis Pembayaran:
        <ul>
            <li>DP: {{ $pembayarans->where('jenis_pembayaran', 'DP')->count() }} transaksi</li>
            <li>LUNAS: {{ $pembayarans->where('jenis_pembayaran', 'LUNAS')->count() }} transaksi</li>
            <li>CICIL: {{ $pembayarans->where('jenis_pembayaran', 'CICIL')->count() }} transaksi</li>
        </ul>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>