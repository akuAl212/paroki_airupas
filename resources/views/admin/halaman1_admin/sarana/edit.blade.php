@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Edit Sarana & Prasarana</h4>

    <form action="{{ route('admin.sarana.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $item->nama }}" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4">{{ $item->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto Baru (Opsional)</label>
            <input type="file" name="foto" class="form-control">
            @if($item->foto)
                <small class="text-muted d-block mt-2">Foto saat ini:</small>
                <img src="{{ asset('storage/' . $item->foto) }}" width="150" class="mt-1">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.sarana.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
