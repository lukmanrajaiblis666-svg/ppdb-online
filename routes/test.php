<?php

use Illuminate\Support\Facades\Route;
use App\Models\Otp;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;

// Test route untuk debug OTP
Route::get('/test-otp/{email}', function($email) {
    try {
        // Generate OTP
        $otpRecord = Otp::generate($email);
        
        // Test kirim email
        Mail::to($email)->send(new OtpMail($otpRecord->otp));
        
        return response()->json([
            'success' => true,
            'message' => 'OTP berhasil dikirim',
            'otp_for_testing' => $otpRecord->otp,
            'email' => $email,
            'expires_at' => $otpRecord->expires_at
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ]);
    }
});

// Test mail config
Route::get('/test-mail-config', function() {
    return response()->json([
        'mail_mailer' => config('mail.default'),
        'mail_host' => config('mail.mailers.smtp.host'),
        'mail_port' => config('mail.mailers.smtp.port'),
        'mail_username' => config('mail.mailers.smtp.username'),
        'mail_encryption' => config('mail.mailers.smtp.encryption'),
        'mail_from_address' => config('mail.from.address'),
        'mail_from_name' => config('mail.from.name'),
    ]);
});