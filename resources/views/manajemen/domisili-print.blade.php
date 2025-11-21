<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Analisis Domisili Pendaftar - {{ date('d/m/Y') }}</title>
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
        .summary-box { background: #f8f9fa; padding: 15px; border: 1px solid #ddd; margin: 20px 0; text-align: center; }
        .summary-number { font-size: 24px; font-weight: bold; color: #1e4d8b; }
        .data-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .data-table th, .data-table td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        .data-table th { background: #f8f9fa; font-weight: bold; }
        .data-table tr:nth-child(even) { background: #f9f9f9; }
        .percentage-bar { background: #e9ecef; height: 20px; border-radius: 3px; overflow: hidden; position: relative; }
        .percentage-fill { height: 100%; background: #28a745; }
        .percentage-text { position: absolute; top: 2px; left: 5px; font-size: 10px; font-weight: bold; }
        .footer { text-align: center; margin-top: 30px; font-size: 9px; color: #666; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="print-controls">
        <button class="print-btn" onclick="window.print()">🖨️ Print</button>
        <button class="print-btn" onclick="window.close()">❌ Tutup</button>
    </div>
    <div class="header">
        <div class="logo">🗺️ ANALISIS DOMISILI PENDAFTAR</div>
        <div class="school-name">SMK BAKTI NUSANTARA</div>
        <p>Laporan Sebaran Geografis PPDB Online - {{ date('d F Y') }}</p>
    </div>

    <div class="summary-box">
        <div class="summary-number">{{ $total_pendaftar }}</div>
        <p><strong>Total Pendaftar Terdaftar</strong></p>
        <p>Data sebaran berdasarkan kota asal pendaftar</p>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 30%">Kota/Wilayah</th>
                <th style="width: 15%">Jumlah</th>
                <th style="width: 15%">Persentase</th>
                <th style="width: 35%">Visualisasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($domisili_stats as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $item['kota'] }}</strong></td>
                <td>{{ $item['jumlah'] }} orang</td>
                <td>{{ number_format($item['persentase'], 1) }}%</td>
                <td>
                    <div class="percentage-bar">
                        <div class="percentage-fill" style="width: {{ $item['persentase'] }}%"></div>
                        <div class="percentage-text">{{ number_format($item['persentase'], 1) }}%</div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if(count($domisili_stats) > 0)
    <div style="margin: 20px 0; padding: 15px; background: #e8f4fd; border-left: 4px solid #1e4d8b;">
        <h4 style="margin: 0 0 10px 0;">📊 Ringkasan Analisis:</h4>
        <ul style="margin: 0; padding-left: 20px;">
            <li><strong>Wilayah Terbanyak:</strong> {{ $domisili_stats[0]['kota'] ?? '-' }} ({{ number_format($domisili_stats[0]['persentase'] ?? 0, 1) }}%)</li>
            <li><strong>Total Wilayah:</strong> {{ count($domisili_stats) }} kota/kabupaten</li>
            <li><strong>Sebaran:</strong> 
                @if(count($domisili_stats) > 0 && $domisili_stats[0]['persentase'] > 50)
                    Terkonsentrasi di {{ $domisili_stats[0]['kota'] }}
                @else
                    Tersebar merata di berbagai wilayah
                @endif
            </li>
        </ul>
    </div>
    @endif

    <div class="footer">
        <p><strong>LAPORAN ANALISIS DOMISILI PPDB {{ date('Y') }}</strong></p>
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }} | SMK Bakti Nusantara</p>
        <p>Data berdasarkan informasi kota yang diisi pendaftar saat registrasi</p>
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