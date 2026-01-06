<?php

namespace App\Http\Controllers;

use App\Models\BidangPraktik;
use Illuminate\Http\Request;

class BidangPraktikDetailController extends Controller
{
    /**
     * Show bidang praktik detail page
     */
    public function show($id)
    {
        $bidangPraktik = BidangPraktik::where('aktif', true)
            ->findOrFail($id);

        // Get related bidang praktiks (exclude current)
        $relatedBidangPraktiks = BidangPraktik::where('aktif', true)
            ->where('id', '!=', $bidangPraktik->id)
            ->orderBy('urutan')
            ->limit(3)
            ->get();

        return view('bidang-praktik-detail', compact('bidangPraktik', 'relatedBidangPraktiks'));
    }
}

