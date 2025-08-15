<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kegiatan Gereja - Gereja Paroki Air Upas</title>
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

    .card:hover {
      transform: scale(1.03);
      box-shadow: 0 12px 24px rgba(0,0,0,0.15);
      transition: all 0.3s ease-in-out;
    }

    .card-img-top {
      height: 220px;
      object-fit: cover;
      border-top-left-radius: .5rem;
      border-top-right-radius: .5rem;
    }

    .badge-status {
      position: absolute;
      top: 10px;
      right: 10px;
      padding: 5px 10px;
      font-size: 0.75rem;
      border-radius: 20px;
    }

    .position-relative {
      position: relative;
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

  <!-- KONTEN -->
  <div class="container my-5">
    <h2 class="text-center mb-4">Kegiatan Gereja</h2>
    <div class="row g-4 justify-content-center">
      @forelse ($kegiatan as $item)
      <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up">
        <div class="card h-100 shadow-sm position-relative">
          @if($item->thumbnail)
            <img src="{{ asset('storage/' . $item->thumbnail) }}" class="card-img-top" alt="{{ $item->judul }}">
          @endif

          <!-- Badge status -->
          <span class="badge badge-status bg-{{ $item->status == 'sudah berlangsung' ? 'success' : 'warning' }}">
            {{ $item->status == 'sudah berlangsung' ? 'Sudah Terlaksana' : 'Belum Terlaksana' }}
          </span>

          <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $item->judul }}</h5>
            <p class="card-text text-muted mb-1">
              <small><i class="bi bi-calendar-event"></i> {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}</small>
            </p>
            <a href="{{ route('kegiatan.detail', $item->slug) }}" class="btn btn-outline-primary btn-sm mt-auto">Lihat Detail</a>
          </div>
        </div>
      </div>
      @empty
        <div class="text-center">
          <p>Belum ada kegiatan yang tersedia saat ini.</p>
        </div>
      @endforelse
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

<!-- Script -->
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
