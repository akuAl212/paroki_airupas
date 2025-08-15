<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Renungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RenunganController extends Controller
{
    public function index()
    {
        $data = Renungan::latest()->get();
        return view('admin.halaman1_admin.renungan.index', compact('data'));
    }

    public function create()
    {
        return view('admin.halaman1_admin.renungan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'kategori' => 'nullable|string|max:255',
            'kutipan' => 'nullable|string',
            'isi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
            'youtube_link' => 'nullable|url'
        ]);

        $path = $request->file('foto') ? $request->file('foto')->store('renungan', 'public') : null;

        Renungan::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori,
            'kutipan' => $request->kutipan,
            'isi' => $request->isi,
            'foto' => $path,
            'youtube_link' => $request->youtube_link,
        ]);

        return redirect()->route('admin.renungan.index')->with('success', 'Renungan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = Renungan::findOrFail($id);
        return view('admin.halaman1_admin.renungan.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Renungan::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'kategori' => 'nullable|string|max:255',
            'kutipan' => 'nullable|string',
            'isi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
            'youtube_link' => 'nullable|url'
        ]);

        if ($request->hasFile('foto')) {
            if ($item->foto) {
                Storage::disk('public')->delete($item->foto);
            }
            $item->foto = $request->file('foto')->store('renungan', 'public');
        }

        $item->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori,
            'kutipan' => $request->kutipan,
            'isi' => $request->isi,
            'foto' => $item->foto,
            'youtube_link' => $request->youtube_link,
        ]);

        return redirect()->route('admin.renungan.index')->with('success', 'Renungan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = Renungan::findOrFail($id);
        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }
        $item->delete();

        return redirect()->back()->with('success', 'Renungan berhasil dihapus.');
    }
}
