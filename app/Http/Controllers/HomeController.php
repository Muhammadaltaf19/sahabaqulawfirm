<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\BidangPraktik;
use App\Models\Tim;
use App\Models\Layanan;
use App\Models\Pengaturan;

class HomeController extends Controller
{
    /**
     * Display the home page
     */
    public function index()
    {
        // Get latest published beritas (limit 4)
        $beritas = Berita::where('published', true)
            ->latest()
            ->limit(4)
            ->get();

        // Get featured berita for hero
        $featuredBerita = Berita::where('published', true)
            ->latest()
            ->first();

        // Get active bidang praktiks (limit 3)
        $bidangPraktiks = BidangPraktik::aktif()
            ->limit(3)
            ->get();

        // Get active tims (limit 4)
        $tims = Tim::aktif()
            ->limit(4)
            ->get();

        // Get active layanans (limit 2)
        $layanans = Layanan::aktif()
            ->with(['tim', 'bidangPraktik'])
            ->limit(2)
            ->get();

        // Get stats from pengaturan
        $stats = [
            'kasus_ditangani' => Pengaturan::getValue('stats_kasus_ditangani', '500+'),
            'tingkat_keberhasilan' => Pengaturan::getValue('stats_tingkat_keberhasilan', '95%'),
            'bidang_keahlian' => Pengaturan::getValue('stats_bidang_keahlian', '15+'),
            'tahun_pengalaman' => Pengaturan::getValue('stats_tahun_pengalaman', '6+'),
        ];

        return view('lawportal', compact('beritas', 'featuredBerita', 'bidangPraktiks', 'tims', 'layanans', 'stats'));
    }
}

