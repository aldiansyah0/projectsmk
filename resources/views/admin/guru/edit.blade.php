@extends('admin.layout')

@section('title', 'Edit Guru')

@section('content')
<h2 class="fw-bold mb-3">Edit Guru</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.guru.update', $item) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Mapel</label>
      <input type="text" name="mapel" class="form-control" value="{{ old('mapel', $item->mapel) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Foto</label>
      <input type="file" name="foto" class="form-control">
      @if ($item->foto)
        <div class="mt-2">
          <img src="{{ asset('storage/'.$item->foto) }}" alt="Foto" style="max-height:120px;">
        </div>
      @endif
    </div>
    <div class="mb-3">
      <label class="form-label">Bio</label>
      <textarea name="bio" class="form-control" rows="4">{{ old('bio', $item->bio) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <input type="text" name="status" class="form-control" value="{{ old('status', $item->status) }}">
    </div>
    <button class="btn btn-primary">Perbarui</button>
    <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </form>
</div>
@endsection
