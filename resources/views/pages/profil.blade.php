@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="container py-5">
  <h1>Profil Sekolah</h1>
  @if ($profil)
    @if ($profil->logo)
      <img src="{{ asset('storage/'.$profil->logo) }}" alt="Logo" style="max-height:120px;" class="mb-3">
    @endif
    <p class="fw-bold mb-1">{{ $profil->nama }}</p>
    <p class="text-muted">Akreditasi: {{ $profil->akreditasi }}</p>
    <h5>Sejarah</h5>
    <p>{!! nl2br(e($profil->sejarah)) !!}</p>
    <h5>Visi</h5>
    <p>{!! nl2br(e($profil->visi)) !!}</p>
    <h5>Misi</h5>
    <p>{!! nl2br(e($profil->misi)) !!}</p>
  @else
    <p>Profil sekolah belum diisi.</p>
  @endif
</div>
@endsection
