@extends('layouts.app') 
@section('content')
<div class="container mt-4">
  <h4 class="mb-4">Daftar Kegiatan Gereja</h4>
  <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-primary mb-3">+ Tambah Kegiatan</a>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="table-responsive">
    <table class="table table-bordered">
      <thead class="table-light">
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Status</th>
          <th>Tanggal</th>
          <th>Thumbnail</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($kegiatan as $i => $item)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $item->judul }}</td>
            <td><span class="badge bg-{{ $item->status == 'sudah berlangsung' ? 'success' : 'warning' }}">{{ ucfirst($item->status) }}</span></td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}</td>
            <td>
              @if($item->thumbnail)
                <img src="{{ asset('storage/' . $item->thumbnail) }}" width="80">

              @else
                <small class="text-muted">-</small>
              @endif
            </td>
            <td>
              <a href="{{ route('admin.kegiatan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
              <form action="{{ route('admin.kegiatan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
