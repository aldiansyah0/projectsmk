@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<div class="container py-5">
  <h1 class="fw-bold mb-4">Berita Terbaru</h1>
  <div class="row g-4">
    @forelse ($items as $item)
      <div class="col-md-4">
        <div class="card h-100">
          @if ($item->thumbnail)
            <img src="{{ asset('storage/'.$item->thumbnail) }}" class="card-img-top" alt="{{ $item->judul }}">
          @endif
          <div class="card-body">
            <h5 class="card-title">{{ $item->judul }}</h5>
            <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($item->ringkas, 120) }}</p>
            <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-primary btn-sm">Baca</a>
          </div>
        </div>
      </div>
    @empty
      <p class="text-muted">Belum ada berita.</p>
    @endforelse
  </div>
</div>
@endsection
