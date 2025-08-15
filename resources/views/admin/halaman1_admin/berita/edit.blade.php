@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Berita Paroki</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM UPDATE --}}
    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" value="{{ $berita->judul }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Thumbnail Baru (opsional)</label>
            <input type="file" name="thumbnail" class="form-control" onchange="previewThumbnail(this)">
            <div class="mt-2">
                <label>Thumbnail Lama:</label><br>
                <img src="{{ asset('storage/' . $berita->thumbnail) }}" width="120" id="thumbnail-preview">
            </div>
        </div>

        <div class="mb-3">
            <label>Konten</label>
            <textarea name="konten" class="form-control" rows="5" required>{{ $berita->konten }}</textarea>
        </div>

        <div class="mb-3">
            <label>Tambahkan Galeri Baru (maksimal 5 gambar)</label>
            <div id="galeri-wrapper">
                <div class="input-group mb-2">
                    <input type="file" name="galeri[]" class="form-control galeri-input" accept="image/*" onchange="previewImage(this)">
                    <button type="button" class="btn btn-danger btn-remove" onclick="removeInput(this)" style="display: none;">−</button>
                </div>
            </div>
            <button type="button" class="btn btn-success btn-sm" onclick="addGaleri()">+ Tambah Gambar</button>
            <div id="galeri-preview" class="mt-2 row"></div>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>

    {{-- FORM HAPUS GALERI (dipisahkan) --}}
    <div class="mt-4">
        <label>Galeri Lama:</label>
        <div class="row">
            @foreach($berita->galleries as $galeri)
                <div class="col-md-3 text-center mb-3">
                    <img src="{{ asset('storage/' . $galeri->gambar) }}" width="100" class="img-thumbnail mb-1">
                    <form action="{{ route('admin.berita.hapusGaleri', $galeri->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin hapus gambar ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger mt-1">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    window.previewThumbnail = function(input) {
        const preview = document.getElementById('thumbnail-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => preview.src = e.target.result;
            reader.readAsDataURL(input.files[0]);
        }
    }

    window.previewImage = function(input) {
        const previewDiv = document.getElementById('galeri-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            const img = document.createElement('img');
            img.classList.add('img-thumbnail', 'me-2', 'mb-2');
            img.style.width = '100px';
            reader.onload = e => img.src = e.target.result;
            reader.readAsDataURL(input.files[0]);
            previewDiv.appendChild(img);
        }
    }

    window.addGaleri = function() {
        const wrapper = document.getElementById('galeri-wrapper');
        const total = wrapper.querySelectorAll('.galeri-input').length;

        if (total >= 5) {
            alert("Maksimal 5 gambar!");
            return;
        }

        const div = document.createElement('div');
        div.className = "input-group mb-2";

        const input = document.createElement('input');
        input.type = "file";
        input.name = "galeri[]";
        input.className = "form-control galeri-input";
        input.accept = "image/*";
        input.onchange = function () {
            previewImage(this);
        };

        const btn = document.createElement('button');
        btn.type = "button";
        btn.className = "btn btn-danger btn-remove";
        btn.textContent = "−";
        btn.onclick = function () {
            removeInput(this);
        };

        div.appendChild(input);
        div.appendChild(btn);
        wrapper.appendChild(div);

        wrapper.querySelectorAll('.btn-remove').forEach(btn => btn.style.display = 'inline-block');
    }

    window.removeInput = function(btn) {
        btn.parentElement.remove();
    }
</script>
@endsection
