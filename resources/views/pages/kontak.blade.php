@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="container py-5">
  <h1>Kontak & Info</h1>
  @if ($kontak)
    <ul class="list-unstyled">
      <li><strong>Alamat:</strong> {{ $kontak->alamat }}</li>
      <li><strong>Telepon:</strong> {{ $kontak->telepon }}</li>
      <li><strong>Email:</strong> {{ $kontak->email }}</li>
      <li><strong>WhatsApp:</strong> {{ $kontak->whatsapp }}</li>
      <li><strong>Instagram:</strong> {{ $kontak->instagram }}</li>
      <li><strong>Facebook:</strong> {{ $kontak->facebook }}</li>
    </ul>
    @if ($kontak->maps_link)
      <a href="{{ $kontak->maps_link }}" class="btn btn-primary btn-sm" target="_blank" rel="noopener">Lihat Maps</a>
    @endif
  @else
    <p>Kontak sekolah belum diisi.</p>
  @endif
</div>
@endsection
