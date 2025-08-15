<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sarana & Prasarana - Gereja Paroki Air Upas</title>
  <link rel="icon" href="{{ asset('images/logo_paroki.png') }}" type="image/png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <style>
    html, body {
      min-height: 100vh;
    }

    body {
      background: linear-gradient(to bottom, #fdfdfd, #f2f0ee);
      color: #493628;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
    }

    .bg-hero {
      background-color: #D6C0B3;
    }

    .text-primary-coklat {
      color: #AB886D;
    }

    .bg-footer {
      background-color: #AB886D;
      color: #fff;
    }

    .card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .card img {
      height: 200px;
      object-fit: cover;
      border-top-left-radius: 0.5rem;
      border-top-right-radius: 0.5rem;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-hero shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary-coklat d-flex align-items-center" href="/">
      <img src="{{ asset('images/logo_paroki.png') }}" alt="Logo Paroki" style="height: 40px;" class="me-2">
      Gereja Paroki Air Upas
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Profil</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/sejarah">Sejarah Gereja</a></li>
            <li><a class="dropdown-item" href="/visi_misi">Visi & Misi</a></li>
            <li><a class="dropdown-item" href="/petugas_gereja">Petugas Gereja</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Informasi</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/jadwal_misa">Jadwal Misa</a></li>
            <li><a class="dropdown-item" href="/kegiatan">Kegiatan</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main content -->
<main class="container my-5">
  <h3 class="text-center mb-4" data-aos="fade-down">Sarana & Prasarana Gereja</h3>

  @if($data->isEmpty())
    <p class="text-center text-muted">Belum ada data sarana & prasarana.</p>
  @else
    <div class="row g-4 justify-content-center">
      @foreach($data as $item)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
          <div class="card h-100 shadow-sm border-0">
            @if($item->foto)
              <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" class="card-img-top">
            @endif
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">{{ $item->nama }}</h5>
              <p class="card-text">{{ $item->deskripsi }}</p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</main>

<!-- Footer -->
<footer class="py-4 bg-footer mt-auto">
  <div class="container d-flex flex-column flex-md-row justify-content-between text-center text-md-start gap-3">
    <div>
      <h6 class="fw-bold">Gereja Paroki Air Upas</h6>
      <small>Air Upas No.1, Kec. Air Upas, Kab. Ketapang, Kalimantan Barat 78863</small>
    </div>
    <div>
      <h6 class="fw-bold">Hubungi Kami :</h6>
      <small>Sekretariat Gereja: 08123 4567 8910<br>parokiairupas@gmail.com</small>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init();
</script>
</body>
</html>
