@extends('layouts.app', ['title'=>'Detail Laporan', 'header'=>'Detail Laporan'])

@section('content')
<div class="card shadow-sm">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <div class="text-secondary small">Jenis</div>
        <div class="fw-semibold text-capitalize">{{ $laporan->jenis }}</div>
      </div>
      <div class="col-md-6">
        <div class="text-secondary small">Status</div>
        <div class="fw-semibold">{{ $laporan->status }}</div>
      </div>

      <div class="col-md-6">
        <div class="text-secondary small">Nama Pelapor</div>
        <div class="fw-semibold">{{ $laporan->nama_pelapor }}</div>
      </div>
      <div class="col-md-6">
        <div class="text-secondary small">Telepon</div>
        <div class="fw-semibold">{{ $laporan->telepon_pelapor ?? '-' }}</div>
      </div>

      <div class="col-md-6">
        <div class="text-secondary small">Lokasi</div>
        <div class="fw-semibold">{{ $laporan->lokasi_kejadian }}</div>
      </div>
      <div class="col-md-6">
        <div class="text-secondary small">Tanggal</div>
        <div class="fw-semibold">{{ $laporan->tanggal_kejadian->format('d-m-Y') }}</div>
      </div>

      <div class="col-12">
        <div class="text-secondary small">Isi Laporan</div>
        <div class="border rounded p-3 bg-light">{{ $laporan->isi_laporan }}</div>
      </div>

      <div class="col-12">
        <div class="text-secondary small mb-2">Foto Bukti</div>
        @if($laporan->foto)
          <a class="btn btn-outline-primary btn-sm" target="_blank" href="{{ asset('storage/'.$laporan->foto) }}">Lihat Foto</a>
        @else
          <div class="text-secondary">Tidak ada foto</div>
        @endif
      </div>
    </div>

    <div class="d-flex gap-2 mt-4">
      <a class="btn btn-warning" href="{{ route('laporans.edit', $laporan) }}">Edit</a>
      <a class="btn btn-outline-secondary" href="{{ route('laporans.index') }}">Kembali</a>
    </div>
  </div>
</div>
@endsection
