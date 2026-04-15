@extends('layout.user')

@section('title', 'Checkout')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h4 class="fw-bold">Checkout</h4>
        <small>
            <a href="{{ route('keranjang.index') }}" class="text-decoration-none text-muted">← Kembali ke Keranjang</a>
        </small>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('keranjang.prosesCheckout') }}" method="POST">
    @csrf

    {{-- Hidden: kirim ids keranjang --}}
    <input type="hidden" name="keranjang_ids" value="{{ $keranjangs->pluck('id')->implode(',') }}">

    <div class="row g-4">

        <div class="col-md-7">

            {{-- Ringkasan Pesanan --}}
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius:16px;">
                <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                @foreach($keranjangs as $item)
                <div class="d-flex align-items-center gap-3 mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                    @if($item->produk->gambar)
                        <img src="{{ asset('storage/' . $item->produk->gambar) }}"
                             width="60" height="60"
                             style="object-fit:cover; border-radius:8px; flex-shrink:0;"
                             alt="{{ $item->produk->nama }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light"
                             style="width:60px; height:60px; border-radius:8px; flex-shrink:0;">🛍️</div>
                    @endif
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $item->produk->nama }}</div>
                        <small class="text-muted">{{ $item->produk->toko->nama_toko ?? '-' }} · {{ $item->qty }}x</small>
                    </div>
                    <div class="fw-semibold">
                        Rp {{ number_format($item->produk->harga * $item->qty, 0, ',', '.') }}
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Form Alamat --}}
            <div class="card border-0 shadow-sm p-4" style="border-radius:16px;">
                <h5 class="fw-bold mb-3">📍 Alamat Pengiriman</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Penerima</label>
                    <input type="text" name="nama_penerima"
                           class="form-control @error('nama_penerima') is-invalid @enderror"
                           value="{{ old('nama_penerima', Auth::user()->nama_lengkap) }}"
                           placeholder="Nama lengkap penerima" required>
                    @error('nama_penerima')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">No. Telepon</label>
                    <input type="text" name="no_telp"
                           class="form-control @error('no_telp') is-invalid @enderror"
                           value="{{ old('no_telp', Auth::user()->no_telp) }}"
                           placeholder="08xxxxxxxxxx" required>
                    @error('no_telp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Provinsi --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Provinsi</label>
                    <select name="province_code" id="province"
                            class="form-select @error('province_code') is-invalid @enderror" required>
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov->code }}"
                                    {{ old('province_code', Auth::user()->province_id) == $prov->code ? 'selected' : '' }}>
                                {{ $prov->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('province_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Kota --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kota / Kabupaten</label>
                    <select name="city_code" id="city"
                            class="form-select @error('city_code') is-invalid @enderror"
                            required {{ $cities->isEmpty() ? 'disabled' : '' }}>
                        <option value="">-- Pilih Kota --</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->code }}"
                                    {{ old('city_code', Auth::user()->regency_id) == $city->code ? 'selected' : '' }}>
                                {{ $city->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('city_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Kecamatan --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kecamatan</label>
                    <select name="district_code" id="district"
                            class="form-select @error('district_code') is-invalid @enderror"
                            required {{ $districts->isEmpty() ? 'disabled' : '' }}>
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach($districts as $district)
                            <option value="{{ $district->code }}"
                                    {{ old('district_code', Auth::user()->district_id) == $district->code ? 'selected' : '' }}>
                                {{ $district->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('district_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Kelurahan --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kelurahan / Desa</label>
                    <select name="village_code" id="village"
                            class="form-select @error('village_code') is-invalid @enderror"
                            required {{ $villages->isEmpty() ? 'disabled' : '' }}>
                        <option value="">-- Pilih Kelurahan --</option>
                        @foreach($villages as $village)
                            <option value="{{ $village->code }}"
                                    {{ old('village_code', Auth::user()->village_id) == $village->code ? 'selected' : '' }}>
                                {{ $village->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('village_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                    <textarea name="alamat_lengkap" rows="3"
                              class="form-control @error('alamat_lengkap') is-invalid @enderror"
                              placeholder="Nama jalan, nomor rumah, RT/RW, dll"
                              required>{{ old('alamat_lengkap', Auth::user()->alamat_lengkap) }}</textarea>
                    @error('alamat_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Kanan: Total & Bayar --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4" style="border-radius:16px; position:sticky; top:20px;">
                <h5 class="fw-bold mb-3">Total Pembayaran</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal ({{ $keranjangs->count() }} produk)</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5">Total</span>
                    <span class="fw-bold fs-5 text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <div class="p-3 rounded-3 mb-4" style="background:#fffbeb; border-left:4px solid #f59e0b;">
                    <div class="fw-semibold mb-1" style="color:#b45309;">💳 Pembayaran QRIS</div>
                    <small class="text-muted">Setelah checkout, kamu akan diarahkan ke halaman pembayaran QRIS toko.</small>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold py-2"
                        style="font-size:1rem;">
                    Lanjut ke Pembayaran →
                </button>

                <a href="{{ route('keranjang.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                    ← Kembali
                </a>
            </div>
        </div>

    </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const provinceSelect = document.getElementById('province');
    const citySelect     = document.getElementById('city');
    const districtSelect = document.getElementById('district');
    const villageSelect  = document.getElementById('village');

    async function fetchData(url, selectEl, placeholder, selectedCode = null) {
        selectEl.innerHTML = `<option value="">Loading...</option>`;
        selectEl.disabled  = true;

        try {
            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });

            if (!res.ok) {
                selectEl.innerHTML = `<option value="">${placeholder}</option>`;
                return;
            }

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

    @if(old('province_code'))
    (async () => {
        await fetchData(`/api/cities/{{ old('province_code') }}`, citySelect, '-- Pilih Kota --', '{{ old('city_code') }}');
        @if(old('city_code'))
        await fetchData(`/api/districts/{{ old('city_code') }}`, districtSelect, '-- Pilih Kecamatan --', '{{ old('district_code') }}');
            @if(old('district_code'))
            await fetchData(`/api/villages/{{ old('district_code') }}`, villageSelect, '-- Pilih Kelurahan --', '{{ old('village_code') }}');
            @endif
        @endif
    })();
    @endif
});
</script>
@endpush