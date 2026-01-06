<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaDetailController extends Controller
{
    /**
     * Show berita detail page
     */
    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)
            ->where('published', true)
            ->firstOrFail();

        // Increment view count
        $berita->increment('dilihat');

        // Get related news (same category, exclude current)
        $relatedBeritas = Berita::where('kategori', $berita->kategori)
            ->where('id', '!=', $berita->id)
            ->where('published', true)
            ->latest()
            ->limit(3)
            ->get();

        // If not enough related news, get latest news
        if ($relatedBeritas->count() < 3) {
            $additionalBeritas = Berita::where('id', '!=', $berita->id)
                ->where('published', true)
                ->latest()
                ->limit(3 - $relatedBeritas->count())
                ->get();
            
            $relatedBeritas = $relatedBeritas->merge($additionalBeritas);
        }

        return view('berita-detail', compact('berita', 'relatedBeritas'));
    }
}

