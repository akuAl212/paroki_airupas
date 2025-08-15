<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BeritaParoki;
use App\Models\BeritaGallery;
use Illuminate\Support\Facades\Storage;

class BeritaParokiController extends Controller
{
    public function index()
    {
        $berita = BeritaParoki::all();
        return view('admin.halaman1_admin.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('admin.halaman1_admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'konten' => 'required',
            'galeri' => 'nullable|array',
            'galeri.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $gambar = $request->file('thumbnail')->store('berita', 'public');

        $berita = BeritaParoki::create([
            'judul' => $request->judul,
            'thumbnail' => $gambar,
            'konten' => $request->konten,
        ]);

        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $foto) {
                if ($foto->isValid()) {
                    $path = $foto->store('berita/galeri', 'public');
                    BeritaGallery::create([
                        'berita_paroki_id' => $berita->id,
                        'gambar' => $path,
                    ]);
                }
            }
        }

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan');
    }

    public function show($id)
    {
        $berita = BeritaParoki::with('galleries')->findOrFail($id);
        return view('admin.halaman1_admin.berita.detail', compact('berita'));
    }

    public function edit($id)
    {
        $berita = BeritaParoki::with('galleries')->findOrFail($id);
        return view('admin.halaman1_admin.berita.edit', compact('berita'));
    }

public function update(Request $request, $id)
{
    $berita = BeritaParoki::with('galleries')->findOrFail($id);

    // Validasi input
    $request->validate([
        'judul' => 'required|string|max:255',
        'konten' => 'required|string',
        'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'galeri.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Hitung total gambar galeri (lama + baru)
    $jumlahLama = $berita->galleries->count();
    $jumlahBaru = is_array($request->file('galeri')) ? count($request->file('galeri')) : 0;

    if ($jumlahLama + $jumlahBaru > 5) {
        return back()->withErrors(['galeri' => 'Total gambar galeri tidak boleh lebih dari 5'])->withInput();
    }

    // Update data teks
    $berita->judul = $request->judul;
    $berita->konten = $request->konten;

    // Update thumbnail jika ada file baru
    if ($request->hasFile('thumbnail')) {
        if ($berita->thumbnail && Storage::disk('public')->exists($berita->thumbnail)) {
            Storage::disk('public')->delete($berita->thumbnail);
        }

        $path = $request->file('thumbnail')->store('berita', 'public');
        $berita->thumbnail = $path;
    }

    $berita->save();

    // Simpan galeri tambahan jika ada
    if ($request->hasFile('galeri')) {
        foreach ($request->file('galeri') as $foto) {
            if ($foto && $foto->isValid()) {
                $path = $foto->store('berita/galeri', 'public');
                BeritaGallery::create([
                    'berita_paroki_id' => $berita->id,
                    'gambar' => $path,
                ]);
            }
        }
    }

    return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui');
}


    public function destroy($id)
    {
        $berita = BeritaParoki::with('galleries')->findOrFail($id);

        if ($berita->thumbnail) {
            Storage::disk('public')->delete($berita->thumbnail);
        }

        foreach ($berita->galleries as $galeri) {
            Storage::disk('public')->delete($galeri->gambar);
            $galeri->delete();
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus');
    }

    public function hapusGaleri($id)
    {
        $galeri = BeritaGallery::findOrFail($id);

        if ($galeri->gambar) {
            Storage::disk('public')->delete($galeri->gambar);
        }

        $galeri->delete();

        return back()->with('success', 'Gambar galeri berhasil dihapus');
    }
}
