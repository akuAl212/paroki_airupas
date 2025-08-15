<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PetugasGereja;
use Illuminate\Support\Facades\Storage;

class PetugasGerejaController extends Controller
{
    public function index()
    {
        $petugas = PetugasGereja::all();
        return view('admin.halaman1_admin.petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('admin.halaman1_admin.petugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:pastor_paroki,sekretariat,petugas_paroki',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $data = $request->only(['nama', 'kategori', 'keterangan']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('petugas', 'public');
        }

        PetugasGereja::create($data);

        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function edit(PetugasGereja $petugas)
    {
        return view('admin.halaman1_admin.petugas.edit', compact('petugas'));
    }

    public function update(Request $request, PetugasGereja $petugas)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:pastor_paroki,sekretariat,petugas_paroki',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $data = $request->only(['nama', 'kategori', 'keterangan']);

        if ($request->hasFile('foto')) {
            if ($petugas->foto) {
                Storage::disk('public')->delete($petugas->foto);
            }
            $data['foto'] = $request->file('foto')->store('petugas', 'public');
        }

        $petugas->update($data);

        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil diperbarui.');
    }

    public function destroy(PetugasGereja $petugas)
    {
        if ($petugas->foto) {
            Storage::disk('public')->delete($petugas->foto);
        }
        $petugas->delete();

        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil dihapus.');
    }
}