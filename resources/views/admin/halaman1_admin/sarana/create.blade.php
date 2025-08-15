@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Tambah Sarana & Prasarana</h4>

    <form action="{{ route('admin.sarana.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.sarana.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
