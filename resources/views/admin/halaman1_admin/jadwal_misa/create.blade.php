@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Jadwal Misa</h3>

    <form action="{{ route('admin.jadwal_misa.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Hari</label>
            <input type="text" name="hari" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Waktu</label>
            <input type="text" name="waktu" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tempat</label>
            <input type="text" name="tempat" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control">
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.jadwal_misa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
