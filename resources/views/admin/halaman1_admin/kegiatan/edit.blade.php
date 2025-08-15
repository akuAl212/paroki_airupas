@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Edit Kegiatan</h4>
    <form action="{{ route('admin.kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul Kegiatan</label>
            <input type="text" name="judul" class="form-control" value="{{ $kegiatan->judul }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal_mulai" class="form-control" value="{{ $kegiatan->tanggal_mulai }}" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="belum berlangsung" {{ $kegiatan->status == 'belum berlangsung' ? 'selected' : '' }}>Belum Berlangsung</option>
                <option value="sudah berlangsung" {{ $kegiatan->status == 'sudah berlangsung' ? 'selected' : '' }}>Sudah Berlangsung</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Thumbnail (Opsional)</label>
            <input type="file" name="thumbnail" class="form-control">
            @if ($kegiatan->thumbnail)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $kegiatan->thumbnail) }}" width="150" alt="Thumbnail saat ini">
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label>Isi / Deskripsi Kegiatan</label>
            <textarea name="isi" class="form-control" rows="10">{{ $kegiatan->isi }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
<script>
    tinymce.init({
        selector: 'textarea[name=isi]',
        height: 400,
        plugins: 'image link media table code lists',
        toolbar: 'undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | image media link code',
        menubar: false,
        relative_urls: false,
        remove_script_host: false,
        document_base_url: "{{ url('/') }}/",
    });
</script>
@endpush
