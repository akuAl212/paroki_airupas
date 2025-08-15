<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Renungan;

class RenunganPublikController extends Controller
{
    public function index()
    {
        $renungan = Renungan::latest()->get(); // urutkan dari yang terbaru
        return view('renungan', compact('renungan'));
    }

    public function show($id)
    {
        $item = Renungan::findOrFail($id);
        return view('renungan_detail', compact('item'));
    }
}