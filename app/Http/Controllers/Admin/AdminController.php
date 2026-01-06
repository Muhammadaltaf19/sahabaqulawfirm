<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Berita;
use App\Models\Tim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        // Statistics
        $totalUsers = User::where('is_admin', false)->count();
        $totalBerita = Berita::count();
        $totalTim = Tim::count();
        $timAktif = Tim::where('aktif', true)->count();
        
        // Recent data
        $recentBerita = Berita::latest()->limit(5)->get();
        $recentTim = Tim::latest()->limit(5)->get();
        $recentUsers = User::where('is_admin', false)->latest()->limit(5)->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalBerita' => $totalBerita,
            'totalKonsultasi' => $totalTim, // Reuse variable name for compatibility
            'konsultasiBaru' => $timAktif, // Reuse variable name for compatibility
            'recentBerita' => $recentBerita,
            'recentTim' => $recentTim,
            'recentUsers' => $recentUsers,
        ]);
    }
}
