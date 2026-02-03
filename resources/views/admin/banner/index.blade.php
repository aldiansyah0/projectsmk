@extends('admin.layout')

@section('title', 'Banner')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="fw-bold mb-0">Banner</h2>
  <a href="{{ route('admin.banner.create') }}" class="btn btn-primary">Tambah</a>
</div>

<div class="admin-card p-3 rounded">
  <table class="table table-bordered align-middle mb-0">
    <thead>
      <tr>
        <th>Judul</th>
        <th>Urutan</th>
        <th>Aktif</th>
        <th width="160">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($items as $item)
      <tr>
        <td>{{ $item->judul }}</td>
        <td>{{ $item->urutan }}</td>
        <td>{{ $item->aktif ? 'Ya' : 'Tidak' }}</td>
        <td>
          <a href="{{ route('admin.banner.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="{{ route('admin.banner.destroy', $item) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus banner ini?')">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="4" class="text-center text-muted">Belum ada banner.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
