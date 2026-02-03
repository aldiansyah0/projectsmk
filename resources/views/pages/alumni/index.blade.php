@extends('layouts.app')

@section('title', 'Siswa & Alumni')

@section('content')
<div class="container py-5">
  <h1 class="fw-bold mb-4">Siswa & Alumni</h1>
  <div class="admin-card p-3 rounded bg-white">
    <table class="table table-bordered align-middle mb-0">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Angkatan</th>
          <th>Kelas/Jurusan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($items as $item)
          <tr>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->angkatan }}</td>
            <td>{{ $item->kelas_jurusan }}</td>
            <td>{{ $item->status }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="text-center text-muted">Belum ada data.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
