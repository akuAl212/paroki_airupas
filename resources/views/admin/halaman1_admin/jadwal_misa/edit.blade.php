@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Jadwal Misa</h3>

    <form action="{{ route('admin.jadwal_misa.update', $jadwal->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Hari</label>
            <input type="text" name="hari" class="form-control" value="{{ $jadwal->hari }}" required>
        </div>
        <div class="mb-3">
            <label>Waktu</label>
            <input type="text" name="waktu" class="form-control" value="{{ $jadwal->waktu }}" required>
        </div>
        <div class="mb-3">
            <label>Tempat</label>
            <input type="text" name="tempat" class="form-control" value="{{ $jadwal->tempat }}" required>
        </div>
        <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control" value="{{ $jadwal->keterangan }}">
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.jadwal_misa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
