@extends('layouts.admin')

@section('title', 'Edit Perangkat IoT')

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
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Form Edit Perangkat</h3>
            </div>
            
            <form action="{{ route('devices.update', $device->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="name">Nama Perangkat</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Masukkan nama perangkat" value="{{ old('name', $device->name) }}" required>
                            @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror" id="status" required>
                                <option value="active" {{ old('status', $device->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status', $device->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                            @error('status') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="latitude">Latitude</label>
                            <input type="text" name="latitude" class="form-control @error('latitude') is-invalid @enderror" id="latitude" placeholder="Contoh: -6.200000" value="{{ old('latitude', $device->latitude) }}" required>
                            @error('latitude') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="longitude">Longitude</label>
                            <input type="text" name="longitude" class="form-control @error('longitude') is-invalid @enderror" id="longitude" placeholder="Contoh: 106.816666" value="{{ old('longitude', $device->longitude) }}" required>
                            @error('longitude') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-7">
                        <label>Pilih Lokasi di Peta</label>
                        <p class="text-muted text-sm mb-1">Klik pada peta untuk memindahkan titik koordinat, atau masukkan koordinat secara manual di kolom sebelah kiri.</p>
                        <div id="map-form"></div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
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
        var initLat = {{ old('latitude', $device->latitude) }};
        var initLng = {{ old('longitude', $device->longitude) }};
        
        var map = L.map('map-form').setView([initLat, initLng], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var marker = L.marker([initLat, initLng]).addTo(map);

        // Click on map to add/move marker and update inputs
        map.on('click', function(e) {
            var lat = e.latlng.lat.toFixed(6);
            var lng = e.latlng.lng.toFixed(6);

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            marker.setLatLng(e.latlng);
        });

        // Event listener for manual input
        function updateMapFromInput() {
            var lat = parseFloat(document.getElementById('latitude').value);
            var lng = parseFloat(document.getElementById('longitude').value);

            if (!isNaN(lat) && !isNaN(lng)) {
                var newLatLng = new L.LatLng(lat, lng);
                map.setView(newLatLng);
                marker.setLatLng(newLatLng);
            }
        }

        document.getElementById('latitude').addEventListener('input', updateMapFromInput);
        document.getElementById('longitude').addEventListener('input', updateMapFromInput);
    </script>
@endpush
