@extends('layouts.app')

@section('content')
<h2>Edit Carousel</h2>
<form action="{{ route('admin.carousel.update', $carousel->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ $carousel->judul }}" required>
    </div>
    <div class="mb-3">
        <label>Gambar Baru (opsional)</label>
        <input type="file" name="gambar" class="form-control">
        <p>Gambar lama:</p>
        <img src="{{ asset('storage/' . $carousel->gambar) }}" width="100">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection
