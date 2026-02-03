@extends('admin.layout')

@section('title', 'Tambah Galeri')

@section('content')
<h2 class="fw-bold mb-3">Tambah Galeri</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Foto</label>
      <input type="file" name="foto" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Urutan</label>
      <input type="number" name="urutan" class="form-control" value="{{ old('urutan', 0) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <input type="text" name="status" class="form-control" value="{{ old('status', 'draft') }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </form>
</div>
@endsection
