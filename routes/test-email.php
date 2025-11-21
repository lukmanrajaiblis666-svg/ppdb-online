<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

Route::get('/test-email', function () {
    try {
        // Test email sederhana
        Mail::raw('Test email dari PPDB Online', function ($message) {
            $message->to('lukmanrajaiblis666@gmail.com')
                    ->subject('Test Email PPDB');
        });
        
        return 'Email test berhasil dikirim!';
    } catch (Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});