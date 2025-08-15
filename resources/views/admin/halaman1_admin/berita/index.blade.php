@extends('layouts.app')

@section('content')
<h2>Berita Paroki</h2>

<a href="{{ route('admin.berita.create') }}" class="btn btn-primary mb-3">+ Tambah Berita</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Thumbnail</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($berita as $item)
        <tr>
            <td>{{ $item->judul }}</td>
            <td><img src="{{ asset('storage/' . $item->thumbnail) }}" width="100"></td>
            <td>
                <a href="{{ route('admin.berita.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('admin.berita.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.berita.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
