@extends('layouts.app')

@section('content')
<div class="space-y-6">
    
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
            <p class="mt-1 text-sm text-gray-500">Selamat datang kembali, {{ auth()->user()->name }}!</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('laporans.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent rounded-lg shadow-lg shadow-blue-900/30 text-sm font-semibold text-white bg-gradient-to-r from-blue-800 to-blue-600 hover:from-blue-900 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 transform hover:-translate-y-0.5">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Buat Laporan Baru
            </a>
        </div>
    </div>

   
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
       
        <div class="bg-white/80 backdrop-blur-sm overflow-hidden shadow-lg rounded-xl border-l-4 border-blue-500 transition-transform duration-200 hover:-translate-y-1">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-semibold text-gray-500 truncate uppercase tracking-wider">Total Laporan</dt>
                <dd class="mt-1 text-3xl font-bold text-gray-900">{{ $total }}</dd>
            </div>
        </div>

        
        <div class="bg-white/80 backdrop-blur-sm overflow-hidden shadow-lg rounded-xl border-l-4 border-gray-500 transition-transform duration-200 hover:-translate-y-1">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-semibold text-gray-500 truncate uppercase tracking-wider">Menunggu</dt>
                <dd class="mt-1 text-3xl font-bold text-gray-700">{{ $dikirim }}</dd>
            </div>
        </div>

        
        <div class="bg-white/80 backdrop-blur-sm overflow-hidden shadow-lg rounded-xl border-l-4 border-yellow-500 transition-transform duration-200 hover:-translate-y-1">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-semibold text-gray-500 truncate uppercase tracking-wider">Sedang Diproses</dt>
                <dd class="mt-1 text-3xl font-bold text-yellow-600">{{ $diproses }}</dd>
            </div>
        </div>

        
        <div class="bg-white/80 backdrop-blur-sm overflow-hidden shadow-lg rounded-xl border-l-4 border-green-500 transition-transform duration-200 hover:-translate-y-1">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-semibold text-gray-500 truncate uppercase tracking-wider">Selesai</dt>
                <dd class="mt-1 text-3xl font-bold text-green-600">{{ $selesai }}</dd>
            </div>
        </div>
    </div>

    
    <div class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">
                Laporan Terbaru
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($latest as $laporan)
                        <tr>
                            <td class="px-6 py-4 white-space-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    @if($laporan->kategori == 'Kebakaran') bg-red-100 text-red-800
                                    @elseif($laporan->kategori == 'Medis') bg-blue-100 text-blue-800
                                    @elseif($laporan->kategori == 'Keamanan') bg-gray-100 text-gray-800
                                    @else bg-purple-100 text-purple-800
                                    @endif">
                                    {{ $laporan->kategori }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $laporan->lokasi }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ \Carbon\Carbon::parse($laporan->tanggal)->format('d M Y') }}</td>
                            <td class="px-6 py-4 white-space-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($laporan->status == 'Dikirim') bg-gray-100 text-gray-800
                                    @elseif($laporan->status == 'Diproses') bg-yellow-100 text-yellow-800
                                    @else bg-green-100 text-green-800
                                    @endif">
                                    {{ $laporan->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">
                                Belum ada laporan terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
