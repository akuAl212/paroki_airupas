<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalMisa;

class JadwalMisaPublikController extends Controller
{
    // public function index()
    // {
    //     $jadwal = JadwalMisa::all();
    //     return view('jadwal_misa', compact('jadwal'));
    // }

    //ini biar urut Senin - Minggu
    public function index()
    {
        $jadwal = JadwalMisa::orderByRaw("
            FIELD(hari, 
                'Senin', 
                'Selasa', 
                'Rabu', 
                'Kamis', 
                'Jumat', 
                'Sabtu', 
                'Minggu'
            )
        ")->get();

        return view('jadwal_misa', compact('jadwal'));
    }

}
