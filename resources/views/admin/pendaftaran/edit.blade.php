@extends('admin.layout')

@section('title', 'Pendaftaran')

@section('content')
<h2 class="fw-bold mb-3">Pengaturan Pendaftaran</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.pendaftaran.update') }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control" value="{{ old('judul', $pendaftaran->judul) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $pendaftaran->deskripsi) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Syarat</label>
      <textarea name="syarat" class="form-control" rows="4">{{ old('syarat', $pendaftaran->syarat) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Alur</label>
      <textarea name="alur" class="form-control" rows="4">{{ old('alur', $pendaftaran->alur) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Link Form</label>
      <input type="text" name="link_form" class="form-control" value="{{ old('link_form', $pendaftaran->link_form) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <input type="text" name="status" class="form-control" value="{{ old('status', $pendaftaran->status) }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
