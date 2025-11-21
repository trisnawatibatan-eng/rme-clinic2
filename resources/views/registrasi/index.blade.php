@extends('layouts.app')

@section('title', 'Daftar Registrasi')

@section('content')
<div class="card shadow-sm p-4">
  <h3 class="mb-4">📋 Daftar Registrasi Pasien</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="mb-3">
    <a href="{{ route('registrasi.baru') }}" class="btn btn-primary">+ Pasien Baru</a>
    <a href="{{ route('registrasi.lama') }}" class="btn btn-secondary">+ Pasien Lama</a>
  </div>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No RM</th>
        <th>Nama</th>
        <th>Poli Tujuan</th>
        <th>Tanggal Kunjungan</th>
      </tr>
    </thead>
    <tbody>
      @foreach($registrasi as $r)
        <tr>
          <td>{{ $r->pasien->no_rm }}</td>
          <td>{{ $r->pasien->nama }}</td>
          <td>{{ $r->poli_tujuan }}</td>
          <td>{{ $r->tanggal_kunjungan }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection