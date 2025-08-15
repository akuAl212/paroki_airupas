@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Daftar Petugas Gereja</h3>
    <a href="{{ route('admin.petugas.create') }}" class="btn btn-primary mb-3">Tambah Petugas</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($petugas as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ ucwords(str_replace('_', ' ', $p->kategori)) }}</td>
                <td>
                    @if($p->foto)
                        <img src="{{ asset('storage/' . $p->foto) }}" width="60">
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.petugas.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.petugas.destroy', $p->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus petugas ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
