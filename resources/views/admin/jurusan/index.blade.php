@extends('admin.layout')

@section('title', 'Jurusan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="fw-bold mb-0">Jurusan</h2>
  <a href="{{ route('admin.jurusan.create') }}" class="btn btn-primary">Tambah</a>
</div>

<div class="admin-card p-3 rounded">
  <table class="table table-bordered align-middle mb-0">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Deskripsi</th>
        <th width="160">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($jurusans as $jurusan)
      <tr>
        <td>{{ $jurusan->nama }}</td>
        <td>{{ $jurusan->deskripsi }}</td>
        <td>
          <a href="{{ route('admin.jurusan.edit', $jurusan) }}" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="{{ route('admin.jurusan.destroy', $jurusan) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus jurusan ini?')">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="3" class="text-center text-muted">Belum ada jurusan.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
