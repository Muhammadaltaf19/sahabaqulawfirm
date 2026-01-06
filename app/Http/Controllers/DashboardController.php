<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show user dashboard
     */
    public function index()
    {
        return view('dashboard.index');
    }

    /**
     * Show user profile
     */
    public function profile()
    {
        return view('dashboard.profile');
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . auth()->id()],
        ]);

        auth()->user()->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}

