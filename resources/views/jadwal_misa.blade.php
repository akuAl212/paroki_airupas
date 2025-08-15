<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jadwal Misa - Gereja Paroki Air Upas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="{{ asset('images/logo_paroki.png') }}" type="image/png">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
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
    .table-wrapper {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    table thead {
      background-color: #AB886D;
      color: white;
    }
    table tbody tr:nth-child(even) {
      background-color: #f9f4f0;
    }
    table tbody tr:hover {
      background-color: #f0e6e2;
      transition: background-color 0.3s ease;
    }
    th, td {
      vertical-align: middle;
      text-align: center;
    }
  </style>
</head>
<body>

<!-- Navbar -->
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
          <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown">Informasi</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item active" href="/jadwal_misa">Jadwal Misa</a></li>
            <li><a class="dropdown-item" href="/sarana_prasarana">Sarana dan Prasarana</a></li>
            <li><a class="dropdown-item" href="https://www.youtube.com/@mrpdairupas/streams" target="_blank" rel="noopener">Live Streaming</a></li>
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

<!-- Main content -->
<main class="container my-5" data-aos="fade-up">
  <h3 class="text-center mb-4">Jadwal Misa</h3>
  <div class="table-wrapper">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Hari</th>
            <th>Waktu</th>
            <th>Tempat</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          @foreach($jadwal as $item)
            <tr>
              <td>{{ $item->hari }}</td>
              <td>{{ $item->waktu }}</td>
              <td>{{ $item->tempat }}</td>
              <td>{{ $item->keterangan }}</td>
            </tr>
          @endforeach

          @if($jadwal->isEmpty())
            <tr>
              <td colspan="4">Belum ada jadwal misa yang tersedia.</td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
</main>

<!-- Footer -->
<footer class="py-4 bg-footer mt-auto">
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
