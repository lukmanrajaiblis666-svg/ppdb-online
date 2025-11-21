<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kode OTP PPDB Online</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 30px; }
        .otp-code { font-size: 32px; font-weight: bold; color: #4a90e2; text-align: center; background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; letter-spacing: 5px; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="color: #4a90e2;">PPDB Online</h2>
            <p>Kode Verifikasi Registrasi</p>
        </div>
        
        <p>Halo,</p>
        <p>Terima kasih telah mendaftar di sistem PPDB Online. Gunakan kode OTP berikut untuk menyelesaikan registrasi Anda:</p>
        
        <div class="otp-code">{{ $otp }}</div>
        
        <p><strong>Penting:</strong></p>
        <ul>
            <li>Kode OTP ini berlaku selama 10 menit</li>
            <li>Jangan bagikan kode ini kepada siapapun</li>
            <li>Jika Anda tidak melakukan registrasi, abaikan email ini</li>
        </ul>
        
        <div class="footer">
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
            <p>&copy; {{ date('Y') }} PPDB Online. All rights reserved.</p>
        </div>
    </div>
</body>
</html>