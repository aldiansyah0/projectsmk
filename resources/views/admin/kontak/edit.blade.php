@extends('admin.layout')

@section('title', 'Kontak/Info')

@section('content')
<h2 class="fw-bold mb-3">Kontak/Info Sekolah</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.kontak.update') }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $kontak->alamat) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Telepon</label>
      <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $kontak->telepon) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="text" name="email" class="form-control" value="{{ old('email', $kontak->email) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Maps Link</label>
      <input type="text" name="maps_link" class="form-control" value="{{ old('maps_link', $kontak->maps_link) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Instagram</label>
      <input type="text" name="instagram" class="form-control" value="{{ old('instagram', $kontak->instagram) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Facebook</label>
      <input type="text" name="facebook" class="form-control" value="{{ old('facebook', $kontak->facebook) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">WhatsApp</label>
      <input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $kontak->whatsapp) }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
