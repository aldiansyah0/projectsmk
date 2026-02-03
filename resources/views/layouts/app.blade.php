<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - SMKN 1 Magetan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">SMKN 1 Magetan</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="/profil">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="/jurusan">Jurusan</a></li>
        <li class="nav-item"><a class="nav-link" href="/berita">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="/galeri">Galeri</a></li>
        <li class="nav-item"><a class="nav-link" href="/guru">Guru</a></li>
        <li class="nav-item"><a class="nav-link" href="/prestasi">Prestasi</a></li>
        <li class="nav-item"><a class="nav-link" href="/alumni">Alumni</a></li>
        <li class="nav-item"><a class="nav-link" href="/kontak">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; {{ date('Y') }} SMKN 1 Magetan</p>
</footer>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
