<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $kegiatan->judul }} - Kegiatan Gereja</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="icon" href="{{ asset('images/logo_paroki.png') }}" type="image/png">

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

    .bg-hero { background-color: #D6C0B3; }
    .text-primary-coklat { color: #AB886D; }
    .bg-footer { background-color: #AB886D; color: #fff; }

    .section-wrapper {
      background: #fff;
      border-radius: 14px;
      padding: 40px;
      box-shadow: 0 10px 24px rgba(0,0,0,0.07);
      margin: auto;
      max-width: 900px;
    }

    .konten img {
      max-width: 100%;
      height: auto;
      margin: 15px 0;
      border-radius: 8px;
    }

    .status-badge {
      font-size: 0.9rem;
      padding: 4px 10px;
      border-radius: 20px;
    }

    .btn-kembali {
      background-color: #AB886D;
      color: white;
      transition: all 0.3s;
    }

    .btn-kembali:hover {
      background-color: #8e6c56;
      color: #fff;
    }

    .judul-section {
      border-bottom: 2px solid #AB886D;
      padding-bottom: 10px;
      margin-bottom: 30px;
    }

    .thumbnail-highlight img {
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease;
    }

    .thumbnail-highlight img:hover {
      transform: scale(1.03);
    }
  </style>
</head>
<body>

<main>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg bg-hero shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary-coklat d-flex align-items-center" href="/">
        <img src="{{ asset('images/logo_paroki.png') }}" alt="Logo Paroki" style="height: 52px;" class="me-2">
        Gereja Paroki Air Upas
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
          <li class="nav-item"><a class="nav-link active" href="/kegiatan">Kegiatan</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- DETAIL KEGIATAN -->
  <div class="container my-5">
    <div class="section-wrapper" data-aos="fade-up">
      <div class="judul-section text-center">
        <h2 class="fw-bold">{{ $kegiatan->judul }}</h2>
        <p class="text-muted mb-1">
          <i class="bi bi-calendar-event"></i>
          {{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->translatedFormat('d F Y') }}
          &nbsp;|&nbsp;
          <span class="badge bg-{{ $kegiatan->status == 'sudah berlangsung' ? 'success' : 'warning' }} status-badge">
            {{ ucfirst($kegiatan->status) }}
          </span>
        </p>
      </div>

      @if ($kegiatan->thumbnail)
        <div class="text-center mb-4 thumbnail-highlight">
          <img src="{{ asset('storage/' . $kegiatan->thumbnail) }}" class="img-fluid" alt="{{ $kegiatan->judul }}">
        </div>
      @endif

      <div class="konten">
        {!! $kegiatan->isi !!}
      </div>

      <div class="mt-5 text-center">
        <a href="{{ route('kegiatan.index') }}" class="btn btn-kembali">
          ← Kembali ke Daftar Kegiatan
        </a>
      </div>
    </div>
  </div>
</main>

<!-- FOOTER -->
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

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 800, once: true });</script>
</body>
</html>
