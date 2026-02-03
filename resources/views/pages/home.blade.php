@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

@if (!empty($banners) && $banners->count())
<section class="py-4 bg-light">
  <div class="container">
    <div class="row g-3">
      @foreach ($banners as $banner)
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            @if ($banner->gambar)
              <img src="{{ asset('storage/'.$banner->gambar) }}" class="card-img-top" alt="{{ $banner->judul }}">
            @endif
            <div class="card-body">
              <h5 class="card-title">{{ $banner->judul }}</h5>
              @if ($banner->link)
                <a href="{{ $banner->link }}" class="btn btn-sm btn-primary" target="_blank" rel="noopener">Lihat</a>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- HERO -->
<section class="bg-primary text-white py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <span class="badge bg-warning text-dark mb-3">SMK Pusat Keunggulan</span>
        <h1 class="fw-bold display-5 mt-2">
          Mencetak Generasi <br> Siap Kerja & Unggul
        </h1>
        <p class="lead">
          SMK Negeri 1 Magetan adalah sekolah vokasi yang berfokus pada
          keterampilan, karakter, dan kesiapan industri.
        </p>
        <a href="/ppdb" class="btn btn-warning btn-lg shadow">
          Daftar PPDB
        </a>
      </div>

      <div class="col-md-6 text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png"
             class="img-fluid" width="380">
      </div>
    </div>
  </div>
</section>
<!-- KEUNGGULAN -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Kenapa SMKN 1 Magetan?</h2>
      <p class="text-muted">Pilihan tepat untuk masa depanmu</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <h5>🎓 Guru Profesional</h5>
            <p>Didukung tenaga pendidik berpengalaman.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <h5>🏭 Link Industri</h5>
            <p>Kerja sama aktif dengan dunia usaha & industri.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <h5>🚀 Lulusan Berkualitas</h5>
            <p>Siap kerja, kuliah, dan berwirausaha.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- JURUSAN -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Program Keahlian</h2>
      <p class="text-muted">Jurusan unggulan SMKN 1 Magetan</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5>Rekayasa Perangkat Lunak</h5>
            <p>Belajar pemrograman, web, dan aplikasi.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5>TKJ</h5>
            <p>Jaringan komputer & infrastruktur IT.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5>Multimedia</h5>
            <p>Desain grafis, video, dan konten kreatif.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- CTA PPDB -->
<section class="py-5 bg-dark text-white text-center">
  <div class="container">
    <h2 class="fw-bold">Penerimaan Peserta Didik Baru</h2>
    <p class="lead">Bergabung bersama SMKN 1 Magetan sekarang</p>
    <a href="/ppdb" class="btn btn-warning btn-lg">
      Daftar Sekarang
    </a>
  </div>
</section>

@if (!empty($beritas) && $beritas->count())
<section class="py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold">Berita Terbaru</h2>
      <p class="text-muted">Info dan kegiatan sekolah</p>
    </div>
    <div class="row g-4">
      @foreach ($beritas as $item)
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            @if ($item->thumbnail)
              <img src="{{ asset('storage/'.$item->thumbnail) }}" class="card-img-top" alt="{{ $item->judul }}">
            @endif
            <div class="card-body">
              <h5>{{ $item->judul }}</h5>
              <p class="text-muted">{{ \Illuminate\Support\Str::limit($item->ringkas, 120) }}</p>
              <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-sm btn-outline-primary">Baca</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif


@endsection
