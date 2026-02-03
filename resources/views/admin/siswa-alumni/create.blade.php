@extends('admin.layout')

@section('title', 'Tambah Siswa/Alumni')

@section('content')
<h2 class="fw-bold mb-3">Tambah Siswa/Alumni</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.siswa-alumni.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Angkatan</label>
      <input type="text" name="angkatan" class="form-control" value="{{ old('angkatan') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Kelas/Jurusan</label>
      <input type="text" name="kelas_jurusan" class="form-control" value="{{ old('kelas_jurusan') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <input type="text" name="status" class="form-control" value="{{ old('status', 'siswa') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.siswa-alumni.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </form>
</div>
@endsection
