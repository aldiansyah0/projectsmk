@extends('layouts.app')

@section('title', 'PPDB')

@section('content')
<div class="container py-5">
  <h1 class="fw-bold">PPDB</h1>
  @if ($pendaftaran)
    <p class="text-muted">{{ $pendaftaran->deskripsi }}</p>
    <div class="mb-3">
      <strong>Syarat:</strong>
      <div>{!! nl2br(e($pendaftaran->syarat)) !!}</div>
    </div>
    <div class="mb-3">
      <strong>Alur:</strong>
      <div>{!! nl2br(e($pendaftaran->alur)) !!}</div>
    </div>
    @if ($pendaftaran->link_form)
      <a href="{{ $pendaftaran->link_form }}" class="btn btn-warning btn-sm mb-3" target="_blank" rel="noopener">Link Form Online</a>
    @endif
  @endif

  <div class="card p-3">
    <form method="POST" action="/ppdb">
      @csrf
      <input name="nama" class="form-control mb-2" placeholder="Nama Lengkap">
      <input name="asal_sekolah" class="form-control mb-2" placeholder="Asal Sekolah">
      <input name="jurusan_pilihan" class="form-control mb-2" placeholder="Jurusan Pilihan">
      <input name="no_hp" class="form-control mb-2" placeholder="No HP/WA">
      <button class="btn btn-primary">Daftar</button>
    </form>
  </div>
</div>
@endsection
