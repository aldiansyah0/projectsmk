@extends('admin.layout')

@section('title', 'Edit Siswa/Alumni')

@section('content')
<h2 class="fw-bold mb-3">Edit Siswa/Alumni</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.siswa-alumni.update', $item) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Angkatan</label>
      <input type="text" name="angkatan" class="form-control" value="{{ old('angkatan', $item->angkatan) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Kelas/Jurusan</label>
      <input type="text" name="kelas_jurusan" class="form-control" value="{{ old('kelas_jurusan', $item->kelas_jurusan) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <input type="text" name="status" class="form-control" value="{{ old('status', $item->status) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $item->keterangan) }}</textarea>
    </div>
    <button class="btn btn-primary">Perbarui</button>
    <a href="{{ route('admin.siswa-alumni.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </form>
</div>
@endsection
