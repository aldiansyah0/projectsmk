@extends('admin.layout')

@section('title', 'Profil Sekolah')

@section('content')
<h2 class="fw-bold mb-3">Profil Sekolah</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.profil-sekolah.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Nama Sekolah</label>
      <input type="text" name="nama" class="form-control" value="{{ old('nama', $profil->nama) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Sejarah</label>
      <textarea name="sejarah" class="form-control" rows="4">{{ old('sejarah', $profil->sejarah) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Visi</label>
      <textarea name="visi" class="form-control" rows="3">{{ old('visi', $profil->visi) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Misi</label>
      <textarea name="misi" class="form-control" rows="3">{{ old('misi', $profil->misi) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Logo</label>
      <input type="file" name="logo" class="form-control">
      @if ($profil->logo)
        <div class="mt-2">
          <img src="{{ asset('storage/'.$profil->logo) }}" alt="Logo" style="max-height:120px;">
        </div>
      @endif
    </div>
    <div class="mb-3">
      <label class="form-label">Akreditasi</label>
      <input type="text" name="akreditasi" class="form-control" value="{{ old('akreditasi', $profil->akreditasi) }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
