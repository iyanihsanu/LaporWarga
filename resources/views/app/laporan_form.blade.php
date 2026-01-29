@extends('app.layout', [
  'header' => $judul,
  'title' => $judul,
  'backUrl' => route('dashboard')
])

@section('content')
    <div class="mb-3 rounded bg-red-50 text-red-700 px-3 py-2 text-xs">
        Mohon jangan memberikan laporan palsu!
    </div>

    <form class="space-y-4" method="POST" action="{{ route('laporan.store', $jenis) }}" enctype="multipart/form-data">
        @csrf

        <div class="rounded-xl border bg-slate-50 p-4">
            <div class="text-sm font-semibold mb-2">Unggah Foto Bukti Laporan</div>
            <input type="file" name="foto_bukti" class="block w-full text-sm" />
            @error('foto_bukti') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-medium">Nama Pelapor</label>
            <input name="nama_pelapor" value="{{ old('nama_pelapor') }}" class="mt-1 w-full rounded-lg border px-3 py-2" />
            @error('nama_pelapor') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-medium">Telepon Pelapor</label>
            <input name="telepon_pelapor" value="{{ old('telepon_pelapor') }}" class="mt-1 w-full rounded-lg border px-3 py-2" />
            @error('telepon_pelapor') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-medium">Lokasi Kejadian</label>
            <input name="lokasi_kejadian" value="{{ old('lokasi_kejadian') }}" class="mt-1 w-full rounded-lg border px-3 py-2" />
            @error('lokasi_kejadian') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-medium">Tanggal Kejadian</label>
            <input type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian') }}" class="mt-1 w-full rounded-lg border px-3 py-2" />
            @error('tanggal_kejadian') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-medium">Isi Laporan</label>
            <textarea name="isi_laporan" rows="4" class="mt-1 w-full rounded-lg border px-3 py-2">{{ old('isi_laporan') }}</textarea>
            @error('isi_laporan') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
        </div>

        <button class="w-full rounded-lg bg-sky-700 text-white py-3 font-semibold">
            Kirim Laporan
        </button>
    </form>
@endsection
