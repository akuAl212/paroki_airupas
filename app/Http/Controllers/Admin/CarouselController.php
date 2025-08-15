<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Carousel;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function index()
    {
        $carousel = Carousel::all();
        return view('admin.halaman1_admin.carousel.index', compact('carousel'));
    }

    public function create()
    {
        return view('admin.halaman1_admin.carousel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $gambar = $request->file('gambar')->store('carousel', 'public');

        Carousel::create([
            'judul' => $request->judul,
            'gambar' => $gambar
        ]);

        return redirect()->route('admin.carousel.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $carousel = Carousel::findOrFail($id);
        return view('admin.halaman1_admin.carousel.edit', compact('carousel'));
    }

    public function update(Request $request, $id)
    {
        $carousel = Carousel::findOrFail($id);

        $data = $request->validate([
            'judul' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            // hapus gambar lama
            Storage::disk('public')->delete($carousel->gambar);
            $data['gambar'] = $request->file('gambar')->store('carousel', 'public');
        }

        $carousel->update($data);
        return redirect()->route('admin.carousel.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        $carousel = Carousel::findOrFail($id);
        Storage::disk('public')->delete($carousel->gambar);
        $carousel->delete();

        return redirect()->route('admin.carousel.index')->with('success', 'Data berhasil dihapus');
    }
}
