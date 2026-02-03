@extends('admin.layout')

@section('title', 'Edit Galeri')

@section('content')
<h2 class="fw-bold mb-3">Edit Galeri</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.galeri.update', $item) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control" value="{{ old('judul', $item->judul) }}" required>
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
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $item->keterangan) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Urutan</label>
      <input type="number" name="urutan" class="form-control" value="{{ old('urutan', $item->urutan) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <input type="text" name="status" class="form-control" value="{{ old('status', $item->status) }}">
    </div>
    <button class="btn btn-primary">Perbarui</button>
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </form>
</div>
@endsection
