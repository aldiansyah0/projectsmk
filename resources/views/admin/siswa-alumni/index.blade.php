@extends('admin.layout')

@section('title', 'Siswa/Alumni')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="fw-bold mb-0">Siswa/Alumni</h2>
  <a href="{{ route('admin.siswa-alumni.create') }}" class="btn btn-primary">Tambah</a>
</div>

<div class="admin-card p-3 rounded">
  <table class="table table-bordered align-middle mb-0">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Angkatan</th>
        <th>Status</th>
        <th width="160">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($items as $item)
      <tr>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->angkatan }}</td>
        <td>{{ $item->status }}</td>
        <td>
          <a href="{{ route('admin.siswa-alumni.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="{{ route('admin.siswa-alumni.destroy', $item) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data ini?')">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="4" class="text-center text-muted">Belum ada data.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
