<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        $stats = [
            'kasus_ditangani' => Pengaturan::getValue('stats_kasus_ditangani', '500+'),
            'tingkat_keberhasilan' => Pengaturan::getValue('stats_tingkat_keberhasilan', '95%'),
            'bidang_keahlian' => Pengaturan::getValue('stats_bidang_keahlian', '15+'),
            'tahun_pengalaman' => Pengaturan::getValue('stats_tahun_pengalaman', '6+'),
        ];

        $kontak = [
            'alamat' => Pengaturan::getValue('kontak_alamat', 'Jakarta, Indonesia'),
            'telepon' => Pengaturan::getValue('kontak_telepon', '+62 21 1234 5678'),
            'email' => Pengaturan::getValue('kontak_email', 'info@hukumfirma.com'),
        ];

        return view('admin.pengaturan.index', compact('stats', 'kontak'));
    }

    /**
     * Update settings.
     */
    public function update(Request $request)
    {
        // Update Stats
        Pengaturan::setValue('stats_kasus_ditangani', $request->input('stats_kasus_ditangani'), 'text', 'stats');
        Pengaturan::setValue('stats_tingkat_keberhasilan', $request->input('stats_tingkat_keberhasilan'), 'text', 'stats');
        Pengaturan::setValue('stats_bidang_keahlian', $request->input('stats_bidang_keahlian'), 'text', 'stats');
        Pengaturan::setValue('stats_tahun_pengalaman', $request->input('stats_tahun_pengalaman'), 'text', 'stats');

        // Update Kontak
        Pengaturan::setValue('kontak_alamat', $request->input('kontak_alamat'), 'text', 'kontak');
        Pengaturan::setValue('kontak_telepon', $request->input('kontak_telepon'), 'text', 'kontak');
        Pengaturan::setValue('kontak_email', $request->input('kontak_email'), 'text', 'kontak');

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
