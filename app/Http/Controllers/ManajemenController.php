<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class ManajemenController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        try {
            $stats = [
                'total_pendaftar' => Pendaftar::count(),
                'pending_verifikasi' => Pendaftar::where('status', 'SUBMIT')->count(),
                'terverifikasi' => Pendaftar::where('status', 'ADM_PASS')->count(),
                'sudah_bayar' => Pendaftar::where('status', 'PAID')->count(),
            ];

            return view('manajemen.dashboard', compact('stats'));
        } catch (\Exception $e) {
            \Log::error('Error in manajemen dashboard: ' . $e->getMessage());
            $stats = ['total_pendaftar' => 0, 'pending_verifikasi' => 0, 'terverifikasi' => 0, 'sudah_bayar' => 0];
            return view('manajemen.dashboard', compact('stats'));
        }
    }
}