<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $title ?? 'Lapor Warga' }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100">
  <div class="min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-sky-800 text-white hidden md:flex flex-col">
      <div class="px-6 py-5 font-bold text-lg border-b border-white/10">
        LAPOR WARGA
      </div>

      <nav class="p-3 space-y-2 text-sm">
        <a href="{{ route('dashboard') }}"
           class="block rounded-lg px-4 py-2 {{ request()->routeIs('dashboard') ? 'bg-white/15' : 'hover:bg-white/10' }}">
          Beranda
        </a>

        <a href="{{ route('laporan.create','kebakaran') }}"
           class="block rounded-lg px-4 py-2 {{ request()->is('laporan/*') ? 'bg-white/15' : 'hover:bg-white/10' }}">
          Buat Laporan
        </a>

        <a href="{{ route('laporan.index') }}"
           class="block rounded-lg px-4 py-2 {{ request()->routeIs('laporan.index') ? 'bg-white/15' : 'hover:bg-white/10' }}">
          Riwayat
        </a>

        <a href="{{ route('notifikasi.index') }}"
           class="block rounded-lg px-4 py-2 {{ request()->routeIs('notifikasi.index') ? 'bg-white/15' : 'hover:bg-white/10' }}">
          Notifikasi
        </a>
      </nav>

      <div class="mt-auto p-3 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="w-full rounded-lg bg-white/10 hover:bg-white/15 px-4 py-2 text-sm">
            Keluar
          </button>
        </form>
      </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1">
      {{-- Topbar --}}
      <header class="bg-white border-b">
        <div class="mx-auto max-w-7xl px-6 py-4 flex items-center justify-between">
          <div class="font-semibold text-slate-800">{{ $header ?? 'Lapor Warga' }}</div>
          <div class="text-sm text-slate-600">
            {{ auth()->user()->name ?? '' }}
          </div>
        </div>
      </header>

      {{-- Content --}}
      <main class="mx-auto max-w-7xl px-6 py-6">
        @if (session('success'))
          <div class="mb-4 rounded bg-emerald-50 text-emerald-700 px-4 py-3 text-sm">
            {{ session('success') }}
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>
</body>
</html>
