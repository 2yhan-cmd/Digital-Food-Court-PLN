@extends('layout.app')

@section('title', 'Setting Toko')

@section('content')
<div class="container">
    <h3 class="mb-4">Setting Toko</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <strong>Nama Toko:</strong><br>
                {{ $toko->nama_toko ?? '-' }}
            </div>

            <div class="mb-3">
                <strong>Jam Operasional:</strong><br>
                @if($toko->jam_buka && $toko->jam_tutup)
                    {{ \Carbon\Carbon::parse($toko->jam_buka)->format('H:i') }} - {{ \Carbon\Carbon::parse($toko->jam_tutup)->format('H:i') }}
                @else
                    -
                @endif
            </div>

            <div class="mb-3">
                <strong>Alamat:</strong><br>
                @if(!empty($toko->alamat))
                    {{ $toko->alamat }}<br>
                    <small class="text-muted">
                        {{ $toko->village_name ? $toko->village_name . ', ' : '' }}
                        {{ $toko->district_name ? $toko->district_name . ', ' : '' }}
                        {{ $toko->regency_name ? $toko->regency_name . ', ' : '' }}
                        {{ $toko->province_name ?? '' }}
                    </small>
                @else
                    -
                @endif
            </div>

            <div class="mb-3">
                <strong>Lokasi di Peta:</strong><br>
                @if($toko->latitude && $toko->longitude)
                    <div id="map" style="height: 250px; border-radius: 12px; margin-top: 10px; border: 1px solid #ddd; z-index: 1;"></div>
                    <div class="mt-2">
                        <a href="{{ $toko->maps_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            🗺️ Lihat di Google Maps
                        </a>
                    </div>
                @elseif(!empty($toko->maps_url))
                    <a href="{{ $toko->maps_url }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                        🗺️ Lihat di Google Maps
                    </a>
                @else
                    <span class="text-muted italic">Belum ada data lokasi</span>
                @endif
            </div>

            <div class="mb-3">
                <strong>Deskripsi:</strong><br>
                {{ $toko->deskripsi ?? '-' }}
            </div>

            <hr>
            <h6 class="fw-bold mb-3">Kontak Toko</h6>

            <div class="mb-2"><strong>WhatsApp:</strong> {{ $toko->no_whatsapp ?? '-' }}</div>
            <div class="mb-2"><strong>Telepon:</strong> {{ $toko->no_telepon ?? '-' }}</div>
            <div class="mb-3"><strong>Instagram:</strong> {{ $toko->instagram ?? '-' }}</div>

            <hr>

            <div class="mb-3">
                <strong>Logo:</strong><br>
                @if($toko->logo)
                    <img src="{{ asset('storage/' . $toko->logo) }}" width="100" class="mt-2 rounded shadow-sm">
                @else
                    <span class="text-muted">Tidak ada logo</span>
                @endif
            </div>

            <a href="{{ route('toko.edit') }}" class="btn btn-warning mt-3">Edit Toko</a>

        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { background: #f8f9fa; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if($toko->latitude && $toko->longitude)
            var map = L.map('map').setView([{{ $toko->latitude }}, {{ $toko->longitude }}], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);
            L.marker([{{ $toko->latitude }}, {{ $toko->longitude }}]).addTo(map)
                .bindPopup('{{ $toko->nama_toko }}')
                .openPopup();
        @endif
    });
</script>
@endpush
