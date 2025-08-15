@extends('layouts.app')

@section('content')
<h2 class="mb-3">{{ $berita->judul }}</h2>
<img src="{{ asset('storage/' . $berita->thumbnail) }}" class="img-fluid mb-4">

<p>{!! nl2br(e($berita->konten)) !!}</p>

@if($berita->galleries->count())
<hr>
<h4>Galeri Dokumentasi</h4>
<div class="row">
    @foreach($berita->galleries as $galeri)
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm">
            <img src="{{ asset('storage/' . $galeri->gambar) }}" class="card-img-top" alt="Galeri">
            <form action="{{ route('admin.berita.hapusGaleri', $galeri->id) }}" method="POST" onsubmit="return confirm('Hapus gambar ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger w-100 rounded-bottom">Hapus</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif

<a href="{{ route('admin.berita.index') }}" class="btn btn-secondary mt-4">Kembali</a>

@endsection
