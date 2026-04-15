@extends('layout.app')

@section('title', 'Buat Toko')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header fw-bold">Buat Toko Baru</div>

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('toko.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Nama Toko --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Toko</label>
                            <input type="text" name="nama_toko" class="form-control"
                                   value="{{ old('nama_toko') }}" required>
                        </div>

                        {{-- Jam Buka & Tutup --}}
                        <div class="mb-3">
                            <label class="form-label">Jam Buka</label>
                            <input type="time" class="form-control" name="jam_buka" value="{{ old('jam_buka') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jam Tutup</label>
                            <input type="time" class="form-control" name="jam_tutup" value="{{ old('jam_tutup') }}">
                        </div>

                        {{-- Alamat & Wilayah --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Provinsi</label>
                                <select id="province" name="province_id" class="form-select @error('province_id') is-invalid @enderror">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province->code }}" {{ old('province_id') == $province->code ? 'selected' : '' }}>
                                            {{ $province->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('province_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kota/Kabupaten</label>
                                <select id="regency" name="regency_id" class="form-select @error('regency_id') is-invalid @enderror">
                                    <option value="">Pilih Kota/Kabupaten</option>
                                </select>
                                @error('regency_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kecamatan</label>
                                <select id="district" name="district_id" class="form-select @error('district_id') is-invalid @enderror">
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                                @error('district_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kelurahan/Desa</label>
                                <select id="village" name="village_id" class="form-select @error('village_id') is-invalid @enderror">
                                    <option value="">Pilih Kelurahan/Desa</option>
                                </select>
                                @error('village_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap (Jalan, No. Rumah, dsb)</label>
                            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                       rows="2" placeholder="Contoh: Jl. Margonda Raya No. 45">{{ old('alamat') }}</textarea>
                            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Map Picker --}}
                        <div class="mb-3">
                            <label class="form-label d-block">Pilih Lokasi di Peta</label>
                            <small class="text-muted">Geser penanda (marker) ke lokasi toko Anda.</small>
                            <div id="map"></div>
                            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                            @error('latitude')<div class="text-danger small mt-1">Koordinat lokasi wajib diisi melalui peta.</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Link Google Maps (Otomatis dari koordinat atau masukkan manual)</label>
                            <input type="url" name="maps_url" id="maps_url"
                                   class="form-control @error('maps_url') is-invalid @enderror"
                                   value="{{ old('maps_url') }}" placeholder="https://maps.google.com/...">
                            @error('maps_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Toko</label>
                            <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi') }}</textarea>
                            <small class="text-muted">Deskripsi ini juga akan tampil sebagai "Tentang Kami" di profil toko.</small>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size:0.78rem; letter-spacing:.05em;">Kontak Toko</h6>

                        {{-- WhatsApp --}}
                        <div class="mb-3">
                            <label class="form-label">No. WhatsApp <small class="text-muted fw-normal">(opsional)</small></label>
                            <div class="input-group">
                                <span class="input-group-text">📱</span>
                                <input type="text" name="no_whatsapp" class="form-control"
                                       value="{{ old('no_whatsapp') }}"
                                       placeholder="Contoh: 08123456789">
                            </div>
                            <small class="text-muted">Nomor tanpa tanda + atau spasi</small>
                        </div>

                        {{-- Telepon --}}
                        <div class="mb-3">
                            <label class="form-label">No. Telepon <small class="text-muted fw-normal">(opsional)</small></label>
                            <div class="input-group">
                                <span class="input-group-text">📞</span>
                                <input type="text" name="no_telepon" class="form-control"
                                       value="{{ old('no_telepon') }}"
                                       placeholder="Contoh: 02112345678">
                            </div>
                        </div>

                        {{-- Instagram --}}
                        <div class="mb-3">
                            <label class="form-label">Instagram <small class="text-muted fw-normal">(opsional)</small></label>
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text" name="instagram" class="form-control"
                                       value="{{ old('instagram') }}"
                                       placeholder="username (tanpa @)">
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size:0.78rem; letter-spacing:.05em;">Pembayaran</h6>

                        {{-- Foto QRIS --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Foto QRIS <small class="text-muted fw-normal">(opsional)</small>
                            </label>
                            <input type="file" name="foto_qris"
                                   class="form-control @error('foto_qris') is-invalid @enderror"
                                   accept="image/jpg,image/jpeg,image/png">
                            @error('foto_qris')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted">Format JPG/PNG, maksimal 2MB. Pastikan kode QR terlihat jelas.</small>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size:0.78rem; letter-spacing:.05em;">Tampilan Toko</h6>

                        {{-- Logo --}}
                        <div class="mb-3">
                            <label class="form-label">Logo Toko</label>
                            <input type="file" name="logo" class="form-control">
                            <small class="text-muted">Format JPG/PNG, maksimal 2MB</small>
                        </div>

                        {{-- Background Toko --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Background Toko <small class="text-muted fw-normal">(opsional)</small>
                            </label>
                            <input type="file" name="background_toko"
                                   class="form-control @error('background_toko') is-invalid @enderror"
                                   accept="image/jpg,image/jpeg,image/png">
                            @error('background_toko')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted">Format JPG/PNG, maksimal 4MB. Disarankan lebar minimal 1200px.</small>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Simpan Toko</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { height: 350px; border-radius: 12px; margin-top: 10px; border: 1px solid #ddd; z-index: 1; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
$(function() {
    // --------------------------------------------------------------------------
    // REGION DROPDOWNS (AJAX)
    // --------------------------------------------------------------------------
    let autoFillTargets = { regency: null, district: null, village: null };

    function loadOptions(url, targetId, placeholder, currentVal) {
        if (!url.endsWith('/')) {
            const target = $(`#${targetId}`);
            target.html(`<option value="">Loading...</option>`);
            
            $.get(url, function(data) {
                target.html(`<option value="">Pilih ${placeholder}</option>`);
                $.each(data, function(index, item) {
                    let selected = (item.code == currentVal) ? 'selected' : '';
                    target.append(`<option value="${item.code}" ${selected}>${item.name}</option>`);
                });
                
                if (currentVal) {
                    target.trigger('change');
                }
            });
        }
    }

    $('#province').on('change', function() {
        const provinceCode = $(this).val();
        $('#regency').html('<option value="">Pilih Kota/Kabupaten</option>');
        $('#district').html('<option value="">Pilih Kecamatan</option>');
        $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
        if (provinceCode) {
            let nextVal = autoFillTargets.regency || '{{ old("regency_id") }}';
            autoFillTargets.regency = null;
            loadOptions(`/api/cities/${provinceCode}`, 'regency', 'Kota/Kabupaten', nextVal);
        }
    });

    $('#regency').on('change', function() {
        const cityCode = $(this).val();
        $('#district').html('<option value="">Pilih Kecamatan</option>');
        $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
        if (cityCode) {
            let nextVal = autoFillTargets.district || '{{ old("district_id") }}';
            autoFillTargets.district = null;
            loadOptions(`/api/districts/${cityCode}`, 'district', 'Kecamatan', nextVal);
        }
    });

    $('#district').on('change', function() {
        const districtCode = $(this).val();
        $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
        if (districtCode) {
            let nextVal = autoFillTargets.village || '{{ old("village_id") }}';
            autoFillTargets.village = null;
            loadOptions(`/api/villages/${districtCode}`, 'village', 'Kelurahan/Desa', nextVal);
        }
    });

    // --------------------------------------------------------------------------
    // LEAFLET MAP PICKER
    // --------------------------------------------------------------------------
    const defaultLat = {{ old('latitude', -6.200000) }};
    const defaultLng = {{ old('longitude', 106.816666) }};
    
    const map = L.map('map').setView([defaultLat, defaultLng], 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

    function updateCoordinates(lat, lng) {
        $('#latitude').val(lat.toFixed(8));
        $('#longitude').val(lng.toFixed(8));
        $('#maps_url').val(`https://www.google.com/maps?q=${lat.toFixed(8)},${lng.toFixed(8)}`);
        
        // Auto-fill Indoregion
        $.get(`/api/reverse-geocode?lat=${lat}&lng=${lng}`, function(data) {
            if (data.province) {
                autoFillTargets.regency = data.regency;
                autoFillTargets.district = data.district;
                autoFillTargets.village = data.village;
                $('#province').val(data.province).trigger('change');
            }
        });
    }

    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        updateCoordinates(position.lat, position.lng);
    });

    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateCoordinates(e.latlng.lat, e.latlng.lng);
    });

    setTimeout(() => { map.invalidateSize(); }, 500);
});
</script>
@endpush
