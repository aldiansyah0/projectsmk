@extends('admin.layout')

@section('title', 'Tambah Banner')

@section('content')
<h2 class="fw-bold mb-3">Tambah Banner</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.banner.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Gambar</label>
      <input type="file" name="gambar" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Link</label>
      <input type="text" name="link" class="form-control" value="{{ old('link') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Urutan</label>
      <input type="number" name="urutan" class="form-control" value="{{ old('urutan', 0) }}">
    </div>
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" name="aktif" id="aktif" value="1" checked>
      <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.banner.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </form>
</div>
@endsection
