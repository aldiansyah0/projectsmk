<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Admin SMKN 1 Magetan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        body { background: #f6f8fb; }
        .admin-shell { min-height: 100vh; }
        .admin-sidebar { width: 260px; background: #0b2b5e; }
        .admin-sidebar a { color: #e9f0ff; text-decoration: none; }
        .admin-sidebar .active, .admin-sidebar a:hover { color: #fff; }
        .admin-card { background: #fff; border: 1px solid #e5e7eb; }
    </style>
</head>
<body>
<div class="admin-shell d-flex">
    <aside class="admin-sidebar p-4">
        <div class="mb-4">
            <div class="fw-bold text-white">SMKN 1 Magetan</div>
            <small class="text-light">Admin Panel</small>
        </div>
        <ul class="list-unstyled">
            <li class="mb-2"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="mb-2"><a href="{{ route('admin.berita.index') }}">Berita</a></li>
            <li class="mb-2"><a href="{{ route('admin.galeri.index') }}">Galeri</a></li>
            <li class="mb-2"><a href="{{ route('admin.guru.index') }}">Guru</a></li>
            <li class="mb-2"><a href="{{ route('admin.prestasi.index') }}">Prestasi</a></li>
            <li class="mb-2"><a href="{{ route('admin.banner.index') }}">Banner</a></li>
            <li class="mb-2"><a href="{{ route('admin.jurusan.index') }}">Jurusan</a></li>
            <li class="mb-2"><a href="{{ route('admin.siswa-alumni.index') }}">Siswa/Alumni</a></li>
            <li class="mb-2"><a href="{{ route('admin.pendaftaran.edit') }}">Pendaftaran</a></li>
            <li class="mb-2"><a href="{{ route('admin.kontak.edit') }}">Kontak/Info</a></li>
            <li class="mb-2"><a href="{{ route('admin.profil-sekolah.edit') }}">Profil Sekolah</a></li>
        </ul>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100">Logout</button>
        </form>
    </aside>
    <main class="flex-grow-1 p-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
