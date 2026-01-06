<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $konsultasis = Konsultasi::with('user')->latest()->paginate(10);
        
        // Ambil konten halaman konsultasi dari pengaturan
        $konten = [
            'hero_badge' => Pengaturan::getValue('konsultasi_hero_badge', '🏪 Toko Hukum Terpercaya'),
            'hero_title' => Pengaturan::getValue('konsultasi_hero_title', 'Temukan Layanan Hukum'),
            'hero_subtitle' => Pengaturan::getValue('konsultasi_hero_subtitle', 'Profesional'),
            'hero_description' => Pengaturan::getValue('konsultasi_hero_description', 'Jelajahi berbagai layanan hukum dari advokat berpengalaman dengan berbagai keahlian dan spesialisasi.'),
        ];
        
        return view('admin.konsultasi.index', compact('konsultasis', 'konten'));
    }
    
    /**
     * Update konten halaman konsultasi.
     */
    public function updateKonten(Request $request)
    {
        $validated = $request->validate([
            'hero_badge' => 'required|string|max:255',
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string|max:255',
            'hero_description' => 'required|string',
        ]);

        Pengaturan::setValue('konsultasi_hero_badge', $validated['hero_badge'], 'text', 'konsultasi');
        Pengaturan::setValue('konsultasi_hero_title', $validated['hero_title'], 'text', 'konsultasi');
        Pengaturan::setValue('konsultasi_hero_subtitle', $validated['hero_subtitle'], 'text', 'konsultasi');
        Pengaturan::setValue('konsultasi_hero_description', $validated['hero_description'], 'text', 'konsultasi');

        return redirect()->route('admin.konsultasi.index')
            ->with('success', 'Konten halaman konsultasi berhasil diperbarui.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.konsultasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'perihal' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        Konsultasi::create($validated);

        return redirect()->route('admin.konsultasi.index')
            ->with('success', 'Konsultasi berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Konsultasi $konsultasi)
    {
        return view('admin.konsultasi.show', compact('konsultasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Konsultasi $konsultasi)
    {
        return view('admin.konsultasi.edit', compact('konsultasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Konsultasi $konsultasi)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'perihal' => 'required|string|max:255',
            'pesan' => 'required|string',
            'status' => 'required|in:baru,diproses,selesai,ditolak',
            'balasan' => 'nullable|string',
        ]);

        if ($request->filled('balasan') && $konsultasi->status !== 'selesai') {
            $validated['dibalas_at'] = now();
        }

        $konsultasi->update($validated);

        return redirect()->route('admin.konsultasi.index')
            ->with('success', 'Konsultasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Konsultasi $konsultasi)
    {
        $konsultasi->delete();

        return redirect()->route('admin.konsultasi.index')
            ->with('success', 'Konsultasi berhasil dihapus.');
    }
}
