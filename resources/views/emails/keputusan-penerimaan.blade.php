<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Keputusan Penerimaan PPDB</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4a90e2; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .footer { padding: 15px; text-align: center; font-size: 12px; color: #666; }
        .status-diterima { background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; }
        .status-ditolak { background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>SMK Bakti Nusantara 666</h2>
            <p>Penerimaan Peserta Didik Baru {{ date('Y') }}/{{ date('Y')+1 }}</p>
        </div>
        
        <div class="content">
            @php
                $nama = $pendaftar->dataSiswa->nama ?? $pendaftar->user->name ?? 'Pendaftar';
            @endphp
            
            <p>Kepada Yth,<br><strong>{{ $nama }}</strong></p>
            
            <!-- Debug: Status = {{ $status }} -->
            
            @if($status == 'diterima')
                <div class="status-diterima">
                    <h3>🎉 SELAMAT! ANDA DITERIMA</h3>
                    <p>Kami dengan senang hati memberitahukan bahwa Anda telah <strong>DITERIMA</strong> sebagai siswa baru di:</p>
                    <ul>
                        <li><strong>Sekolah:</strong> SMK Bakti Nusantara 666</li>
                        <li><strong>Jurusan:</strong> {{ $pendaftar->jurusan->nama ?? '-' }}</li>
                        <li><strong>No. Pendaftaran:</strong> {{ $pendaftar->no_pendaftaran ?? '-' }}</li>
                    </ul>
                    
                    <h4>Langkah Selanjutnya:</h4>
                    <ol>
                        <li>Lakukan daftar ulang paling lambat 7 hari setelah pengumuman</li>
                        <li>Siapkan dokumen asli untuk verifikasi</li>
                        <li>Datang ke sekolah sesuai jadwal yang akan diberitahukan</li>
                    </ol>
                </div>
            @else
                <div class="status-ditolak">
                    <h3>Pemberitahuan Hasil Seleksi</h3>
                    <p>Terima kasih atas partisipasi Anda dalam seleksi PPDB SMK Bakti Nusantara 666.</p>
                    <p>Mohon maaf, berdasarkan hasil evaluasi, Anda <strong>belum dapat diterima</strong> pada periode ini.</p>
                    <p>Kami mengapresiasi minat Anda dan mendorong untuk mencoba kembali pada kesempatan berikutnya.</p>
                </div>
            @endif
            
            <p>Jika ada pertanyaan, silakan hubungi:</p>
            <ul>
                <li>📞 Telepon: (022) 123-4567</li>
                <li>📧 Email: info@ppdb.sch.id</li>
                <li>🌐 Website: www.smkbaktinus.sch.id</li>
            </ul>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem PPDB Online.<br>
            © {{ date('Y') }} SMK Bakti Nusantara 666. All rights reserved.</p>
        </div>
    </div>
</body>
</html>