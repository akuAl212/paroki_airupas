@extends('layouts.app')

@section('content')
<h2>Data Carousel</h2>
<a href="{{ route('admin.carousel.create') }}" class="btn btn-primary mb-3">Tambah Gambar</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($carousel as $item)
        <tr>
            <td>{{ $item->judul }}</td>
            <td><img src="{{ asset('storage/' . $item->gambar) }}" width="100"></td>
            <td>
                <a href="{{ route('admin.carousel.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.carousel.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
