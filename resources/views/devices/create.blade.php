@extends('layouts.admin')

@section('title', 'Tambah Perangkat IoT')

@push('css')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map-form { height: 400px; width: 100%; border-radius: 5px; border: 1px solid #ced4da; }
    </style>
@endpush

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Perangkat</h3>
            </div>
            
            <form action="{{ route('devices.store') }}" method="POST">
                @csrf
                <div class="card-body row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="name">Nama Perangkat</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Masukkan nama perangkat" value="{{ old('name') }}" required>
                            @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror" id="status" required>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                            @error('status') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="latitude">Latitude</label>
                            <input type="text" name="latitude" class="form-control @error('latitude') is-invalid @enderror" id="latitude" placeholder="Contoh: -6.200000" value="{{ old('latitude') }}" required>
                            @error('latitude') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="longitude">Longitude</label>
                            <input type="text" name="longitude" class="form-control @error('longitude') is-invalid @enderror" id="longitude" placeholder="Contoh: 106.816666" value="{{ old('longitude') }}" required>
                            @error('longitude') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-7">
                        <label>Pilih Lokasi di Peta</label>
                        <p class="text-muted text-sm mb-1">Klik pada peta untuk menempatkan titik koordinat, atau masukkan koordinat secara manual di kolom sebelah kiri.</p>
                        <div id="map-form"></div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('devices.index') }}" class="btn btn-default float-right">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Set initial coordinate (center of Indonesia)
        var initLat = {{ old('latitude', '-2.5489') }};
        var initLng = {{ old('longitude', '118.0149') }};
        var initZoom = {{ old('latitude') ? '10' : '5' }};

        var map = L.map('map-form').setView([initLat, initLng], initZoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var marker;

        // If old data exists, add marker
        @if(old('latitude') && old('longitude'))
            marker = L.marker([initLat, initLng]).addTo(map);
        @endif

        // Click on map to add/move marker and update inputs
        map.on('click', function(e) {
            var lat = e.latlng.lat.toFixed(6);
            var lng = e.latlng.lng.toFixed(6);

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng).addTo(map);
            }
        });

        // Event listener for manual input
        function updateMapFromInput() {
            var lat = parseFloat(document.getElementById('latitude').value);
            var lng = parseFloat(document.getElementById('longitude').value);

            if (!isNaN(lat) && !isNaN(lng)) {
                var newLatLng = new L.LatLng(lat, lng);
                map.setView(newLatLng, 10);
                
                if (marker) {
                    marker.setLatLng(newLatLng);
                } else {
                    marker = L.marker(newLatLng).addTo(map);
                }
            }
        }

        document.getElementById('latitude').addEventListener('input', updateMapFromInput);
        document.getElementById('longitude').addEventListener('input', updateMapFromInput);
    </script>
@endpush
