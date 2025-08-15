@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Tambah Renungan Baru</h4>

    <form action="{{ route('admin.renungan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="kategori" class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control">
        </div>

        <div class="mb-3">
            <label for="penulis" class="form-label">Penulis</label>
            <input type="text" name="penulis" class="form-control">
        </div>

        <div class="mb-3">
            <label for="kutipan" class="form-label">Kutipan (opsional)</label>
            <textarea name="kutipan" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label for="isi" class="form-label">Isi Renungan</label>
            <textarea id="isi" name="isi" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label for="youtube_link" class="form-label">Link YouTube (opsional)</label>
            <input type="url" name="youtube_link" class="form-control" placeholder="https://youtube.com/....">
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Upload Gambar (opsional)</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>

<!-- TinyMCE -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>

<script>
  tinymce.init({
    selector: '#isi',
    plugins: 'advlist autolink lists link image charmap preview anchor pagebreak code',
    toolbar: 'undo redo | styleselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link code',
    menubar: false,
    height: 400
  });
</script>
@endsection
