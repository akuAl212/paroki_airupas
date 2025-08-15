<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\Admin\BeritaParokiController;
use App\Http\Controllers\Admin\JadwalMisaController;
use App\Http\Controllers\Admin\ProfilGerejaController;
use App\Http\Controllers\Admin\PetugasGerejaController;
use App\Http\Controllers\Admin\SaranaPrasaranaController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\JadwalMisaPublikController;
use App\Http\Controllers\SaranaPublikController;
use App\Http\Controllers\Admin\RenunganController;
use App\Http\Controllers\RenunganPublikController;
use App\Http\Controllers\Admin\KegiatanAdminController;
use App\Http\Controllers\KegiatanPublikController;




use App\Models\ProfilGereja;

Route::post('/upload', function (Request $request) {
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $path = $file->store('uploads', 'public');

        return response()->json([
            'location' => asset('storage/' . $path),
        ]);
    }
    return response()->json(['error' => 'No file uploaded.'], 400);
})->name('upload.gambar');

// Halaman publik
Route::get('/', [BerandaController::class, 'index']);
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.detail');
Route::get('/jadwal_misa', function () {
    return view('jadwal_misa');
});

Route::get('/jadwal_misa', [JadwalMisaPublikController::class, 'index']);

Route::get('/visi_misi', function () {
    $konten = optional(\App\Models\ProfilGereja::where('jenis', 'visi_misi')->first())->konten ?? '<p>Belum tersedia</p>';
    return view('visi_misi', [
        'konten' => $konten,
        'title' => 'Visi & Misi'
    ]);
});

Route::get('/sejarah', function () {
    $konten = optional(\App\Models\ProfilGereja::where('jenis', 'sejarah')->first())->konten ?? '<p>Belum tersedia</p>';
    return view('sejarah_gereja', [
        'konten' => $konten,
        'title' => 'Sejarah Gereja'
    ]);
});

Route::get('/petugas_gereja', function () {
    $petugas = App\Models\PetugasGereja::all();
    return view('petugas_gereja', compact('petugas'));
});

Route::get('/sarana_prasarana', [SaranaPublikController::class, 'index'])->name('sarana.index');

Route::get('/renungan', [RenunganPublikController::class, 'index'])->name('renungan.index');
Route::get('/renungan/{id}', [RenunganPublikController::class, 'show'])->name('renungan.detail');


// Publik (user biasa)

Route::get('/kegiatan', [KegiatanPublikController::class, 'index'])->name('kegiatan.index');
Route::get('/kegiatan/{slug}', [KegiatanPublikController::class, 'show'])->name('kegiatan.detail');

// Admin (tanpa middleware dulu)

// Halaman admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('carousel', CarouselController::class);
    Route::resource('jadwal_misa', JadwalMisaController::class);
    Route::resource('berita', BeritaParokiController::class);
    Route::resource('/berita', BeritaParokiController::class);
    Route::delete('/berita/galeri/{id}', [BeritaParokiController::class, 'hapusGaleri'])->name('berita.hapusGaleri');

    Route::get('/profil', [ProfilGerejaController::class, 'index'])->name('profil.index');
    Route::get('/profil/{jenis}/edit', [ProfilGerejaController::class, 'edit'])->name('profil.edit');
    Route::put('/profil/{id}', [ProfilGerejaController::class, 'update'])->name('profil.update');
Route::resource('/admin/kegiatan', KegiatanAdminController::class);

    Route::resource('petugas', PetugasGerejaController::class)->parameters([
        'petugas' => 'petugas',
    ]);
});

Route::prefix('admin/sarana')->name('admin.sarana.')->group(function () {
    Route::get('/', [SaranaPrasaranaController::class, 'index'])->name('index');
    Route::get('/create', [SaranaPrasaranaController::class, 'create'])->name('create');
    Route::post('/store', [SaranaPrasaranaController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [SaranaPrasaranaController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [SaranaPrasaranaController::class, 'update'])->name('update');
    Route::delete('/{id}/delete', [SaranaPrasaranaController::class, 'destroy'])->name('delete');
});

Route::prefix('admin/renungan')->name('admin.renungan.')->group(function () {
    Route::get('/', [RenunganController::class, 'index'])->name('index');
    Route::get('/create', [RenunganController::class, 'create'])->name('create');
    Route::post('/store', [RenunganController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [RenunganController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [RenunganController::class, 'update'])->name('update');
    Route::delete('/{id}/delete', [RenunganController::class, 'destroy'])->name('delete');
});

use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');

// halaman setelah login
Route::get('/halaman1_admin/carousel/index', function () {
    return view('halaman1_admin.carousel.index');
})->middleware('auth.admin')->name('carousel.index');

Route::middleware(['auth', 'auth.admin'])->group(function () {
    Route::get('/halaman1_admin/carousel/index', [CarouselController::class, 'index'])->name('carousel.index');
});