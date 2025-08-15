@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h3 class="mb-4">Edit Petugas Gereja</h3>

    {{-- Tampilkan error validasi jika ada --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Edit --}}
    <form action="{{ route('admin.petugas.update', $petugas->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" name="nama" id="nama" 
                   value="{{ old('nama', $petugas->nama) }}" required>
        </div>

        <div class="mb-3">
            <label for="kategori" class="form-label">Kategori</label>
            <select class="form-select" name="kategori" id="kategori" required onchange="toggleKeterangan()">
                <option value="pastor_paroki" {{ old('kategori', $petugas->kategori) == 'pastor_paroki' ? 'selected' : '' }}>Pastor Paroki</option>
                <option value="sekretariat" {{ old('kategori', $petugas->kategori) == 'sekretariat' ? 'selected' : '' }}>Sekretariat Gereja</option>
                <option value="petugas_paroki" {{ old('kategori', $petugas->kategori) == 'petugas_paroki' ? 'selected' : '' }}>Petugas Paroki</option>
            </select>
        </div>

        <div class="mb-3 {{ old('kategori', $petugas->kategori) == 'pastor_paroki' ? '' : 'd-none' }}" id="keterangan-field">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea class="form-control" name="keterangan" id="keterangan" rows="3">{{ old('keterangan', $petugas->keterangan) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto (opsional)</label>
            <input class="form-control" type="file" name="foto" id="foto" accept="image/*" onchange="previewImage(event)">
        </div>

        <div class="mb-3">
            <img id="preview" class="img-fluid img-thumbnail" style="max-height: 200px; {{ $petugas->foto ? '' : 'display: none;' }}" 
                 src="{{ $petugas->foto ? asset('storage/' . $petugas->foto) : '' }}">
        </div>

        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.petugas.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

{{-- JavaScript --}}
<script>
    function toggleKeterangan() {
        const kategori = document.getElementById('kategori').value;
        const ketField = document.getElementById('keterangan-field');
        if (kategori === 'pastor_paroki') {
            ketField.classList.remove('d-none');
        } else {
            ketField.classList.add('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleKeterangan();
    });

    function previewImage(event) {
        const preview = document.getElementById('preview');
        const file = event.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    }
</script>
@endsection
