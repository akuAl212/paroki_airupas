@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Daftar Jadwal Misa</h3>
    <a href="{{ route('admin.jadwal_misa.create') }}" class="btn btn-primary mb-3">Tambah Jadwal</a>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Tempat</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($jadwal as $item)
            <tr>
                <td>{{ $item->hari }}</td>
                <td>{{ $item->waktu }}</td>
                <td>{{ $item->tempat }}</td>
                <td>{{ $item->keterangan }}</td>
                <td>
                    <a href="{{ route('admin.jadwal_misa.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.jadwal_misa.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
