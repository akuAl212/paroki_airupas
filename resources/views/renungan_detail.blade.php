<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $item->judul }} - Renungan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to bottom, #fdfdfd, #f2f0ee);
      color: #493628;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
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
    .custom-image-container {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }
    .custom-image-container img {
      max-width: 100%;
      max-height: 320px;
      object-fit: cover;
      border-radius: 10px;
    }
    .blockquote {
      font-style: italic;
      color: #7a5c49;
      border-left: 4px solid #AB886D;
      padding-left: 1rem;
    }
    .youtube-wrapper {
      margin-top: 30px;
      text-align: center;
    }
    .youtube-iframe {
      width: 100%;
      max-width: 480px;
      height: 270px;
      border-radius: 10px;
      border: none;
    }
    .youtube-channel {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      margin-top: 20px;
      font-weight: bold;
      color: #AB886D;
      transition: 0.3s;
    }
    .youtube-channel:hover {
      color: #7a5c49;
      text-decoration: underline;
    }
    .youtube-icon {
      width: 26px;
      height: 26px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-hero shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary-coklat d-flex align-items-center" href="/">
      <img src="{{ asset('images/logo_paroki.png') }}" alt="Logo" style="height: 40px;" class="me-2">
      Gereja Paroki Air Upas
    </a>
  </div>
</nav>

<!-- Konten -->
<div class="container my-5 content-wrapper" data-aos="fade-up">
  <h3 class="text-center mb-4">{{ $item->judul }}</h3>
  
  @if($item->foto)
    <div class="custom-image-container" data-aos="zoom-in">
      <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->judul }}">
    </div>
  @endif

  <div class="text-center text-muted mb-3">
    <small>
      Ditulis oleh: <strong>{{ $item->penulis ?? 'Admin' }}</strong> |
      {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }} |
      {{ $item->kategori ?? '-' }}
    </small>
  </div>

  <div class="mx-auto" style="max-width: 800px;">
    @if($item->kutipan)
      <blockquote class="blockquote text-center fst-italic mb-4">
        “{{ $item->kutipan }}”
      </blockquote>
    @endif

    {!! $item->isi !!}

    <!-- YouTube Section -->
    <div class="youtube-wrapper">
      @php
        $youtubeUrl = $item->youtube_link ?? null;
        $videoId = null;

        if ($youtubeUrl) {
            if (Str::contains($youtubeUrl, 'youtu.be/')) {
                $videoId = Str::after($youtubeUrl, 'youtu.be/');
            } elseif (Str::contains($youtubeUrl, 'watch?v=')) {
                $videoId = Str::after($youtubeUrl, 'v=');
                $videoId = explode('&', $videoId)[0]; // Clean up extra params
            }
        }
      @endphp

      @if($videoId)
        <iframe class="youtube-iframe"
          src="https://www.youtube.com/embed/{{ $videoId }}"
          allowfullscreen
        ></iframe>
      @else
        <a href="https://www.youtube.com/channel/UCteB-F_OF4Q_AuxscujBt3A" target="_blank" class="youtube-channel">
          <img src="{{ asset('images/youtube_icon.png') }}" alt="YouTube" class="w-6 h-6">
          Komsos Paroki MRPD Air Upas
        </a>
      @endif
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="{{ route('renungan.index') }}" class="btn btn-outline-secondary">← Kembali ke Daftar Renungan</a>
  </div>
</div>

<!-- Footer -->
<footer class="py-4 bg-footer mt-auto">
  <div class="container d-flex flex-column flex-md-row justify-content-between text-center text-md-start gap-3">
    <div>
      <h6 class="fw-bold">Gereja Paroki Air Upas</h6>
      <small>Air Upas No.1, Kab. Ketapang, Kalimantan Barat 78863</small>
    </div>
    <div>
      <h6 class="fw-bold">Kontak:</h6>
      <small>Sekretariat: 08123 4567 8910<br>parokiairupas@gmail.com</small>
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
