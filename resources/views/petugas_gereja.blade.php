<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Petugas Gereja - Gereja Paroki Air Upas</title>
  <link rel="icon" href="{{ asset('images/logo_paroki.png') }}" type="image/png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to bottom, #fdfdfd, #f2f0ee);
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
    .kategori-title {
      color: #000;
      font-weight: bold;
      font-size: 1.5rem;
      margin-bottom: 1.5rem;
    }
    .card {
      height: 100%;
      border-radius: 12px;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
    }
    .card-img-top {
      height: 250px;
      object-fit: cover;
    }
    .pastor-footer {
      background-color: #f3f3f3;
      color: #555;
      font-size: 0.9rem;
      padding: 10px 15px;
      min-height: 60px;
    }
    .section-box {
      background-color: #fff;
      border-radius: 16px;
      padding: 40px 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      margin-bottom: 60px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-hero shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary-coklat d-flex align-items-center" href="/">
      <img src="{{ asset('images/logo_paroki.png') }}" alt="Logo Paroki" style="height: 50px;" class="me-2">
      Gereja Paroki Air Upas
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown">Profil</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/sejarah">Sejarah Gereja</a></li>
            <li><a class="dropdown-item" href="/visi_misi">Visi & Misi</a></li>
            <li><a class="dropdown-item active" href="/petugas_gereja">Petugas Gereja</a></li>
            <li><a class="dropdown-item" href="/renungan">Renungan</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Informasi</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/jadwal_misa">Jadwal Misa</a></li>
            <li><a class="dropdown-item" href="/sarana_prasarana">Sarana dan Prasarana</a></li>
            <li><a class="dropdown-item" href="https://www.youtube.com/@mrpdairupas/streams" target="_blank">Live Streaming</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kegiatan Gereja</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/kegiatan">Kegiatan</a></li>
            <li><a class="dropdown-item" href="/kegiatan">Kemasyarakatan</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Petugas Gereja -->
<div class="container my-5">
  <h3 class="text-center mb-5" data-aos="fade-up">Petugas Gereja</h3>

  @foreach ([
    'pastor_paroki' => 'Pastor Paroki',
    'sekretariat' => 'Sekretariat Gereja',
    'petugas_paroki' => 'Petugas Paroki'
  ] as $kategori => $judul)
    <div class="section-box" data-aos="fade-up" data-aos-delay="100">
      <div class="text-center">
        <h4 class="kategori-title">{{ $judul }}</h4>
      </div>

      <div class="row justify-content-center g-4 mt-3">
        @forelse($petugas->where('kategori', $kategori) as $p)
          <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card shadow-sm border-0 d-flex flex-column justify-content-between h-100">
              <img src="{{ asset('storage/' . $p->foto) }}" class="card-img-top" alt="{{ $p->nama }}">
              <div class="card-body text-center">
                <h5 class="card-title mb-1">{{ $p->nama }}</h5>
              </div>
              @if($kategori === 'pastor_paroki')
                <div class="pastor-footer text-center">
                  {{ $p->keterangan ?? '-' }}
                </div>
              @endif
            </div>
          </div>
        @empty
          <p class="text-center text-muted">Belum ada data untuk {{ strtolower($judul) }}.</p>
        @endforelse
      </div>
    </div>
  @endforeach
</div>

<!-- Footer -->
<footer class="py-4 bg-footer">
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
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true
  });
</script>
</body>
</html>
