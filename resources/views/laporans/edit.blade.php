@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight">Edit Laporan</h2>
        <p class="mt-2 text-lg text-gray-600">
            Perbarui informasi laporan yang telah Anda kirim sebelumnya.
        </p>
    </div>

    <form action="{{ route('laporans.update', $laporan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Left Column: Location & Map -->
            <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-xl overflow-hidden border border-white/50 flex flex-col h-fit">
                <div class="p-6 bg-blue-50/50 border-b border-blue-100/50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-blue-900 flex items-center">
                        <svg class="h-5 w-5 mr-2 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Lokasi Kejadian
                    </h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <!-- Map Container -->
                    <div class="relative rounded-xl overflow-hidden border-2 border-gray-200 shadow-inner group">
                        <div id="map" style="height: 400px; width: 100%; z-index: 1;"></div>
                        
                        <!-- Floating Button -->
                        <div class="absolute bottom-4 right-4 z-[400]">
                            <button type="button" onclick="getLocation()" class="flex items-center px-4 py-2 bg-white text-blue-700 text-sm font-bold rounded-lg shadow-lg hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                                <svg class="-ml-1 mr-2 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                </svg>
                                Lokasi Saya
                            </button>
                        </div>
                    </div>

                    <!-- Hidden Inputs -->
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $laporan->latitude) }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $laporan->longitude) }}">

                    <!-- Address Input -->
                    <div>
                        <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-1">
                            Alamat Detil
                        </label>
                        <textarea name="lokasi" id="lokasi" rows="3" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-lg" placeholder="Geser pin di peta atau masukkan alamat lengkap...">{{ old('lokasi', $laporan->lokasi) }}</textarea>
                        @error('lokasi')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Right Column: Report Details -->
            <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-xl overflow-hidden border border-white/50 flex flex-col">
                <div class="p-6 bg-gray-50/50 border-b border-gray-100/50">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="h-5 w-5 mr-2 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        Detail Laporan
                    </h3>
                </div>

                <div class="p-6 space-y-6 flex-1">
                    <!-- Kategori -->
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori Laporan</label>
                        <select id="kategori" name="kategori" class="block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors">
                            <option value="Infrastruktur" {{ $laporan->kategori == 'Infrastruktur' ? 'selected' : '' }}>Infrastruktur</option>
                            <option value="Kebersihan" {{ $laporan->kategori == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                            <option value="Keamanan" {{ $laporan->kategori == 'Keamanan' ? 'selected' : '' }}>Keamanan</option>
                            <option value="Kebakaran" {{ $laporan->kategori == 'Kebakaran' ? 'selected' : '' }}>Kebakaran</option>
                            <option value="Medis" {{ $laporan->kategori == 'Medis' ? 'selected' : '' }}>Medis</option>
                            <option value="Lainnya" {{ $laporan->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('kategori')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>



                    <!-- Tanggal -->
                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Kejadian
                        </label>
                        <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $laporan->tanggal) }}" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-lg px-3 py-2.5">
                        @error('tanggal')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">
                            Deskripsi Lengkap
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="5" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border border-gray-300 rounded-lg">{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Foto (Edit) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Bukti Foto (Opsional)
                        </label>
                        @if($laporan->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Laporan" class="h-32 w-auto object-cover rounded-md border border-gray-300">
                                <p class="text-xs text-gray-500 mt-1">Foto saat ini</p>
                            </div>
                        @endif
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="foto" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                        <span>Ganti foto</span>
                                        <input id="foto" name="foto" type="file" class="sr-only">
                                    </label>
                                    <p class="pl-1">atau drag & drop</p>
                                </div>
                                <p class="text-xs text-gray-500">
                                    PNG, JPG, GIF up to 2MB
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer / Submit -->
                <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100/50 flex justify-end items-center space-x-4">
                    <a href="{{ route('laporans.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Batal</a>
                    <button type="submit" class="inline-flex justify-center items-center py-3 px-6 border border-transparent shadow-lg shadow-blue-900/40 text-base font-bold rounded-lg text-white bg-gradient-to-r from-blue-800 to-blue-900 hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-900 transition-all duration-200 transform hover:-translate-y-1 hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    #map { z-index: 1; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    let map, marker;

    function initMap() {
        // Initials (Saved or Default Jakarta)
        const savedLat = "{{ $laporan->latitude }}";
        const savedLng = "{{ $laporan->longitude }}";
        
        const defaultPos = (savedLat && savedLng) 
            ? [savedLat, savedLng] 
            : [-6.2088, 106.8456];
        
        map = L.map('map').setView(defaultPos, 15);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        marker = L.marker(defaultPos, {draggable: true}).addTo(map);

        map.on('click', function(e) {
            placeMarker([e.latlng.lat, e.latlng.lng]);
        });

        marker.on('dragend', function(e) {
            const position = marker.getLatLng();
            placeMarker([position.lat, position.lng]);
        });
    }

    function placeMarker(latLng) {
        marker.setLatLng(latLng);
        map.panTo(latLng);
        updateInputs(latLng[0], latLng[1]);
        geocodePosition(latLng[0], latLng[1]);
    }

    function updateInputs(lat, lng) {
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
    }

    function geocodePosition(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(response => response.json())
            .then(data => {
                if (data && data.display_name) {
                    document.getElementById('lokasi').value = data.display_name;
                }
            })
            .catch(error => console.error('Error geocoding:', error));
    }

    function getLocation() {
        if (!navigator.geolocation) {
            alert("Geolocation is not supported by your browser.");
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                placeMarker([lat, lng]);
            },
            () => {
                alert("Unable to retrieve your location.");
            }
        );
    }

    document.addEventListener('DOMContentLoaded', initMap);
</script>
@endpush
