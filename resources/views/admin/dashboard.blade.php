@extends('admin.layout')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-4">
  <h1 class="fw-bold">Dashboard Admin</h1>
  <p class="text-muted">Pusat kendali konten dan data sekolah.</p>
</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="admin-card p-3 rounded">
      <h5 class="fw-bold">Berita</h5>
      <p class="text-muted mb-2">Kelola berita terbaru sekolah.</p>
      <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-primary">Kelola</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-3 rounded">
      <h5 class="fw-bold">Galeri</h5>
      <p class="text-muted mb-2">Kelola foto kegiatan.</p>
      <a href="{{ route('admin.galeri.index') }}" class="btn btn-sm btn-primary">Kelola</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-3 rounded">
      <h5 class="fw-bold">Guru</h5>
      <p class="text-muted mb-2">Data guru dan pengajar.</p>
      <a href="{{ route('admin.guru.index') }}" class="btn btn-sm btn-primary">Kelola</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-3 rounded">
      <h5 class="fw-bold">Jurusan</h5>
      <p class="text-muted mb-2">Kelola program keahlian.</p>
      <a href="{{ route('admin.jurusan.index') }}" class="btn btn-sm btn-primary">Kelola</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-3 rounded">
      <h5 class="fw-bold">Prestasi</h5>
      <p class="text-muted mb-2">Prestasi siswa dan alumni.</p>
      <a href="{{ route('admin.prestasi.index') }}" class="btn btn-sm btn-primary">Kelola</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-3 rounded">
      <h5 class="fw-bold">Banner</h5>
      <p class="text-muted mb-2">Banner utama dashboard.</p>
      <a href="{{ route('admin.banner.index') }}" class="btn btn-sm btn-primary">Kelola</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-3 rounded">
      <h5 class="fw-bold">Siswa/Alumni</h5>
      <p class="text-muted mb-2">Data siswa baru dan alumni.</p>
      <a href="{{ route('admin.siswa-alumni.index') }}" class="btn btn-sm btn-primary">Kelola</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-3 rounded">
      <h5 class="fw-bold">Pendaftaran</h5>
      <p class="text-muted mb-2">Pengaturan form pendaftaran.</p>
      <a href="{{ route('admin.pendaftaran.edit') }}" class="btn btn-sm btn-primary">Kelola</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-3 rounded">
      <h5 class="fw-bold">Kontak/Info</h5>
      <p class="text-muted mb-2">Alamat dan media sosial.</p>
      <a href="{{ route('admin.kontak.edit') }}" class="btn btn-sm btn-primary">Kelola</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="admin-card p-3 rounded">
      <h5 class="fw-bold">Profil Sekolah</h5>
      <p class="text-muted mb-2">Visi, misi, sejarah.</p>
      <a href="{{ route('admin.profil-sekolah.edit') }}" class="btn btn-sm btn-primary">Kelola</a>
    </div>
  </div>
</div>
@endsection
