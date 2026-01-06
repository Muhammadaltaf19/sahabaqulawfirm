<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * Display listing of published berita
     */
    public function index()
    {
        // Get featured berita (latest published, limit 1)
        $featuredBerita = Berita::where('published', true)
            ->latest()
            ->first();

        // Get secondary beritas (skip featured, limit 3)
        $secondaryBeritas = Berita::where('published', true)
            ->when($featuredBerita, function($query) use ($featuredBerita) {
                $query->where('id', '!=', $featuredBerita->id);
            })
            ->latest()
            ->limit(3)
            ->get();

        // Get all published beritas for grid (paginated, exclude featured and secondary)
        $excludeIds = collect([$featuredBerita?->id])->merge($secondaryBeritas->pluck('id'))->filter()->toArray();
        
        $allBeritas = Berita::where('published', true)
            ->when(count($excludeIds) > 0, function($query) use ($excludeIds) {
                $query->whereNotIn('id', $excludeIds);
            })
            ->latest()
            ->paginate(9);

        return view('berita', compact('featuredBerita', 'secondaryBeritas', 'allBeritas'));
    }
}

