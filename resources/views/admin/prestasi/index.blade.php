@extends('admin.layout')

@section('title', 'Prestasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="fw-bold mb-0">Prestasi</h2>
  <a href="{{ route('admin.prestasi.create') }}" class="btn btn-primary">Tambah</a>
</div>

<div class="admin-card p-3 rounded">
  <table class="table table-bordered align-middle mb-0">
    <thead>
      <tr>
        <th>Judul</th>
        <th>Siswa/Alumni</th>
        <th>Tahun</th>
        <th width="160">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($items as $item)
      <tr>
        <td>{{ $item->judul }}</td>
        <td>{{ $item->siswa_alumni }}</td>
        <td>{{ $item->tahun }}</td>
        <td>
          <a href="{{ route('admin.prestasi.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="{{ route('admin.prestasi.destroy', $item) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus prestasi ini?')">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="4" class="text-center text-muted">Belum ada prestasi.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
