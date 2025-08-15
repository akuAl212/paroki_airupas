@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit {{ ucfirst(str_replace('_', ' ', $profil->jenis)) }}</h3>

    <form action="{{ route('admin.profil.update', $profil->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="konten" class="form-label">Konten</label>
            <input id="konten" type="hidden" name="konten" value="{{ old('konten', $profil->konten) }}">
            <trix-editor input="konten" class="trix-content"></trix-editor>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
