<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Otp;
use App\Mail\OtpMail;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/pendaftar/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except(['sendOtp', 'verifyOtp']);
        $this->middleware('throttle:10,1')->only(['sendOtp']);
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }
    
    public function sendOtp(Request $request)
    {
        try {
            // Log request untuk debugging
            \Log::info('OTP Request received', [
                'email' => $request->input('email'),
                'method' => $request->method(),
                'content_type' => $request->header('Content-Type'),
                'all_data' => $request->all(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            
            // Validasi input
            if (!$request->has('email') || empty($request->email)) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Email wajib diisi'
                ], 422);
            }
            
            // Validasi format email
            if (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Format email tidak valid'
                ], 422);
            }
            
            // Validasi panjang email
            if (strlen($request->email) > 255) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Email terlalu panjang (maksimal 255 karakter)'
                ], 422);
            }
            
            // Cek apakah email sudah terdaftar
            $existingUser = User::where('email', $request->email)->first();
            if ($existingUser) {
                \Log::warning('Email already registered', ['email' => $request->email]);
                return response()->json([
                    'success' => false, 
                    'message' => 'Email sudah terdaftar. Silakan gunakan email lain atau login.'
                ], 422);
            }
            
            // Generate OTP
            \Log::info('Generating OTP', ['email' => $request->email]);
            $otpRecord = Otp::generate($request->email);
            
            if (!$otpRecord) {
                throw new \Exception('Gagal membuat OTP');
            }
            
            // Log untuk debugging
            \Log::info('OTP generated successfully', [
                'email' => $request->email,
                'otp_id' => $otpRecord->id,
                'expires_at' => $otpRecord->expires_at
            ]);
            
            // Kirim email
            \Log::info('Sending OTP email', ['email' => $request->email]);
            Mail::to($request->email)->send(new OtpMail($otpRecord->otp));
            
            \Log::info('OTP email sent successfully', ['email' => $request->email]);
            
            $response = [
                'success' => true, 
                'message' => 'OTP berhasil dikirim ke email Anda'
            ];
            
            return response()->json($response);
            
        } catch (\Exception $e) {
            \Log::error('Failed to send OTP', [
                'email' => $request->email ?? 'unknown',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Gagal mengirim OTP: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6'
        ]);
        
        if (Otp::verify($request->email, $request->otp)) {
            return response()->json(['success' => true, 'message' => 'OTP berhasil diverifikasi']);
        }
        
        return response()->json(['success' => false, 'message' => 'OTP tidak valid atau sudah expired']);
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'kota' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'otp' => ['required', 'string', 'size:6'],
        ]);
    }
    
    public function register(Request $request)
    {
        // Check if OTP exists and is used (meaning it was verified)
        $otpRecord = Otp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('is_used', true)
            ->first();
            
        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'OTP tidak valid atau belum diverifikasi'])->withInput();
        }
        
        $this->validator($request->all())->validate();
        
        $user = $this->create($request->all());
        
        // Delete used OTP
        $otpRecord->delete();
        
        $this->guard()->login($user);
        
        return $this->registered($request, $user) ?: redirect($this->redirectPath());
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'hp' => $data['hp'],
            'alamat' => $data['alamat'],
            'kota' => $data['kota'],
            'password' => Hash::make($data['password']),
            'role' => 'pendaftar',
            'aktif' => true,
        ]);
    }
}
