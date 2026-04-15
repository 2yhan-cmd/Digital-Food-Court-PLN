@extends('layout.user')

@section('title', $toko->nama_toko)

@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <nav class="mb-4">
        <small>
            <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a>
            <span class="text-muted mx-1">/</span>
            <span class="text-dark fw-semibold">{{ $toko->nama_toko }}</span>
        </small>
    </nav>

    {{-- Header Toko --}}
    @php
        $isOpen = false;
        if (!empty($toko->jam_buka) && !empty($toko->jam_tutup)) {
            $now    = \Carbon\Carbon::now('Asia/Jakarta');
            $buka   = \Carbon\Carbon::createFromTimeString($toko->jam_buka,  'Asia/Jakarta');
            $tutup  = \Carbon\Carbon::createFromTimeString($toko->jam_tutup, 'Asia/Jakarta');
            $isOpen = $now->between($buka, $tutup);
        }
    @endphp

    <div class="card border-0 shadow-sm mb-4" style="border-radius:16px; overflow:hidden;">

        {{-- Banner --}}
        @if(!empty($toko->background_toko))
            <div style="height:160px; background:url('{{ asset('storage/' . $toko->background_toko) }}') center/cover no-repeat;"></div>
        @else
            <div style="height:160px; background:linear-gradient(135deg, var(--primary-color), #0077b3);"></div>
        @endif

        <div class="px-4 pb-0">
            {{-- Logo + Info --}}
            <div class="d-flex align-items-end gap-3" style="margin-top:-40px;">
                <div class="border border-4 border-white shadow-sm d-flex align-items-center justify-content-center"
                     style="width:80px; height:80px; border-radius:14px; background:#fff; flex-shrink:0; overflow:hidden;">
                    @if($toko->logo)
                        <img src="{{ asset('storage/' . $toko->logo) }}" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        <span style="font-size:2rem;">🏪</span>
                    @endif
                </div>
                <div class="pb-1">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h4 class="fw-bold mb-0" style="color:#111827;">{{ $toko->nama_toko }}</h4>
                        <span class="badge"
                              style="font-size:0.72rem; padding:4px 10px; border-radius:20px;
                                     background:{{ $isOpen ? '#D1FAE5' : '#FEE2E2' }};
                                     color:{{ $isOpen ? '#065F46' : '#991B1B' }};">
                            {{ $isOpen ? '● Buka' : '● Tutup' }}
                        </span>
                    </div>
                    @if($toko->deskripsi)
                        <p class="text-muted mb-0 mt-1" style="font-size:0.85rem;">{{ Str::limit($toko->deskripsi, 80) }}</p>
                    @endif
                </div>
            </div>

            {{-- Info Row --}}
            <div class="d-flex flex-wrap gap-2 mt-3 mb-3">
                @if($toko->jam_buka && $toko->jam_tutup)
                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                     style="background:rgba(120, 190, 32, 0.05); border:1px solid rgba(120, 190, 32, 0.2);">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                         stroke="#78BE20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span style="font-size:0.82rem; color:#2e7d32; font-weight:600;">
                        {{ \Carbon\Carbon::parse($toko->jam_buka)->format('H.i') }} –
                        {{ \Carbon\Carbon::parse($toko->jam_tutup)->format('H.i') }} WIB
                    </span>
                    <span style="font-size:0.78rem; color:#78BE20;">· Senin – Minggu</span>
                </div>
                @endif

                @if($toko->alamat || $toko->regency_name)
                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                     style="background:#F9FAFB; border:1px solid #E5E7EB;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                         stroke="#6B7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <span style="font-size:0.82rem; color:#374151;">
                        @if($toko->alamat) {{ $toko->alamat }}, @endif
                        @if($toko->regency_name) {{ $toko->regency_name }} @endif
                    </span>
                    @if($toko->maps_url)
                        <a href="{{ $toko->maps_url }}" target="_blank" rel="noopener noreferrer"
                           class="text-decoration-none fw-semibold" style="font-size:0.78rem; color:#3B82F6;">
                            Lihat Maps ↗
                        </a>
                    @endif
                </div>
                @endif
            </div>

            {{-- Tab Menu --}}
            <div class="d-flex gap-0" style="border-top:1px solid #F3F4F6; margin:0 -1.5rem;">
                <button onclick="switchTab('produk')" id="tab-produk"
                        class="tab-btn active-tab"
                        style="padding:12px 24px; border:none; background:transparent; font-size:0.88rem;
                               font-weight:600; color:var(--secondary-color); border-bottom:2px solid var(--secondary-color); cursor:pointer;">
                    🛍️ Produk
                </button>
                <button onclick="switchTab('tentang')" id="tab-tentang"
                        class="tab-btn"
                        style="padding:12px 24px; border:none; background:transparent; font-size:0.88rem;
                               font-weight:600; color:#6B7280; border-bottom:2px solid transparent; cursor:pointer;">
                    🏪 Tentang Kami
                </button>
                <button onclick="switchTab('kontak')" id="tab-kontak"
                        class="tab-btn"
                        style="padding:12px 24px; border:none; background:transparent; font-size:0.88rem;
                               font-weight:600; color:#6B7280; border-bottom:2px solid transparent; cursor:pointer;">
                    📬 Kontak
                </button>
            </div>
        </div>
    </div>

    {{-- ======================== --}}
    {{-- TAB: PRODUK              --}}
    {{-- ======================== --}}
    <div id="panel-produk">
        <div class="row g-4">

            {{-- Daftar Produk (kiri, lebar) --}}
            <div class="col-12">
                @if($produk->count() > 0)
                    <div class="row g-3">
                        @foreach($produk as $item)
                        <div class="col-6 col-md-3">
                            <a href="{{ route('produk.detail', $item->id) }}"
                               class="card border-0 shadow-sm text-decoration-none h-100"
                               style="border-radius:12px; overflow:hidden; transition:transform .15s ease, box-shadow .15s ease;"
                               onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow=''">

                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}"
                                         style="width:100%; aspect-ratio:4/3; object-fit:contain; background:#f9fafb;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light"
                                         style="aspect-ratio:4/3; font-size:2.5rem;">🛍️</div>
                                @endif

                                <div class="p-3">
                                    @if($item->kategori)
                                        <span class="badge bg-light text-muted border mb-1" style="font-size:0.68rem;">
                                            {{ $item->kategori->nama_kategori }}
                                        </span>
                                    @endif
                                    <div class="fw-semibold text-dark" style="font-size:0.88rem; line-height:1.3;">{{ $item->nama }}</div>
                                    <div class="fw-bold mt-1" style="color:var(--secondary-color); font-size:0.95rem;">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </div>
                                    <div class="mt-1">
                                        @if($item->stok > 0)
                                            <small style="color:#16a34a;">✓ Stok {{ $item->stok }}</small>
                                        @else
                                            <small style="color:#dc2626;">✗ Habis</small>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <div style="font-size:3rem;">📦</div>
                        <p class="mt-2">Toko ini belum memiliki produk.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- ======================== --}}
    {{-- TAB: TENTANG KAMI        --}}
    {{-- ======================== --}}
    <div id="panel-tentang" style="display:none;">
        <div class="card border-0 shadow-sm" style="border-radius:16px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3" style="color:#111827;">🏪 Tentang Kami</h5>

                @if($toko->deskripsi)
                    <p style="line-height:1.8; color:#374151; font-size:0.95rem;">{{ $toko->deskripsi }}</p>
                @else
                    <p class="text-muted">Belum ada deskripsi toko.</p>
                @endif

                {{-- Media Sosial --}}
                @if($toko->instagram)
                <hr>
                <h6 class="fw-bold mb-3" style="color:#111827;">Media Sosial</h6>
                <a href="https://instagram.com/{{ $toko->instagram }}"
                   target="_blank" rel="noopener noreferrer"
                   class="d-inline-flex align-items-center gap-2 text-decoration-none px-3 py-2 rounded-3"
                   style="background:#FDF2F8; border:1px solid #F9A8D4;">
                    <div style="width:28px; height:28px; border-radius:6px;
                                background:linear-gradient(135deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
                                display:flex; align-items:center; justify-content:center;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </div>
                    <span style="font-size:0.88rem; color:#DB2777; font-weight:600;">&#64;{{ $toko->instagram }}</span>
                </a>
                @endif

                <hr>
                <h6 class="fw-bold mb-3" style="color:#111827;">📍 Lokasi Toko</h6>
                <div style="font-size:0.9rem; color:#4B5563;" class="mb-3">
                    {{ $toko->alamat }}<br>
                    {{ $toko->village_name ? $toko->village_name . ', ' : '' }}
                    {{ $toko->district_name ? $toko->district_name . ', ' : '' }}
                    {{ $toko->regency_name ? $toko->regency_name . ', ' : '' }}
                    {{ $toko->province_name ?? '' }}
                </div>
                
                @if($toko->latitude && $toko->longitude)
                    <div id="map-view" style="height: 250px; border-radius: 12px; border: 1px solid #E5E7EB; z-index: 1;"></div>
                    <div class="mt-2 text-end">
                        <a href="https://www.google.com/maps?q={{ $toko->latitude }},{{ $toko->longitude }}" 
                           target="_blank" class="btn btn-sm btn-outline-primary py-1 px-3" style="font-size: 0.8rem;">
                           Buka di Google Maps
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ======================== --}}
    {{-- TAB: KONTAK              --}}
    {{-- ======================== --}}
    <div id="panel-kontak" style="display:none;">
        <div class="card border-0 shadow-sm" style="border-radius:16px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3" style="color:#111827;">📬 Kontak</h5>

                @if(!$toko->no_whatsapp && !$toko->no_telepon)
                    <p class="text-muted">Belum ada informasi kontak.</p>
                @else
                <div class="d-flex flex-column gap-3">

                    @if($toko->no_whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $toko->no_whatsapp) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="d-flex align-items-center gap-3 text-decoration-none p-3 rounded-3"
                       style="background:#F0FDF4; border:1px solid #BBF7D0; transition:background .15s ease;"
                       onmouseover="this.style.background='#DCFCE7'"
                       onmouseout="this.style.background='#F0FDF4'">
                        <div style="width:44px; height:44px; border-radius:10px; background:#22C55E;
                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size:0.72rem; color:#16A34A; font-weight:700; text-transform:uppercase; letter-spacing:.05em;">WhatsApp</div>
                            <div style="font-size:1rem; color:#111827; font-weight:600;">{{ $toko->no_whatsapp }}</div>
                            <div style="font-size:0.75rem; color:#6B7280;">Klik untuk chat langsung</div>
                        </div>
                    </a>
                    @endif

                    @if($toko->no_telepon)
                    <a href="tel:{{ $toko->no_telepon }}"
                       class="d-flex align-items-center gap-3 text-decoration-none p-3 rounded-3"
                       style="background:#F9FAFB; border:1px solid #E5E7EB; transition:background .15s ease;"
                       onmouseover="this.style.background='#F3F4F6'"
                       onmouseout="this.style.background='#F9FAFB'">
                        <div style="width:44px; height:44px; border-radius:10px; background:#6B7280;
                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                 stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.18 6.18l1.48-.88a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size:0.72rem; color:#6B7280; font-weight:700; text-transform:uppercase; letter-spacing:.05em;">Telepon</div>
                            <div style="font-size:1rem; color:#111827; font-weight:600;">{{ $toko->no_telepon }}</div>
                            <div style="font-size:0.75rem; color:#6B7280;">Klik untuk menelepon</div>
                        </div>
                    </a>
                    @endif

                </div>
                @endif

            </div>
        </div>
    </div>

</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .tab-btn { transition: all 0.2s ease-in-out; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
let map = null;

function switchTab(tab) {
    ['produk', 'tentang', 'kontak'].forEach(function(t) {
        document.getElementById('panel-' + t).style.display = 'none';
        var btn = document.getElementById('tab-' + t);
        btn.style.color = '#6B7280';
        btn.style.borderBottom = '2px solid transparent';
    });

    document.getElementById('panel-' + tab).style.display = 'block';
    var activeBtn = document.getElementById('tab-' + tab);
    activeBtn.style.color = '#78BE20';
    activeBtn.style.borderBottom = '2px solid #78BE20';

    if (tab === 'tentang' && !map) {
        initMap();
    }
}

function initMap() {
    @if($toko->latitude && $toko->longitude)
        const lat = {{ $toko->latitude }};
        const lng = {{ $toko->longitude }};
        
        setTimeout(() => {
            map = L.map('map-view').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            L.marker([lat, lng]).addTo(map).bindPopup('<b>{{ $toko->nama_toko }}</b>').openPopup();
        }, 100);
    @endif
}
</script>
@endpush
