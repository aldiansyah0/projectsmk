@extends('layouts.app')

@section('title', $item->judul)

@section('content')
<div class="container py-5">
  <a href="{{ route('berita.index') }}" class="btn btn-sm btn-outline-secondary mb-3">Kembali</a>
  <h1 class="fw-bold">{{ $item->judul }}</h1>
  @if ($item->published_at)
    <p class="text-muted">{{ $item->published_at->format('d M Y') }}</p>
  @endif
  @if ($item->thumbnail)
    <img src="{{ asset('storage/'.$item->thumbnail) }}" class="img-fluid my-3" alt="{{ $item->judul }}">
  @endif
  <div class="mt-3">
    {!! nl2br(e($item->konten)) !!}
  </div>
</div>
@endsection
