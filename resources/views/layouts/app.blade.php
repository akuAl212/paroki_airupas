<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Paroki Air Upas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.0.0/dist/trix.css">
    <link rel="icon" href="{{ asset('images/logo_paroki.png') }}" type="image/png">
</head>
<body style="background-color: #f8f9fa;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Admin Paroki</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.carousel.index') }}">Carousel</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.berita.index') }}">Berita Paroki</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.jadwal_misa.index') }}">Jadwal Misa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.petugas.index') }}">Petugas Gereja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.sarana.index') }}">Sarana & Prasarana</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.renungan.index') }}">Renungan</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.kegiatan.index') }}">Kegiatan</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="profilDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Profil Gereja
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profilDropdown">
                        <li><a class="dropdown-item" href="{{ route('admin.profil.edit', 'visi_misi') }}">Visi & Misi</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.profil.edit', 'sejarah') }}">Sejarah Gereja</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/trix@2.0.0/dist/trix.umd.min.js"></script>

@stack('scripts')

</body>
</html>
