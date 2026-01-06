<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Tim;
use App\Models\BidangPraktik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $layanans = Layanan::with(['tim', 'bidangPraktik'])->orderBy('urutan')->paginate(10);
        return view('admin.layanan.index', compact('layanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tims = Tim::aktif()->get();
        $bidangPraktiks = BidangPraktik::aktif()->get();
        return view('admin.layanan.create', compact('tims', 'bidangPraktiks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tim_id' => 'nullable|exists:tims,id',
            'bidang_praktik_id' => 'nullable|exists:bidang_praktiks,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori' => 'required|string|max:255',
            'harga_mulai' => 'required|numeric|min:0',
            'total_klien' => 'nullable|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'total_review' => 'nullable|integer|min:0',
            'premium' => 'nullable|boolean',
            'aktif' => 'nullable|boolean',
            'urutan' => 'nullable|integer',
        ]);

        $validated['premium'] = $request->has('premium');
        $validated['aktif'] = $request->has('aktif');
        $validated['total_klien'] = $validated['total_klien'] ?? 0;
        $validated['rating'] = $validated['rating'] ?? 0;
        $validated['total_review'] = $validated['total_review'] ?? 0;
        $validated['urutan'] = $validated['urutan'] ?? Layanan::max('urutan') + 1;

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('layanans', 'public');
        }

        Layanan::create($validated);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Layanan $layanan)
    {
        $layanan->load(['tim', 'bidangPraktik']);
        return view('admin.layanan.show', compact('layanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Layanan $layanan)
    {
        $tims = Tim::aktif()->get();
        $bidangPraktiks = BidangPraktik::aktif()->get();
        return view('admin.layanan.edit', compact('layanan', 'tims', 'bidangPraktiks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'tim_id' => 'nullable|exists:tims,id',
            'bidang_praktik_id' => 'nullable|exists:bidang_praktiks,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori' => 'required|string|max:255',
            'harga_mulai' => 'required|numeric|min:0',
            'total_klien' => 'nullable|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'total_review' => 'nullable|integer|min:0',
            'premium' => 'nullable|boolean',
            'aktif' => 'nullable|boolean',
            'urutan' => 'nullable|integer',
        ]);

        $validated['premium'] = $request->has('premium');
        $validated['aktif'] = $request->has('aktif');

        if ($request->hasFile('gambar')) {
            if ($layanan->gambar) {
                Storage::disk('public')->delete($layanan->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('layanans', 'public');
        }

        $layanan->update($validated);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Layanan $layanan)
    {
        if ($layanan->gambar) {
            Storage::disk('public')->delete($layanan->gambar);
        }
        $layanan->delete();

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
