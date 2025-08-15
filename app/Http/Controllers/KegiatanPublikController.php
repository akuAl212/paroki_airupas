<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;

class KegiatanPublikController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::orderBy('tanggal_mulai', 'desc')->get();
        return view('kegiatan', compact('kegiatan'));
    }

    public function show($slug)
    {
        $kegiatan = Kegiatan::where('slug', $slug)->firstOrFail();
        return view('kegiatan_detail', compact('kegiatan'));
    }

}
