@extends('layouts.app')

@section('title', 'Form Pemeriksaan SOAP')

@section('content')
<div class="card shadow-sm p-4">
  <h3 class="text-center mb-4">🩺 Form Pemeriksaan Pasien (SOAP)</h3>

  <form action="{{ route('soap.simpan') }}" method="POST">
    @csrf

    <!-- Subjective -->
    <div class="mb-3">
      <label class="form-label">S - Subjective (Keluhan Utama)</label>
      <textarea class="form-control" name="subjective" rows="3" placeholder="Keluhan pasien..." required></textarea>
    </div>

    <!-- Objective -->
    <div class="mb-3">
      <label class="form-label">O - Objective (Pemeriksaan Fisik/Lab)</label>
      <textarea class="form-control" name="objective" rows="3" placeholder="Hasil pemeriksaan fisik, tanda vital, lab..." required></textarea>
    </div>

    <!-- Assessment -->
    <div class="mb-3">
      <label class="form-label">A - Assessment (Diagnosis)</label>
      <textarea class="form-control" name="assessment" rows="2" placeholder="Diagnosis dokter..." required></textarea>
    </div>

    <!-- Plan -->
    <div class="mb-3">
      <label class="form-label">P - Plan (Rencana Terapi/Tindakan)</label>
      <textarea class="form-control" name="plan" rows="3" placeholder="Rencana terapi, obat, kontrol..." required></textarea>
    </div>

    <!-- Tambahan: relasi pasien -->
    <div class="mb-3">
      <label class="form-label">Pasien ID</label>
      <input type="number" class="form-control" name="pasien_id" placeholder="ID pasien" required>
    </div>

    <!-- Tombol -->
    <div class="d-flex justify-content-between mt-4">
      <a href="{{ route('soap.index') }}" class="btn btn-secondary">← Kembali</a>
      <button type="submit" class="btn btn-success">💾 Simpan</button>
    </div>
  </form>
</div>
@endsection