<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Pembayaran - {{ $pendaftar->no_pendaftaran }}</title>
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
        .receipt-container { border: 2px solid #333; padding: 20px; margin: 20px 0; }
        .receipt-title { background: #28a745; color: white; padding: 10px; text-align: center; font-weight: bold; margin: -20px -20px 20px -20px; }
        .data-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .data-table td { padding: 8px; border-bottom: 1px solid #ddd; }
        .data-table .label { font-weight: bold; width: 40%; }
        .amount-section { background: #f8f9fa; padding: 15px; margin: 20px 0; border: 1px solid #ddd; }
        .amount-large { font-size: 18px; font-weight: bold; color: #28a745; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="print-controls">
        <button class="print-btn" onclick="window.print()">🖨️ Print</button>
        <button class="print-btn" onclick="window.close()">❌ Tutup</button>
    </div>
    <div class="header">
        <div class="logo">💰 BUKTI PEMBAYARAN</div>
        <div class="school-name">SMK BAKTI NUSANTARA</div>
        <p>Jl. Pendidikan No. 123, Bandung | Telp: (022) 123-4567</p>
    </div>

    <div class="receipt-container">
        <div class="receipt-title">BUKTI PEMBAYARAN PPDB {{ date('Y') }}</div>
        
        <table class="data-table">
            <tr>
                <td class="label">No. Pendaftaran</td>
                <td>: {{ $pendaftar->no_pendaftaran }}</td>
            </tr>
            <tr>
                <td class="label">Nama Siswa</td>
                <td>: {{ $pendaftar->dataSiswa->nama ?? $pendaftar->user->nama }}</td>
            </tr>
            <tr>
                <td class="label">Jurusan</td>
                <td>: {{ $pendaftar->jurusan->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Pembayaran</td>
                <td>: {{ $pembayaran->jenis_pembayaran }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Bayar</td>
                <td>: {{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td>: <strong style="color: #28a745;">TERVERIFIKASI</strong></td>
            </tr>
        </table>

        <div class="amount-section">
            <table style="width: 100%;">
                <tr>
                    <td><strong>Total Biaya PPDB</strong></td>
                    <td style="text-align: right;"><strong>Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Jumlah Dibayar</strong></td>
                    <td style="text-align: right;" class="amount-large">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                </tr>
                @if($pembayaran->sisa_bayar > 0)
                <tr>
                    <td><strong>Sisa Pembayaran</strong></td>
                    <td style="text-align: right; color: #dc3545;"><strong>Rp {{ number_format($pembayaran->sisa_bayar, 0, ',', '.') }}</strong></td>
                </tr>
                @endif
            </table>
        </div>

        @if($pembayaran->keterangan)
        <div style="margin: 15px 0;">
            <strong>Keterangan:</strong><br>
            {{ $pembayaran->keterangan }}
        </div>
        @endif

        <div style="text-align: center; margin: 20px 0;">
            <p><strong>Pembayaran Telah Diverifikasi</strong></p>
            <p>Tanggal Verifikasi: {{ $pembayaran->updated_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="footer">
        <p><strong>CATATAN PENTING:</strong></p>
        <p>• Bukti pembayaran ini sah dan telah diverifikasi oleh panitia PPDB</p>
        <p>• Simpan bukti ini sebagai arsip pribadi</p>
        @if($pembayaran->sisa_bayar > 0)
        <p>• Segera lakukan pelunasan sisa pembayaran</p>
        @endif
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