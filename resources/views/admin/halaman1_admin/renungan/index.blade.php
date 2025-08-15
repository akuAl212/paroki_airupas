@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Daftar Renungan</h4>
    <a href="{{ route('admin.renungan.create') }}" class="btn btn-primary mb-3">+ Tambah Renungan</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="gambar" width="80">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                    <td>{{ $item->kategori ?? '-' }}</td>
                    <td>{{ $item->penulis ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.renungan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.renungan.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus renungan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada data renungan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
