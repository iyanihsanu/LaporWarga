@php
  $jenis = old('jenis', $laporan->jenis ?? '');
  $status = old('status', $laporan->status ?? 'Dikirim');
@endphp

<div class="row g-3 mb-3">
  <div class="col-md-4">
    <label class="form-label">Jenis</label>
    <select class="form-select" name="jenis" required>
      <option value="">-- pilih --</option>
      @foreach($jenisAllowed as $j)
        <option value="{{ $j }}" @selected($jenis===$j)>{{ ucfirst($j) }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Status</label>
    <select class="form-select" name="status" required>
      @foreach($statusAllowed as $s)
        <option value="{{ $s }}" @selected($status===$s)>{{ $s }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Tanggal Kejadian</label>
    <input class="form-control" type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian', optional($laporan?->tanggal_kejadian)->format('Y-m-d')) }}" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">Nama Pelapor</label>
    <input class="form-control" name="nama_pelapor" value="{{ old('nama_pelapor', $laporan->nama_pelapor ?? '') }}" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">Telepon Pelapor</label>
    <input class="form-control" name="telepon_pelapor" value="{{ old('telepon_pelapor', $laporan->telepon_pelapor ?? '') }}">
  </div>

  <div class="col-12">
    <label class="form-label">Lokasi Kejadian</label>
    <input class="form-control" name="lokasi_kejadian" value="{{ old('lokasi_kejadian', $laporan->lokasi_kejadian ?? '') }}" required>
  </div>

  <div class="col-12">
    <label class="form-label">Isi Laporan</label>
    <textarea class="form-control" name="isi_laporan" rows="4" required>{{ old('isi_laporan', $laporan->isi_laporan ?? '') }}</textarea>
  </div>

  <div class="col-12">
    <label class="form-label">Foto Bukti (opsional)</label>
    <input class="form-control" type="file" name="foto_bukti" accept="image/*">
    @if(!empty($laporan?->foto_bukti))
      <div class="mt-2">
        <a target="_blank" href="{{ asset('storage/'.$laporan->foto_bukti) }}">Lihat foto saat ini</a>
      </div>
    @endif
  </div>
</div>
