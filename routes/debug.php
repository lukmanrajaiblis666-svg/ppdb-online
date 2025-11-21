<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

// Test page untuk OTP
Route::get('/test-otp-page', function() {
    return view('test-otp');
});

// Debug route untuk test OTP
Route::post('/debug-otp', function(Request $request) {
    try {
        \Log::info('Debug OTP Request', [
            'method' => $request->method(),
            'all_data' => $request->all(),
            'headers' => $request->headers->all(),
            'content_type' => $request->header('Content-Type')
        ]);
        
        // Test validasi
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->toArray()
            ], 422);
        }
        
        // Test cek user existing
        $existingUser = User::where('email', $request->email)->first();
        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => 'Email already exists'
            ], 422);
        }
        
        // Test generate OTP
        $otpRecord = Otp::generate($request->email);
        
        return response()->json([
            'success' => true,
            'message' => 'OTP generated successfully',
            'otp' => $otpRecord->otp,
            'email' => $request->email
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Debug OTP Error', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Exception: ' . $e->getMessage()
        ], 500);
    }
});