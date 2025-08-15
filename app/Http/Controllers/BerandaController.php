<?php

namespace App\Http\Controllers;

use App\Models\BeritaParoki;
use App\Models\Carousel;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index() {
        $berita = BeritaParoki::latest()->take(4)->get();
        $carousel = Carousel::latest()->take(5)->get();

        return view('halaman_utama', compact('berita', 'carousel'));
    }
}
