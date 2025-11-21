<!DOCTYPE html>
<html>
<head>
    <title>Data Pendaftar - {{ date('d/m/Y H:i') }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .status-pending { background-color: #fff3cd; }
        .status-approved { background-color: #d1edff; }
        .status-rejected { background-color: #f8d7da; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA PENDAFTAR</h2>
        <h3>PPDB Online {{ date('Y') }}/{{ date('Y')+1 }}</h3>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong> {{ date('d/m/Y H:i:s') }}<br>
        <strong>Dicetak oleh:</strong> {{ auth()->user()->nama }}<br>
        <strong>Total Data:</strong> {{ $pendaftars->count() }} pendaftar
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Pendaftaran</th>
                <th>Nama Lengkap</th>
                <th>Jurusan</th>
                <th>Tanggal Daftar</th>
                <th>Status</th>
                <th>Verifikator</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftars as $index => $pendaftar)
            <tr class="{{ 
                $pendaftar->status === 'SUBMIT' ? 'status-pending' : 
                ($pendaftar->status === 'ADM_PASS' ? 'status-approved' : 
                ($pendaftar->status === 'ADM_REJECT' ? 'status-rejected' : '')) 
            }}">
                <td>{{ $index + 1 }}</td>
                <td>{{ $pendaftar->no_pendaftaran }}</td>
                <td>{{ $pendaftar->dataSiswa->nama ?? '-' }}</td>
                <td>{{ $pendaftar->jurusan->kode ?? '-' }}</td>
                <td>{{ $pendaftar->created_at->format('d/m/Y') }}</td>
                <td>
                    @if($pendaftar->status === 'SUBMIT')
                        Pending
                    @elseif($pendaftar->status === 'ADM_PASS')
                        Lulus
                    @elseif($pendaftar->status === 'ADM_REJECT')
                        Ditolak
                    @elseif($pendaftar->status === 'REVISION')
                        Revisi
                    @else
                        {{ $pendaftar->status }}
                    @endif
                </td>
                <td>{{ $pendaftar->user_verifikasi_adm ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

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