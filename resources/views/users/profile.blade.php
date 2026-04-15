@extends('layout.user')

@section('title', 'Edit Profil')

@push('styles')
<style>
    .profile-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 10px 40px rgba(0, 75, 153, 0.08);
        overflow: hidden;
    }
    .profile-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, #0077b3 100%);
        padding: 40px 30px 80px;
        position: relative;
        text-align: center;
    }
    .profile-avatar {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--secondary-color), #5ea31a);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: white;
        margin: 0 auto 12px;
        border: 4px solid rgba(255,255,255,0.3);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .profile-body {
        padding: 30px 40px 40px;
        margin-top: -10px;
        background: #fff;
    }
    .profile-label {
        font-weight: 600;
        color: var(--primary-color);
        font-size: 0.875rem;
        margin-bottom: 6px;
    }
    .profile-input {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 0.95rem;
        transition: all 0.3s;
        width: 100%;
    }
    .profile-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(0, 75, 153, 0.1);
        outline: none;
    }
    .profile-input[readonly] {
        background-color: #f8fafc;
        color: #94a3b8;
        cursor: not-allowed;
    }
    .btn-save {
        background: linear-gradient(135deg, var(--secondary-color), #5ea31a);
        border: none;
        border-radius: 10px;
        padding: 13px 30px;
        font-weight: 600;
        font-size: 1rem;
        color: white;
        box-shadow: 0 6px 15px rgba(120, 190, 32, 0.3);
        transition: all 0.3s ease;
    }
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(120, 190, 32, 0.4);
        color: white;
    }
    .section-divider {
        border: none;
        border-top: 2px dashed #f1f5f9;
        margin: 28px 0;
    }
    .info-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(0,33,71,0.05);
        border: 1px solid rgba(0,33,71,0.1);
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 0.82rem;
        color: var(--primary-color);
        font-weight: 500;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            @if(session('success'))
                <div class="alert d-flex align-items-center mb-4" role="alert"
                     style="border-radius:12px; border:none; background:#ecfdf5; color:#065f46; box-shadow:0 4px 6px rgba(0,0,0,0.02); padding:14px 18px;">
                    <i class="fas fa-check-circle fs-5 me-3"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            <div class="profile-card">
                <!-- Header -->
                <div class="profile-header">
                    @php
                        $nama = $user->nama_lengkap ?? $user->username;
                        $inisial = strtoupper(substr($nama, 0, 1));
                    @endphp
                    <div class="profile-avatar">{{ $inisial }}</div>
                    <h5 class="text-white fw-bold mb-1">{{ $nama }}</h5>
                    <span style="color: rgba(255,255,255,0.7); font-size:0.88rem;">{{ $user->email }}</span>
                    <div class="mt-3">
                        @if($user->role === 'admin')
                            <span class="badge" style="background: rgba(239,68,68,0.9); padding: 6px 14px; border-radius: 20px; font-size: 0.8rem;">Admin</span>
                        @elseif($user->role === 'pedagang')
                            <span class="badge" style="background: rgba(16,185,129,0.9); padding: 6px 14px; border-radius: 20px; font-size: 0.8rem;">Pedagang</span>
                        @else
                            <span class="badge" style="background: rgba(120, 190, 32, 0.9); padding: 6px 14px; border-radius: 20px; font-size: 0.8rem;">Pembeli</span>
                        @endif
                    </div>
                </div>

                <!-- Body -->
                <div class="profile-body">
                    <form action="{{ route('profile') }}" method="POST">
                        @csrf
                        @method('POST')

                        <h6 class="fw-bold mb-4" style="color:var(--primary-color); font-size: 1rem;">
                            <i class="fas fa-user-edit me-2" style="color:var(--secondary-color);"></i> Informasi Pribadi
                        </h6>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="profile-label">Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="profile-input @error('username') border-danger @enderror"
                                       value="{{ old('username', $user->username) }}"
                                       placeholder="Masukkan username" required>
                                @error('username')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="profile-label">Email</label>
                                <input type="email" class="profile-input" value="{{ $user->email }}" readonly>
                                <small class="text-muted d-block mt-1" style="font-size:0.78rem;">
                                    <i class="fas fa-lock me-1"></i> Email tidak dapat diubah
                                </small>
                            </div>
                            <div class="col-md-6">
                                <label class="profile-label">NIK <small class="text-muted fw-normal">(tidak bisa diubah)</small></label>
                                <input type="text" class="profile-input" value="{{ $user->nik ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="profile-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                                       class="profile-input @error('nama_lengkap') border-danger @enderror"
                                       placeholder="Masukkan nama lengkap" required>
                                @error('nama_lengkap')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="profile-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}"
                                       class="profile-input @error('no_telp') border-danger @enderror"
                                       placeholder="Cth: 081234567890" required>
                                @error('no_telp')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <hr class="section-divider">

                        <h6 class="fw-bold mb-4" style="color:var(--primary-color); font-size: 1rem;">
                            <i class="fas fa-map-marker-alt me-2" style="color:var(--secondary-color);"></i> Alamat Pengiriman
                        </h6>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="profile-label">Provinsi</label>
                                <select name="province_id" id="province" class="form-select profile-input" style="padding: 11px 16px;">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov->code }}"
                                            {{ (old('province_id', $user->province_id) == $prov->code) ? 'selected' : '' }}>
                                            {{ $prov->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="profile-label">Kota / Kabupaten</label>
                                <select name="regency_id" id="city" class="form-select profile-input" style="padding: 11px 16px;" disabled>
                                    <option value="">-- Pilih Kota --</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="profile-label">Kecamatan</label>
                                <select name="district_id" id="district" class="form-select profile-input" style="padding: 11px 16px;" disabled>
                                    <option value="">-- Pilih Kecamatan --</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="profile-label">Kelurahan / Desa</label>
                                <select name="village_id" id="village" class="form-select profile-input" style="padding: 11px 16px;" disabled>
                                    <option value="">-- Pilih Kelurahan --</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="profile-label">Alamat Lengkap</label>
                                <textarea name="alamat_lengkap" rows="3" class="profile-input"
                                          placeholder="Masukkan alamat lengkap Anda...">{{ old('alamat_lengkap', $user->alamat_lengkap) }}</textarea>
                            </div>
                        </div>

                        <hr class="section-divider">

                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="info-badge">
                                <i class="fas fa-calendar-alt" style="color:var(--secondary-color);"></i>
                                Bergabung sejak {{ $user->created_at->format('d M Y') }}
                            </div>
                            <button type="submit" class="btn btn-save">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const provinceSelect = document.getElementById('province');
    const citySelect     = document.getElementById('city');
    const districtSelect = document.getElementById('district');
    const villageSelect  = document.getElementById('village');

    // Saved values from DB
    const savedCity     = "{{ $user->regency_id }}";
    const savedDistrict = "{{ $user->district_id }}";
    const savedVillage  = "{{ $user->village_id }}";

    async function fetchData(url, selectEl, placeholder, selectedCode = null) {
        selectEl.innerHTML = `<option value="">Loading...</option>`;
        selectEl.disabled  = true;
        try {
            const res  = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            selectEl.innerHTML = `<option value="">${placeholder}</option>`;
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(item => {
                    const sel = (selectedCode && String(item.code) === String(selectedCode)) ? 'selected' : '';
                    selectEl.innerHTML += `<option value="${item.code}" ${sel}>${item.name}</option>`;
                });
                selectEl.disabled = false;
            }
        } catch (e) {
            selectEl.innerHTML = `<option value="">${placeholder}</option>`;
        }
    }

    provinceSelect.addEventListener('change', function () {
        citySelect.innerHTML     = '<option value="">-- Pilih Kota --</option>';
        districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
        villageSelect.innerHTML  = '<option value="">-- Pilih Kelurahan --</option>';
        citySelect.disabled = districtSelect.disabled = villageSelect.disabled = true;
        if (this.value) fetchData(`/api/cities/${this.value}`, citySelect, '-- Pilih Kota --');
    });

    citySelect.addEventListener('change', function () {
        districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
        villageSelect.innerHTML  = '<option value="">-- Pilih Kelurahan --</option>';
        districtSelect.disabled = villageSelect.disabled = true;
        if (this.value) fetchData(`/api/districts/${this.value}`, districtSelect, '-- Pilih Kecamatan --');
    });

    districtSelect.addEventListener('change', function () {
        villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
        villageSelect.disabled  = true;
        if (this.value) fetchData(`/api/villages/${this.value}`, villageSelect, '-- Pilih Kelurahan --');
    });

    // Auto-prefill from saved DB values
    const selectedProvince = provinceSelect.value;
    if (selectedProvince) {
        (async () => {
            await fetchData(`/api/cities/${selectedProvince}`, citySelect, '-- Pilih Kota --', savedCity);
            if (savedCity) {
                await fetchData(`/api/districts/${savedCity}`, districtSelect, '-- Pilih Kecamatan --', savedDistrict);
                if (savedDistrict) {
                    await fetchData(`/api/villages/${savedDistrict}`, villageSelect, '-- Pilih Kelurahan --', savedVillage);
                }
            }
        })();
    }
});
</script>
@endpush
