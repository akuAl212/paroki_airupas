@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h3 class="mb-4">Tambah Petugas Gereja</h3>

    <form action="{{ route('admin.petugas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" name="nama" id="nama" required>
        </div>

        <div class="mb-3">
            <label for="kategori" class="form-label">Kategori</label>
            <select class="form-select" name="kategori" id="kategori" required onchange="toggleKeterangan()">
                <option value="" disabled selected>-- Pilih Kategori --</option>
                <option value="pastor_paroki">Pastor Paroki</option>
                <option value="sekretariat">Sekretariat Gereja</option>
                <option value="petugas_paroki">Petugas Paroki</option>
            </select>
        </div>

        <div class="mb-3 d-none" id="keterangan-field">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea class="form-control" name="keterangan" id="keterangan" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input class="form-control" type="file" name="foto" id="foto" accept="image/*" onchange="previewImage(event)" required>
        </div>

        <div class="mb-3">
            <img id="preview" class="img-fluid img-thumbnail" style="max-height: 200px; display: none;" />
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>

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

    function previewImage(event) {
        const preview = document.getElementById('preview');
        preview.src = URL.createObjectURL(event.target.files[0]);
        preview.style.display = 'block';
    }
</script>
@endsection
