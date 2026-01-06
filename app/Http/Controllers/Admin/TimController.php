<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TimController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tims = Tim::orderBy('urutan')->paginate(10);
        return view('admin.tim.index', compact('tims'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tim.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:100',
            'posisi' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'keahlian' => 'nullable|array',
            'keahlian.*' => 'string',
            'pengalaman' => 'nullable|string|max:100',
            'total_klien' => 'nullable|integer',
            'harga_mulai' => 'nullable|numeric',
            'warna_gradient' => 'nullable|string|max:255',
            'topik_hukum' => 'nullable|array',
            'topik_hukum.*' => 'string',
            'premium' => 'nullable|boolean',
            'online' => 'nullable|boolean',
            'urutan' => 'nullable|integer',
            'aktif' => 'nullable|boolean',
        ]);

        $validated['premium'] = $request->has('premium');
        $validated['online'] = $request->has('online');
        $validated['aktif'] = $request->has('aktif');
        $validated['urutan'] = $validated['urutan'] ?? Tim::max('urutan') + 1;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('tims', 'public');
        }

        Tim::create($validated);

        return redirect()->route('admin.tim.index')
            ->with('success', 'Anggota tim berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tim $tim)
    {
        return view('admin.tim.show', compact('tim'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tim $tim)
    {
        return view('admin.tim.edit', compact('tim'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tim $tim)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:100',
            'posisi' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'keahlian' => 'nullable|array',
            'keahlian.*' => 'string',
            'pengalaman' => 'nullable|string|max:100',
            'total_klien' => 'nullable|integer',
            'harga_mulai' => 'nullable|numeric',
            'warna_gradient' => 'nullable|string|max:255',
            'topik_hukum' => 'nullable|array',
            'topik_hukum.*' => 'string',
            'premium' => 'nullable|boolean',
            'online' => 'nullable|boolean',
            'urutan' => 'nullable|integer',
            'aktif' => 'nullable|boolean',
        ]);

        $validated['premium'] = $request->has('premium');
        $validated['online'] = $request->has('online');
        $validated['aktif'] = $request->has('aktif');

        if ($request->hasFile('foto')) {
            if ($tim->foto) {
                Storage::disk('public')->delete($tim->foto);
            }
            $validated['foto'] = $request->file('foto')->store('tims', 'public');
        }

        $tim->update($validated);

        return redirect()->route('admin.tim.index')
            ->with('success', 'Anggota tim berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tim $tim)
    {
        if ($tim->foto) {
            Storage::disk('public')->delete($tim->foto);
        }
        $tim->delete();

        return redirect()->route('admin.tim.index')
            ->with('success', 'Anggota tim berhasil dihapus.');
    }
}
