@extends('admin.layout')

@section('title', 'Tambah Berita')

@section('content')
<h2 class="fw-bold mb-3">Tambah Berita</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Ringkas</label>
      <textarea name="ringkas" class="form-control" rows="2">{{ old('ringkas') }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Konten</label>
      <textarea name="konten" class="form-control" rows="6">{{ old('konten') }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Thumbnail</label>
      <input type="file" name="thumbnail" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <input type="text" name="status" class="form-control" value="{{ old('status', 'draft') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Tanggal Publish</label>
      <input type="date" name="published_at" class="form-control" value="{{ old('published_at') }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </form>
</div>
@endsection
