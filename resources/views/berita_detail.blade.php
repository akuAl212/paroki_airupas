<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $berita->judul }} - Gereja Paroki Air Upas</title>
  <link rel="icon" href="{{ asset('images/logo_paroki.png') }}" type="image/png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
    }
    body {
      background-color: #E4E0E1;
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
    .bg-light-custom {
      background-color: #f9f4f0;
      border-radius: 12px;
      padding: 20px;
      line-height: 1.8;
    }
    .featured-img {
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
    .btn-outline-secondary:hover {
      background-color: #AB886D;
      color: #fff;
    }
    hr.divider {
      border: none;
      border-top: 3px solid #AB886D;
      width: 80px;
      margin: 0 auto 30px;
    }
    .blockquote {
      font-size: 1rem;
      color: #7a6553;
      border-left: 4px solid #AB886D;
      padding-left: 15px;
      margin-bottom: 30px;
    }
  .gallery-thumb {
    cursor: pointer;
    object-fit: contain; /* sebelumnya: cover */
    object-position: center;
    height: 140px;
    width: 100%;
    background-color: #f9f4f0; /* latar belakang netral */
    padding: 5px;
    border: 1px solid #ddd;
    transition: transform 0.2s ease;
    display: block;
  margin: auto;
  }

    .gallery-thumb:hover {
      transform: scale(1.02);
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
        <li class="nav-item"><a class="nav-link" href="/kegiatan">Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link" href="/jadwal_misa">Jadwal Misa</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Konten -->
<main class="container my-5">
  <a href="/" class="btn btn-outline-secondary mb-4">← Kembali ke Beranda</a>

  <h1 class="mb-2 text-center">{{ $berita->judul }}</h1>
  <hr class="divider">

  <img src="{{ asset('storage/' . $berita->thumbnail) }}" class="img-fluid featured-img mb-4 d-block mx-auto" alt="{{ $berita->judul }}" style="max-height: 400px; object-fit: cover;">

  <blockquote class="blockquote">
    <p class="fst-italic">"Berita dan kegiatan terkini Gereja Paroki Air Upas untuk seluruh umat."</p>
  </blockquote>

  <div class="bg-light-custom shadow-sm">
    {!! nl2br(e($berita->konten)) !!}

    {{-- Galeri Tambahan --}}
    @if ($berita->galleries->count())
      <hr class="divider my-5">
      <h4 class="text-center mb-4">Dokumentasi Berita</h4>
      <div class="row row-cols-2 row-cols-md-4 g-3">
        @foreach ($berita->galleries as $galeri)
          <div class="col">
            <img src="{{ asset('storage/' . $galeri->gambar) }}"
                 class="img-fluid rounded shadow-sm gallery-thumb"
                 data-bs-toggle="modal"
                 data-bs-target="#modalPreview"
                 data-img="{{ asset('storage/' . $galeri->gambar) }}"
                 alt="Galeri Kegiatan">
          </div>
        @endforeach
      </div>
    @endif
  </div>
</main>

<!-- Footer -->
<footer class="py-4 bg-footer mt-auto">
  <div class="container d-flex justify-content-between flex-wrap text-center text-md-start gap-3">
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

<!-- Modal Preview Gambar -->
<div class="modal fade" id="modalPreview" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <img src="" id="preview-img" class="img-fluid rounded shadow">
    </div>
  </div>
</div>

<!-- Script Bootstrap & Modal Handler -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const modal = document.getElementById('modalPreview');
  const modalImg = document.getElementById('preview-img');

  document.querySelectorAll('.gallery-thumb').forEach(img => {
    img.addEventListener('click', function () {
      const src = this.getAttribute('data-img');
      modalImg.src = src;
    });
  });
</script>
</body>
</html>
