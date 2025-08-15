<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BeritaParoki;
use App\Http\Controllers\DB;

class BeritaController extends Controller
{
    public function show($id)
{
    $berita = BeritaParoki::findOrFail($id);


    return view('berita_detail', compact('berita'));
}

}
