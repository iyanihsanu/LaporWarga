@extends('app.layout', [
  'header' => 'Riwayat Laporan',
  'title' => 'Riwayat'
])

@section('content')
    @if ($laporans->isEmpty())
        <div class="rounded bg-red-50 text-red-700 px-3 py-2 text-sm">
            Anda Belum Melaporkan Kejadian
        </div>
    @else
        <div class="space-y-3">
            @foreach ($laporans as $l)
                <div class="rounded-xl border overflow-hidden">
                    <div class="px-4 py-2 text-white text-sm font-semibold
                        {{ $l->jenis === 'kebakaran' ? 'bg-red-500' : ($l->jenis === 'medis' ? 'bg-cyan-500' : 'bg-amber-500') }}">
                        {{ ucfirst($l->jenis) }}
                    </div>

                    <div class="p-4 text-sm">
                        <div class="font-semibold mb-1">{{ $l->nama_pelapor }}</div>
                        <div class="text-xs text-slate-500 mb-2">{{ \Carbon\Carbon::parse($l->tanggal_kejadian)->format('d M Y') }}</div>
                        <div class="text-slate-700">{{ $l->lokasi_kejadian }}</div>

                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-xs rounded px-2 py-1 bg-slate-100">{{ $l->status }}</span>
                            @if($l->foto_bukti)
                                <a class="text-xs text-sky-700" target="_blank" href="{{ asset('storage/'.$l->foto_bukti) }}">Lihat Foto</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
