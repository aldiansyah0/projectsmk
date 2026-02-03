@extends('admin.layout')

@section('title', 'Edit Jurusan')

@section('content')
<h2 class="fw-bold mb-3">Edit Jurusan</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.jurusan.update', $jurusan) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" value="{{ old('nama', $jurusan->nama) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
    </div>
    <button class="btn btn-primary">Perbarui</button>
    <a href="{{ route('admin.jurusan.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </form>
</div>
@endsection
