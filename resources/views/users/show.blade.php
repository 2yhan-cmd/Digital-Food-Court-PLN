@extends('layout.admin')

@section('title', 'Detail User')

@section('content')
<div class="page-header">
    <div class="page-header-left d-flex align-items-center">
        <div class="page-header-title">
            <h5 class="m-b-10">Profil User</h5>
        </div>
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Kelola User</a></li>
            <li class="breadcrumb-item">Detail User</li>
        </ul>
    </div>
</div>

<div class="main-content">
    <div class="row">
        <!-- Biodata User -->
        <div class="col-lg-6 col-xxl-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Informasi Pengguna</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if ($user->foto_profil)
                            <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto Profil" class="img-fluid rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->nama_lengkap ?? $user->username) }}&background=random" alt="Foto Profil Default" class="img-fluid rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                        @endif
                        <h5 class="mt-3">{{ $user->nama_lengkap ?? $user->username }}</h5>
                        <p class="text-muted mb-1">{{ $user->email }}</p>
                        <div>
                            @if($user->role === 'admin')
                                <span class="badge bg-danger">Admin</span>
                            @elseif($user->role === 'pedagang')
                                <span class="badge bg-success">Pedagang</span>
                            @else
                                <span class="badge bg-primary">User</span>
                            @endif
                        </div>
                    </div>
                    
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="text-muted">Username</span>
                            <strong>{{ $user->username }}</strong>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="text-muted">No. Handphone</span>
                            <strong>{{ $user->no_telp ?? '-' }}</strong>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="text-muted">NIK</span>
                            <strong>{{ $user->nik ?? '-' }}</strong>
                        </li>
                        <li class="list-group-item px-0">
                            <span class="text-muted d-block mb-1">Alamat</span>
                            <strong>{{ $user->alamat_lengkap ?? 'Belum ada alamat' }}</strong>
                            @if(isset($user->village_name))
                                <br><small class="text-muted">{{ $user->village_name }}, {{ $user->district_name }}, {{ $user->regency_name }}, {{ $user->province_name }}</small>
                            @endif
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="text-muted">Bergabung Pada</span>
                            <strong>{{ $user->created_at->format('d/m/Y H:i') }}</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Jika Pedagang, Tampilkan Toko -->
        @if ($user->isPedagang() && $user->toko)
        <div class="col-lg-6 col-xxl-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Informasi Toko</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3 mb-md-0">
                            @if ($user->toko->logo)
                                <img src="{{ asset('storage/' . $user->toko->logo) }}" alt="Logo Toko" class="img-fluid rounded" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 150px; height: 150px; margin: 0 auto;">
                                    <span class="text-muted">No Logo</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h4 class="mb-2">{{ $user->toko->nama_toko }}</h4>
                            <p class="text-muted mb-3">{{ $user->toko->deskripsi ?? 'Belum ada deskripsi.' }}</p>

                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="30%" class="px-0"><i class="feather-map-pin text-primary me-2"></i> Area</th>
                                    <td class="px-0">: {{ $user->toko->alamat ?? '-' }}
                                        @if(isset($user->toko->village_name))
                                            <br><small class="text-muted">{{ $user->toko->village_name }}, {{ $user->toko->district_name }}, {{ $user->toko->regency_name }}, {{ $user->toko->province_name }}</small>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="px-0"><i class="feather-clock text-primary me-2"></i> Jam Buka</th>
                                    <td class="px-0">: {{ $user->toko->jam_buka ? \Carbon\Carbon::parse($user->toko->jam_buka)->format('H:i') : '-' }} - {{ $user->toko->jam_tutup ? \Carbon\Carbon::parse($user->toko->jam_tutup)->format('H:i') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="px-0"><i class="feather-phone text-primary me-2"></i> Kontak Toko</th>
                                    <td class="px-0">: {{ $user->toko->no_whatsapp ?? $user->toko->no_telepon ?? '-' }}</td>
                                </tr>
                                @if($user->toko->latitude && $user->toko->longitude)
                                <tr>
                                    <th class="px-0"><i class="feather-map text-primary me-2"></i> Map</th>
                                    <td class="px-0 pt-2">
                                        <div id="map"></div>
                                    </td>
                                </tr>
                                @elseif($user->toko->maps_url)
                                <tr>
                                    <th class="px-0"><i class="feather-link text-primary me-2"></i> Map</th>
                                    <td class="px-0">: <a href="{{ $user->toko->maps_url }}" target="_blank" class="btn btn-sm btn-light p-1 text-primary">Buka Peta</a></td>
                                </tr>
                                @endif
                            </table>

                            @if ($user->toko->foto_qris)
                            <div class="mt-4 pt-3 border-top">
                                <h6 class="fw-bold mb-3"><i class="feather-credit-card text-primary me-2"></i> Metode Pembayaran (QRIS)</h6>
                                <img src="{{ asset('storage/' . $user->toko->foto_qris) }}" alt="QRIS" class="img-fluid rounded border shadow-sm" style="max-height: 220px;">
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @elseif ($user->isPedagang() && !$user->toko)
        <div class="col-lg-6 col-xxl-8">
            <div class="alert alert-warning">
                Pengguna ini adalah <strong>Pedagang</strong>, tetapi belum membuat profil tokonya.
            </div>
        </div>
        @endif
        
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
#map {
    width: 100%;
    height: 300px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    z-index: 1;
}
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    @if($user->toko && $user->toko->latitude && $user->toko->longitude)
        var map = L.map('map').setView([{{ $user->toko->latitude }}, {{ $user->toko->longitude }}], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        
        var marker = L.marker([{{ $user->toko->latitude }}, {{ $user->toko->longitude }}]).addTo(map)
            .bindPopup('<b>{{ $user->toko->nama_toko }}</b>').openPopup();
            
        // Timeout to resolve possible display issues when hidden/shown dynamically
        setTimeout(function() {
            map.invalidateSize();
        }, 1000);
    @endif
});
</script>
@endpush
@endsection
