<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalMisa;

class JadwalMisaController extends Controller
{
    public function index()
    {
        $jadwal = JadwalMisa::all();
        return view('admin.halaman1_admin.jadwal_misa.index', compact('jadwal'));
    }

    public function create()
    {
        return view('admin.halaman1_admin.jadwal_misa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'hari' => 'required',
            'waktu' => 'required',
            'tempat' => 'required',
        ]);

        JadwalMisa::create($request->all());

        return redirect()->route('admin.jadwal_misa.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jadwal = JadwalMisa::findOrFail($id);
        return view('admin.halaman1_admin.jadwal_misa.edit', compact('jadwal'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'hari' => 'required',
            'waktu' => 'required',
            'tempat' => 'required',
        ]);

        $jadwal = JadwalMisa::findOrFail($id);
        $jadwal->update($request->all());

        return redirect()->route('admin.jadwal_misa.index')->with('success', 'Jadwal berhasil diupdate');
    }

    public function destroy($id)
    {
        JadwalMisa::findOrFail($id)->delete();
        return redirect()->route('admin.jadwal_misa.index')->with('success', 'Jadwal berhasil dihapus');
    }
}
