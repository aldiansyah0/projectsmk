@extends('layouts.app')

@section('title', 'Prestasi')

@section('content')
<div class="container py-5">
  <h1 class="fw-bold mb-4">Prestasi</h1>
  <div class="admin-card p-3 rounded bg-white">
    <table class="table table-bordered align-middle mb-0">
      <thead>
        <tr>
          <th>Judul</th>
          <th>Siswa/Alumni</th>
          <th>Tahun</th>
          <th>Tingkat</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($items as $item)
          <tr>
            <td>{{ $item->judul }}</td>
            <td>{{ $item->siswa_alumni }}</td>
            <td>{{ $item->tahun }}</td>
            <td>{{ $item->tingkat }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="text-center text-muted">Belum ada prestasi.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
