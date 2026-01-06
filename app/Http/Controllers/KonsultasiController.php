<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    /**
     * Show the konsultasi page.
     */
    public function index()
    {
        $layanans = \App\Models\Layanan::aktif()->with(['tim', 'bidangPraktik'])->get();
        return view('konsultasi', compact('layanans'));
    }

    /**
     * Store a new konsultasi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'perihal' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        // Jika user sudah login, ambil user_id
        if (auth()->check() && !auth()->user()->is_admin) {
            $validated['user_id'] = auth()->id();
        }

        // Set status default
        $validated['status'] = 'baru';

        Konsultasi::create($validated);

        return redirect()->route('konsultasi')
            ->with('success', 'Konsultasi Anda berhasil dikirim. Tim kami akan segera menghubungi Anda.');
    }
}
