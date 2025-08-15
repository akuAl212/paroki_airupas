<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gereja Paroki Air Upas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="icon" href="{{ asset('images/logo_paroki.png') }}" type="image/png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #E4E0E1;
      color: #493628;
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

    .carousel-item {
      background-color: rgba(255, 255, 255, 0.8);
      padding: 20px;
      animation: fadeIn 1s ease-in-out;
    }

    .carousel-item img {
      max-height: 300px;
      object-fit: contain;
      display: block;
      margin: auto;
      width: auto;
    }

    .carousel-image-wrapper {
      background-color: #F5E8DC;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.15);
      padding: 10px;
      max-height: 350px;
      max-width: 100%;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-color: rgba(0, 0, 0, 0.6);
      border-radius: 50%;
      padding: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    }

    .carousel-indicators [data-bs-target] {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background-color: #AB886D;
      opacity: 0.7;
      transition: 0.3s;
    }

    .carousel-indicators .active {
      opacity: 1;
      background-color: #493628;
    }

    .card:hover {
      transform: scale(1.03);
      box-shadow: 0 12px 24px rgba(0,0,0,0.15);
      transition: all 0.3s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-icon {
    position: absolute;
    bottom: 20px;
    right: 20px;
    background-color: #fff;
    color: #AB886D;
    border-radius: 50%;
    padding: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    text-decoration: none;
    transition: all 0.3s ease;
    z-index: 10;
    }
    .login-icon:hover {
      background-color: #AB886D;
      color: white;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-hero shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary-coklat d-flex align-items-center" href="#">
      <img src="{{ asset('images/logo_paroki.png') }}" alt="Logo Paroki" style="height: 52px;" class="me-2">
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
            <li><a class="dropdown-item" href="/renungan">Renungan</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Informasi</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/jadwal_misa">Jadwal Misa</a></li>
            <li><a class="dropdown-item" href="/sarana_prasarana">Sarana dan Prasarana</a></li>
            <li><a class="dropdown-item" href="https://www.youtube.com/@mrpdairupas/streams" target="_blank" rel="noopener">Live Streaming</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kegiatan Gereja</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/kegiatan">Kegiatan </a></li>
            <li><a class="dropdown-item" href="/kegiatan">-</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Carousel -->
<div id="carouselExample" class="carousel slide mt-2" data-bs-ride="carousel" data-bs-interval="4000">
  <div class="carousel-inner">
    @foreach($carousel as $index => $item)
      <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
        <div class="carousel-image-wrapper mx-auto">
          <img src="{{ asset('storage/' . $item->gambar) }}" class="d-block w-100 img-fluid" alt="Slide {{ $index+1 }}">
        </div>
      </div>
    @endforeach
  </div>

  @if(count($carousel) > 1)
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Sebelumnya</span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Berikutnya</span>
    </button>

    <div class="carousel-indicators position-relative mt-3">
      @foreach($carousel as $index => $item)
        <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="{{ $index }}"
                class="{{ $index === 0 ? 'active' : '' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                aria-label="Slide {{ $index + 1 }}"></button>
      @endforeach
    </div>
  @endif
</div>

<!-- Berita Paroki -->
<section class="container my-5">
  <h3 class="text-center mb-4">Berita Paroki</h3>
  <div class="row justify-content-center g-4">
    @foreach($berita as $item)
      <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up">
        <div class="card h-100 shadow-sm">
          <img src="{{ asset('storage/' . $item->thumbnail) }}" class="card-img-top img-fluid" alt="{{ $item->judul }}">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $item->judul }}</h5>
            <p class="card-text">{{ Str::limit($item->isi, 100) }}</p>
            <a href="{{ route('berita.detail', $item->id) }}" class="btn btn-sm btn-outline-primary mt-auto w-100">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>

<!-- Footer -->
<footer class="py-4 bg-footer position-relative">
  <div class="container d-flex flex-column flex-md-row justify-content-between text-center text-md-start gap-3">
    <div>
      <h6 class="fw-bold">Gereja Paroki Air Upas</h6>
      <small>
        Air Upas No.1, Kec. Air Upas, Kab. Ketapang, Kalimantan Barat 78863
      </small>
    </div>
    <div>
      <h6 class="fw-bold">Hubungi Kami :</h6>
      <small>
        Sekretariat Gereja: 08123 4567 8910<br>
        parokiairupas@gmail.com
      </small>

      <!-- Icon login di dalam footer -->
      <div class="mt-3">
        <a href="/login" class="login-icon" title="Masuk Admin">
          <i class="bi bi-person-lock"></i>
        </a>
      </div>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true,
  });
</script>


</body>
</html>
