@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Renungan</h4>

    <form action="{{ route('admin.renungan.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $item->tanggal }}" required>
        </div>

        <div class="mb-3">
            <label for="kategori" class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" value="{{ $item->kategori }}">
        </div>

        <div class="mb-3">
            <label for="penulis" class="form-label">Penulis</label>
            <input type="text" name="penulis" class="form-control" value="{{ $item->penulis }}">
        </div>

        <div class="mb-3">
            <label for="kutipan" class="form-label">Kutipan</label>
            <textarea name="kutipan" class="form-control">{{ $item->kutipan }}</textarea>
        </div>

        <div class="mb-3">
            <label for="isi" class="form-label">Isi Renungan</label>
            <textarea id="isi" name="isi" class="form-control">{{ $item->isi }}</textarea>
        </div>

        <div class="mb-3">
            <label for="youtube_link" class="form-label">Link YouTube (opsional)</label>
            <input type="text" name="youtube_link" class="form-control" value="{{ $item->youtube_link }}">
        </div>

        @if($item->youtube_link)
            @php
                function getYoutubeEmbedUrl($url) {
                    if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^\s&]+)/', $url, $matches)) {
                        return 'https://www.youtube.com/embed/' . $matches[1];
                    }
                    return null;
                }
                $embedUrl = getYoutubeEmbedUrl($item->youtube_link);
            @endphp

            @if($embedUrl)
                <div class="mb-3">
                    <label class="form-label d-block">Preview Video:</label>
                    <div class="ratio ratio-16x9" style="max-width: 560px;">
                        <iframe width="560" height="315" src="{{ $embedUrl }}" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>
            @endif
        @endif

        <div class="mb-3">
            <label for="foto" class="form-label">Ganti Gambar (opsional)</label>
            <input type="file" name="foto" class="form-control">
            @if($item->foto)
                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto" class="mt-2" style="max-height: 120px;">
            @endif
        </div>

        <button type="submit" class="btn btn-success">Update</button>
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
