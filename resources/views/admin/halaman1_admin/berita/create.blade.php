@extends('layouts.app')

@section('content')
<h2>Tambah Berita Paroki</h2>

<form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Thumbnail</label>
        <input type="file" name="thumbnail" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Konten</label>
        <textarea name="konten" class="form-control" rows="5" required></textarea>
    </div>
<div class="mb-3">
    <label>Galeri (maksimal 5 gambar)</label>
    <div id="galeri-wrapper">
        <div class="input-group mb-2">
            <input type="file" name="galeri[]" class="form-control galeri-input" accept="image/*" onchange="previewImage(this)">
            <button type="button" class="btn btn-danger btn-remove" onclick="removeInput(this)" style="display: none;">−</button>
        </div>
    </div>
    <button type="button" class="btn btn-success btn-sm" onclick="addGaleri()">+ Tambah Gambar</button>
</div>

<!-- Preview Area -->
<div id="preview-container" class="row g-3 mt-3"></div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
<script>
    let maxGaleri = 5;

    function addGaleri() {
        const wrapper = document.getElementById('galeri-wrapper');
        const inputs = wrapper.querySelectorAll('.galeri-input');

        if (inputs.length >= maxGaleri) {
            alert('Maksimal 5 gambar.');
            return;
        }

        const inputGroup = document.createElement('div');
        inputGroup.classList.add('input-group', 'mb-2');

        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'galeri[]';
        input.classList.add('form-control', 'galeri-input');
        input.accept = 'image/*';
        input.onchange = function () {
            previewImage(input);
        };

        const btnRemove = document.createElement('button');
        btnRemove.type = 'button';
        btnRemove.classList.add('btn', 'btn-danger', 'btn-remove');
        btnRemove.textContent = '−';
        btnRemove.onclick = function () {
            removeInput(btnRemove);
        };

        inputGroup.appendChild(input);
        inputGroup.appendChild(btnRemove);
        wrapper.appendChild(inputGroup);

        updateRemoveButtons();
    }

    function removeInput(btn) {
        const group = btn.closest('.input-group');
        group.remove();
        updateRemoveButtons();
        refreshPreviews();
    }

    function updateRemoveButtons() {
        const groups = document.querySelectorAll('#galeri-wrapper .input-group');
        groups.forEach((group, index) => {
            const btn = group.querySelector('.btn-remove');
            btn.style.display = groups.length > 1 ? 'inline-block' : 'none';
        });
    }

    function previewImage(input) {
        const previewContainer = document.getElementById('preview-container');
        previewContainer.innerHTML = ''; // Bersihkan preview lama

        const files = document.querySelectorAll('.galeri-input');
        files.forEach(fileInput => {
            if (fileInput.files && fileInput.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-3';
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'img-fluid rounded shadow-sm';
                    img.style.height = '100px';
                    img.style.objectFit = 'cover';
                    col.appendChild(img);
                    previewContainer.appendChild(col);
                };
                reader.readAsDataURL(fileInput.files[0]);
            }
        });
    }

    function refreshPreviews() {
        const inputs = document.querySelectorAll('.galeri-input');
        inputs.forEach(input => previewImage(input));
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateRemoveButtons();
    });
</script>

@endsection
