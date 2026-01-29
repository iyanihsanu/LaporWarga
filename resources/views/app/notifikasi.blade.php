@extends('app.layout', [
  'header' => 'Notifikasi',
  'title' => 'Notifikasi'
])

@section('content')
    @if ($items->isEmpty())
        <div class="text-center text-slate-600 font-semibold mt-10">
            BELUM ADA NOTIFIKASI SAAT INI
        </div>
    @else
        <div class="space-y-3">
            @foreach ($items as $n)
                <div class="rounded-xl border p-4">
                    <div class="text-sm font-semibold">{{ $n->data['title'] ?? 'Notifikasi' }}</div>
                    <div class="text-xs text-slate-500">{{ $n->created_at->diffForHumans() }}</div>
                    <div class="text-sm mt-2">{{ $n->data['message'] ?? '' }}</div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
