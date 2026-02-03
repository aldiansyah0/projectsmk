@extends('admin.layout')

@section('title', 'Tambah Prestasi')

@section('content')
<h2 class="fw-bold mb-3">Tambah Prestasi</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.prestasi.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Siswa/Alumni</label>
      <input type="text" name="siswa_alumni" class="form-control" value="{{ old('siswa_alumni') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Tahun</label>
      <input type="text" name="tahun" class="form-control" value="{{ old('tahun') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Tingkat</label>
      <input type="text" name="tingkat" class="form-control" value="{{ old('tingkat') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <input type="text" name="status" class="form-control" value="{{ old('status', 'aktif') }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.prestasi.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </form>
</div>
@endsection
