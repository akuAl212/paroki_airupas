<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProfilGereja;

class ProfilGerejaController extends Controller
{
    public function index()
    {
        $data = ProfilGereja::all()->groupBy('jenis');
        return view('admin.halaman1_admin.profil.index', compact('data'));
    }

    public function edit($jenis)
    {
        $profil = ProfilGereja::firstOrCreate(['jenis' => $jenis]);
        return view('admin.halaman1_admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['konten' => 'required']);
        $profil = ProfilGereja::findOrFail($id);
        $profil->update(['konten' => $request->konten]);
        return redirect()->route('admin.profil.index')->with('success', 'Berhasil diperbarui!');
    }
}
