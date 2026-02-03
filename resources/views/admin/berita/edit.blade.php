@extends('admin.layout')

@section('title', 'Edit Berita')

@section('content')
<h2 class="fw-bold mb-3">Edit Berita</h2>

<div class="admin-card p-3 rounded">
  <form method="POST" action="{{ route('admin.berita.update', $item) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control" value="{{ old('judul', $item->judul) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Ringkas</label>
      <textarea name="ringkas" class="form-control" rows="2">{{ old('ringkas', $item->ringkas) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Konten</label>
      <textarea name="konten" class="form-control" rows="6">{{ old('konten', $item->konten) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Thumbnail</label>
      <input type="file" name="thumbnail" class="form-control">
      @if ($item->thumbnail)
        <div class="mt-2">
          <img src="{{ asset('storage/'.$item->thumbnail) }}" alt="Thumbnail" style="max-height:120px;">
        </div>
      @endif
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <input type="text" name="status" class="form-control" value="{{ old('status', $item->status) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Tanggal Publish</label>
      <input type="date" name="published_at" class="form-control" value="{{ old('published_at', optional($item->published_at)->format('Y-m-d')) }}">
    </div>
    <button class="btn btn-primary">Perbarui</button>
    <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </form>
</div>
@endsection
