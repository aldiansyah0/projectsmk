@extends('layouts.app')

@section('title', 'Guru')

@section('content')
<div class="container py-5">
  <h1 class="fw-bold mb-4">Guru Pengajar</h1>
  <div class="row g-4">
    @forelse ($items as $item)
      <div class="col-md-4">
        <div class="card h-100">
          @if ($item->foto)
            <img src="{{ asset('storage/'.$item->foto) }}" class="card-img-top" alt="{{ $item->nama }}">
          @endif
          <div class="card-body">
            <h5 class="card-title">{{ $item->nama }}</h5>
            <p class="text-muted">{{ $item->mapel }}</p>
            <p class="mb-0">{{ $item->bio }}</p>
          </div>
        </div>
      </div>
    @empty
      <p class="text-muted">Belum ada data guru.</p>
    @endforelse
  </div>
</div>
@endsection
