@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Tambah Kegiatan Baru</h4>
    <form action="{{ route('admin.kegiatan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Judul Kegiatan</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal_mulai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="belum berlangsung">Belum Berlangsung</option>
                <option value="sudah berlangsung">Sudah Berlangsung</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Thumbnail (Opsional)</label>
            <input type="file" name="thumbnail" class="form-control">
        </div>

        <div class="mb-3">
            <label>Isi / Deskripsi Kegiatan</label>
            <textarea name="isi" class="form-control" rows="10"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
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
