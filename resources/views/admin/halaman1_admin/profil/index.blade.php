@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Profil Gereja</h3>

    <div class="row g-4">
        @foreach ($data as $jenis => $items)
            @php $item = $items->first(); @endphp
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title text-capitalize">{{ str_replace('_', ' ', $jenis) }}</h5>
                        <p class="card-text" style="height: 100px; overflow: hidden;">
                            {!! Str::limit(strip_tags($item->konten), 150) !!}
                        </p>
                        <a href="{{ route('admin.profil.edit', $jenis) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
