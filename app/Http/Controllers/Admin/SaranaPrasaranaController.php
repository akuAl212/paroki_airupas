<?php

// app/Http/Controllers/Admin/SaranaPrasaranaController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SaranaPrasarana;
use Illuminate\Support\Facades\Storage;

class SaranaPrasaranaController extends Controller
{
    public function index()
    {
        $sarana = SaranaPrasarana::all();
        return view('admin.halaman1_admin.sarana.index', compact('sarana'));
    }

    public function create()
    {
        return view('admin.halaman1_admin.sarana.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'nullable',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoPath = $request->file('foto') ? $request->file('foto')->store('sarana', 'public') : null;

        SaranaPrasarana::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('admin.sarana.index')->with('success', 'Sarana/Prasarana berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = SaranaPrasarana::findOrFail($id);
        return view('admin.halaman1_admin.sarana.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = SaranaPrasarana::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'nullable',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($item->foto) {
                Storage::disk('public')->delete($item->foto);
            }
            $item->foto = $request->file('foto')->store('sarana', 'public');
        }

        $item->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'foto' => $item->foto
        ]);

        return redirect()->route('admin.sarana.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = SaranaPrasarana::findOrFail($id);
        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }
        $item->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}
