<?php

namespace App\Http\Controllers;

use App\Models\Tim;
use Illuminate\Http\Request;

class KonsultasiDetailController extends Controller
{
    /**
     * Show lawyer detail page with consultation packages
     */
    public function show($id)
    {
        $tim = Tim::findOrFail($id);
        return view('tim-detail', compact('tim'));
    }
}
