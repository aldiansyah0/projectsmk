@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<div class="container py-5">
  <h1 class="fw-bold mb-4">Galeri Foto</h1>
  <div class="row g-4">
    @forelse ($items as $item)
      <div class="col-md-3">
        <div class="card h-100">
          @if ($item->foto)
            <img src="{{ asset('storage/'.$item->foto) }}" class="card-img-top" alt="{{ $item->judul }}">
          @endif
          <div class="card-body">
            <h6 class="mb-1">{{ $item->judul }}</h6>
            <p class="text-muted mb-0">{{ $item->keterangan }}</p>
          </div>
        </div>
      </div>
    @empty
      <p class="text-muted">Belum ada galeri.</p>
    @endforelse
  </div>
</div>
@endsection
