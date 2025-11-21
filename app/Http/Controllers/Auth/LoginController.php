<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function redirectTo()
    {
        $user = Auth::user();
        
        switch ($user->role) {
            case 'admin':
                return '/admin/dashboard';
            case 'verifikator_adm':
                return '/verifikator/dashboard';
            case 'keuangan':
                return '/keuangan/dashboard';
            case 'kepsek':
            case 'manajemen':
                return '/manajemen/dashboard';
            case 'pendaftar':
                return '/pendaftar/dashboard';
            default:
                return '/admin/dashboard';
        }
    }
}
