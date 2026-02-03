@extends('layouts.app')

@section('title', 'Jurusan')

@section('content')
<div class="container py-5">
  <h1 class="fw-bold mb-4">Jurusan</h1>
  <div class="row g-4">
    @forelse ($jurusans as $jurusan)
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">{{ $jurusan->nama }}</h5>
            <p class="card-text">{{ $jurusan->deskripsi }}</p>
          </div>
        </div>
      </div>
    @empty
      <p class="text-muted">Belum ada jurusan.</p>
    @endforelse
  </div>
</div>
@endsection
