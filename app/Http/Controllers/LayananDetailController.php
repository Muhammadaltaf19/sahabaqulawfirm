<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananDetailController extends Controller
{
    /**
     * Show layanan detail page
     */
    public function show($id)
    {
        $layanan = Layanan::with(['tim', 'bidangPraktik'])->findOrFail($id);
        return view('layanan-detail', compact('layanan'));
    }
}
