<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BidangPraktik;
use Illuminate\Http\Request;

class BidangPraktikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bidangPraktiks = BidangPraktik::orderBy('urutan')->paginate(10);
        return view('admin.bidang-praktik.index', compact('bidangPraktiks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.bidang-praktik.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'icon' => 'nullable|string|max:10',
            'deskripsi' => 'required|string',
            'layanan' => 'nullable|array',
            'layanan.*' => 'string',
            'warna_gradient' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer',
            'aktif' => 'nullable|boolean',
        ]);

        $validated['aktif'] = $request->has('aktif');
        $validated['urutan'] = $validated['urutan'] ?? BidangPraktik::max('urutan') + 1;

        BidangPraktik::create($validated);

        return redirect()->route('admin.bidang-praktik.index')
            ->with('success', 'Bidang praktik berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(BidangPraktik $bidangPraktik)
    {
        return view('admin.bidang-praktik.show', compact('bidangPraktik'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BidangPraktik $bidangPraktik)
    {
        return view('admin.bidang-praktik.edit', compact('bidangPraktik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BidangPraktik $bidangPraktik)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'icon' => 'nullable|string|max:10',
            'deskripsi' => 'required|string',
            'layanan' => 'nullable|array',
            'layanan.*' => 'string',
            'warna_gradient' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer',
            'aktif' => 'nullable|boolean',
        ]);

        $validated['aktif'] = $request->has('aktif');

        $bidangPraktik->update($validated);

        return redirect()->route('admin.bidang-praktik.index')
            ->with('success', 'Bidang praktik berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BidangPraktik $bidangPraktik)
    {
        $bidangPraktik->delete();

        return redirect()->route('admin.bidang-praktik.index')
            ->with('success', 'Bidang praktik berhasil dihapus.');
    }
}
