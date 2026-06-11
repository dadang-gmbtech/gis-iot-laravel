@extends('layouts.admin')

@section('title', 'Dashboard GIS')

@push('css')
    <!-- CSS Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map { height: 75vh; width: 100%; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    </style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-map-marker-alt text-danger"></i> Peta Persebaran Alat Sensor IoT</h3>
            </div>
            <div class="card-body p-0">
                <!-- Container Peta -->
                <div id="map"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
    <!-- Script Leaflet -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inisialisasi Peta (Set koordinat awal peta ke tengah Indonesia)
        var map = L.map('map').setView([-2.5489, 118.0149], 5);

        // Tambahkan Tile Layer (Peta dasar dari OpenStreetMap)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Ambil data devices dari Controller Laravel
        var devices = @json($devices);

        // Looping data device untuk membuat Marker di peta
        devices.forEach(function(device) {
            var latestData = device.measurements.length > 0 ? device.measurements[0] : null;
            
            var popupContent = "<div class='text-center'><b>" + device.name + "</b></div><hr class='my-1'>";
            
            if (latestData) {
                popupContent += "pH Tanah: <b>" + latestData.ph_level + "</b><br>";
                popupContent += "Kelembapan: <b>" + latestData.moisture + "%</b><br>";
                if(latestData.temperature) popupContent += "Suhu: <b>" + latestData.temperature + " &deg;C</b><br>";
                popupContent += "Nitrogen (N): <b>" + latestData.nitrogen + " mg/kg</b><br>";
                popupContent += "Fosfor (P): <b>" + latestData.phosphorus + " mg/kg</b><br>";
                popupContent += "Kalium (K): <b>" + latestData.potassium + " mg/kg</b><br>";
                popupContent += "<small class='text-muted'>Update: " + new Date(latestData.created_at).toLocaleString() + "</small>";
            } else {
                popupContent += "<i>Belum ada data dari sensor.</i>";
            }

            L.marker([device.latitude, device.longitude])
             .addTo(map)
             .bindPopup(popupContent);
        });
    </script>
@endpush
