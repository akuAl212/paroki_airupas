<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class KegiatanAdminController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::latest()->get();
        return view('admin.halaman1_admin.kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        return view('admin.halaman1_admin.kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'isi' => 'required',
            'tanggal_mulai' => 'required|date',
            'status' => 'required|in:sudah berlangsung,belum berlangsung',
        ]);

        $data = $request->only(['judul', 'isi', 'tanggal_mulai', 'status']);
        $data['slug'] = Str::slug($request->judul) . '-' . uniqid();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('kegiatan', 'public');
        }

        Kegiatan::create($data);
        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('admin.halaman1_admin.kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'isi' => 'required',
            'tanggal_mulai' => 'required|date',
            'status' => 'required|in:sudah berlangsung,belum berlangsung',
        ]);

        $data = $request->only(['judul', 'isi', 'tanggal_mulai', 'status']);

        if ($request->hasFile('thumbnail')) {
            if ($kegiatan->thumbnail && Storage::disk('public')->exists($kegiatan->thumbnail)) {
                Storage::disk('public')->delete($kegiatan->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('kegiatan', 'public');
        }

        $kegiatan->update($data);
        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        if ($kegiatan->thumbnail && Storage::disk('public')->exists($kegiatan->thumbnail)) {
            Storage::disk('public')->delete($kegiatan->thumbnail);
        }

        $kegiatan->delete();
        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
