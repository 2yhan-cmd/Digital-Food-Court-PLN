@extends('layout.user')

@section('title', $produk->nama)

@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <nav class="mb-4">
        <small>
            <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a>
            <span class="text-muted mx-1">/</span>
            <span class="text-dark fw-semibold">{{ $produk->nama }}</span>
        </small>
    </nav>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Baris Utama --}}
    <div class="row g-4 mb-4">

        {{-- Foto --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
                @if($produk->gambar)
                    <img src="{{ asset('storage/' . $produk->gambar) }}"
                         class="w-100"
                         style="height:450px; object-fit:contain; background-color: #fff;">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-light"
                         style="height:380px;">
                        <span style="font-size:5rem;">🛍️</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Info Produk --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius:16px;">

                {{-- Kategori --}}
                @if($produk->kategori)
                    <span class="badge bg-light text-dark border mb-2" style="width:fit-content; font-size:0.78rem;">
                        {{ $produk->kategori->nama_kategori }}
                    </span>
                @endif

                {{-- Nama --}}
                <h3 class="fw-bold mb-1">{{ $produk->nama }}</h3>

                {{-- Rating Ringkasan --}}
                <div class="d-flex align-items-center gap-1 mb-3">
                    <div class="text-warning small">
                        @for($i=1; $i<=5; $i++)
                            <i class="fas fa-star {{ $i <= round($produk->rata_rating) ? '' : 'text-muted opacity-25' }}"></i>
                        @endfor
                    </div>
                    <span class="fw-bold small ms-1">{{ number_format($produk->rata_rating, 1) }}</span>
                    <span class="text-muted small">({{ $produk->jumlah_rating }} ulasan)</span>
                </div>

                {{-- Harga --}}
                <div class="fw-bold mb-3" style="font-size:1.8rem; color:var(--primary-color);">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>

                {{-- CARD TOKO --}}
                @if($produk->toko)
                @php
                    $toko = $produk->toko;

                    $isOpen = false;
                    if (!empty($toko->jam_buka) && !empty($toko->jam_tutup)) {
                        $now    = \Carbon\Carbon::now('Asia/Jakarta');
                        $buka   = \Carbon\Carbon::createFromTimeString($toko->jam_buka, 'Asia/Jakarta');
                        $tutup  = \Carbon\Carbon::createFromTimeString($toko->jam_tutup, 'Asia/Jakarta');
                        $isOpen = $now->between($buka, $tutup);
                    }

                    $rating      = $toko->rating ?? null;
                    $totalUlasan = $toko->total_ulasan ?? 0;
                @endphp

                <div class="mb-3" style="border:1px solid #E5E7EB; border-radius:12px; overflow:hidden; background:#FAFAFA;">

                    {{-- Header toko --}}
                    <div class="d-flex align-items-start gap-3 p-3" style="background:#fff; border-bottom:1px solid #F3F4F6;">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:48px; height:48px; border-radius:10px; overflow:hidden; background:linear-gradient(135deg, var(--primary-color), #0077b3);">
                            @if($toko->logo)
                                <img src="{{ asset('storage/' . $toko->logo) }}" style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <span style="font-size:1.3rem;">🏪</span>
                            @endif
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="fw-bold" style="font-size:0.95rem; color:#111827;">
                                    {{ $toko->nama_toko }}
                                </span>
                                <span class="badge"
                                      style="font-size:0.72rem; padding:4px 10px; border-radius:20px;
                                             background:{{ $isOpen ? '#D1FAE5' : '#FEE2E2' }};
                                             color:{{ $isOpen ? '#065F46' : '#991B1B' }};">
                                    {{ $isOpen ? '● Buka' : '● Tutup' }}
                                </span>
                            </div>

                            @if($rating)
                            <div class="d-flex align-items-center gap-1 mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg width="13" height="13" viewBox="0 0 24 24"
                                         fill="{{ $i <= round($rating) ? '#F59E0B' : '#E5E7EB' }}"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                @endfor
                                <span class="fw-semibold ms-1" style="font-size:0.8rem; color:#1F2937;">{{ $rating }}</span>
                                <span class="text-muted" style="font-size:0.78rem;">({{ number_format($totalUlasan) }} ulasan)</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Detail toko --}}
                    <div class="p-3 d-flex flex-column gap-3">

                        @if(!empty($toko->jam_buka) && !empty($toko->jam_tutup))
                        <div class="d-flex align-items-start gap-2">
                            <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:32px; height:32px; border-radius:8px; background:rgba(120, 190, 32, 0.1);">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                     stroke="#78BE20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-muted text-uppercase fw-semibold" style="font-size:0.68rem; letter-spacing:.05em;">Jam Buka</div>
                                <div class="fw-semibold" style="font-size:0.85rem; color:#1F2937;">
                                    {{ \Carbon\Carbon::parse($toko->jam_buka)->format('H.i') }} –
                                    {{ \Carbon\Carbon::parse($toko->jam_tutup)->format('H.i') }} WIB
                                </div>
                                <div class="text-muted" style="font-size:0.75rem;">Senin – Minggu</div>
                            </div>
                        </div>
                        @endif

                        @if(!empty($toko->alamat))
                        <div style="height:1px; background:#F3F4F6;"></div>
                        <div class="d-flex align-items-start gap-2">
                            <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:32px; height:32px; border-radius:8px; background:rgba(0, 75, 153, 0.05);">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                     stroke="var(--primary-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-muted text-uppercase fw-semibold" style="font-size:0.68rem; letter-spacing:.05em;">Lokasi</div>
                                <div class="fw-semibold" style="font-size:0.85rem; color:#1F2937;">{{ $toko->alamat }}</div>
                                @if(!empty($toko->maps_url))
                                <a href="{{ $toko->maps_url }}" target="_blank" rel="noopener noreferrer"
                                   class="d-inline-flex align-items-center gap-1 mt-1 text-decoration-none fw-semibold"
                                   style="font-size:0.75rem; color:var(--primary-color); padding:3px 10px;
                                          border-radius:6px; background:rgba(0, 75, 153, 0.05); border:1px solid rgba(0, 75, 153, 0.1);">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                        <polyline points="15 3 21 3 21 9"/>
                                        <line x1="10" y1="14" x2="21" y2="3"/>
                                    </svg>
                                    Buka di Maps
                                </a>
                                @endif
                            </div>
                        </div>
                        @endif

                    </div>

                    {{-- Tombol kunjungi toko --}}
                    <div class="px-3 pb-3">
                        <a href="{{ route('toko.profil', $toko->id) }}"
                           class="d-flex align-items-center justify-content-center gap-2 text-decoration-none fw-semibold btn-outline-primary"
                           style="width:100%; padding:9px; border-radius:8px; font-size:0.85rem;
                                  border:1.5px solid var(--primary-color); background:transparent;
                                  transition:all .2s ease;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                            Kunjungi Toko
                        </a>
                    </div>
                </div>
                @endif

                {{-- Stok --}}
                <div class="mb-3">
                    @if($produk->stok > 0)
                        <span class="badge px-3 py-2" style="background:#e6f4ea; color:#2e7d32;">
                            ✓ Tersedia · Stok {{ $produk->stok }}
                        </span>
                    @else
                        <span class="badge px-3 py-2" style="background:#fdecea; color:#c62828;">
                            ✗ Stok Habis
                        </span>
                    @endif
                </div>

                {{-- Deskripsi singkat --}}
                @if($produk->deskripsi)
                    <p class="text-muted mb-3">{{ $produk->deskripsi }}</p>
                @endif

                {{-- Notif toko tutup --}}
                @if(isset($isOpen) && !$isOpen && $produk->stok > 0)
                <div class="d-flex align-items-start gap-2 p-3 mb-3 rounded-3"
                     style="background:rgba(0, 75, 153, 0.05); border:1px solid rgba(0, 75, 153, 0.1);">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="var(--primary-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         style="flex-shrink:0; margin-top:2px;">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <div style="font-size:0.85rem; color:var(--primary-color);">
                        <strong>Toko sedang tutup.</strong>
                        Buka pukul {{ \Carbon\Carbon::parse($toko->jam_buka)->format('H.i') }} WIB.
                        Kamu tetap bisa menambah ke keranjang.
                    </div>
                </div>
                @endif

                {{-- Form Tambah Keranjang + Checkout --}}
                @if($produk->stok > 0)
                    @auth
                        @if(Auth::user()->user_id == ($produk->toko->user_id ?? 0))
                            <div class="mt-3">
                                <div class="alert alert-info py-2 px-3 m-0 d-inline-flex align-items-center" style="border-radius: 8px;">
                                    <i class="fas fa-info-circle me-2"></i> Ini adalah produk dari toko Anda sendiri.
                                </div>
                            </div>
                        @else
                            {{-- Form keranjang biasa --}}
                            <form action="{{ route('keranjang.store') }}" method="POST" id="form-keranjang">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                <input type="number"
                                       name="qty"
                                       id="input-qty"
                                       value="1"
                                       min="1"
                                       max="{{ $produk->stok }}"
                                       class="form-control"
                                       style="width:90px;">

                                <button type="submit" class="btn btn-outline-primary fw-semibold px-3">
                                    🛒 Keranjang
                                </button>

                                {{-- Tombol Beli Sekarang --}}
                                @if($isOpen)
                                    <button type="button"
                                            onclick="checkoutLangsung()"
                                            class="btn btn-primary fw-semibold px-3">
                                        ⚡ Beli Sekarang
                                    </button>
                                @else
                                    <button type="button"
                                            class="btn btn-secondary fw-semibold px-3"
                                            disabled>
                                        ⚡ Beli Sekarang
                                    </button>
                                @endif
                            </div>
                        </form>

                        {{-- Form checkout langsung (tersembunyi) --}}
                        @if($isOpen)
                        <form action="{{ route('keranjang.store') }}" method="POST"
                              id="form-checkout-langsung" style="display:none;">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                            <input type="hidden" name="qty" id="checkout-qty" value="1">
                            <input type="hidden" name="checkout_langsung" value="1">
                        </form>
                        @endif
                        @endif

                    @else
                        <div class="mt-3">
                            <a href="{{ route('login') }}" class="btn btn-primary fw-semibold px-4 py-2" style="border-radius:8px;">
                                🛒 Login untuk Membeli
                            </a>
                        </div>
                    @endauth
                @endif

            </div>
        </div>
    </div>

    {{-- Detail Produk --}}
    @if($produk->detail)
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius:16px;">
        <h5 class="fw-bold mb-3">Detail Produk</h5>
        <div class="row g-3">

            @if($produk->detail->deskripsi_panjang)
            <div class="col-12">
                <div class="fw-semibold text-muted small mb-1 text-uppercase">Deskripsi Lengkap</div>
                <p class="mb-0">{{ $produk->detail->deskripsi_panjang }}</p>
            </div>
            @endif

            @if($produk->detail->catatan)
            <div class="col-12">
                <div class="p-3 rounded-3" style="background:#fffbeb; border-left:4px solid #f59e0b;">
                    <div class="fw-semibold mb-1">📝 Catatan</div>
                    <p class="mb-0 text-muted">{{ $produk->detail->catatan }}</p>
                </div>
            </div>
            @endif

            @if($produk->detail->ulasan_pembeli)
            <div class="col-12">
                <div class="p-3 rounded-3" style="background:#f0fdf4; border-left:4px solid #22c55e;">
                    <div class="fw-semibold mb-1">💬 Ulasan Pembeli</div>
                    <p class="mb-0 text-muted">{{ $produk->detail->ulasan_pembeli }}</p>
                </div>
            </div>
            @endif

        </div>
    </div>
    @endif

    {{-- Ulasan Pembeli --}}
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius:16px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">⭐ Ulasan Pembeli ({{ $produk->jumlah_rating }})</h5>
            @if($produk->jumlah_rating > 0)
                <div class="d-flex align-items-baseline">
                    <span class="fs-4 fw-bold text-dark me-1">{{ number_format($produk->rata_rating, 1) }}</span>
                    <span class="text-muted small">/ 5.0</span>
                </div>
            @endif
        </div>

        @forelse($produk->ratings as $r)
            <div class="d-flex gap-3 {{ !$loop->last ? 'border-bottom pb-4 mb-4' : '' }}">
                <div class="user-avatar bg-primary shadow-sm flex-shrink-0" style="width:40px; height:40px; font-size:1rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                    {{ strtoupper(substr($r->user->nama_lengkap ?? $r->user->username, 0, 1)) }}
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-bold mb-0" style="font-size:0.95rem;">{{ $r->user->nama_lengkap ?? $r->user->username }}</div>
                            <div class="text-warning small mb-2">
                                @for($i=1; $i<=5; $i++)
                                    <i class="fas fa-star {{ $i <= $r->rating ? '' : 'text-muted opacity-25' }}"></i>
                                @endfor
                                <span class="text-muted small ms-1">{{ $r->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                    <p class="mb-0 text-dark" style="line-height:1.5;">{{ $r->ulasan ?? 'Tidak ada ulasan teks.' }}</p>

                    @if($r->balasan)
                        <div class="mt-3 p-3 rounded-3" style="background:#f8fafc; border-left:3px solid var(--secondary-color);">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-success rounded-pill" style="font-size:0.65rem;">Respon Penjual</span>
                                <small class="text-muted" style="font-size:0.7rem;">{{ $r->updated_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-0 small text-dark" style="line-height:1.4;">{{ $r->balasan }}</p>
                        </div>
                    @endif

                    {{-- Helpful Section --}}
                    <div class="mt-3 d-flex align-items-center gap-3">
                        <small class="text-muted" style="font-size: 0.75rem;">Apakah ulasan ini membantu?</small>
                        <div class="d-flex gap-2">
                            <button type="button" 
                                    class="btn btn-sm btn-light border-0 px-2 py-1 d-flex align-items-center gap-1" 
                                    style="font-size: 0.75rem; border-radius: 6px; background: #f1f5f9;"
                                    onclick="submitHelpful(this, {{ $r->id }}, 'yes')">
                                <i class="far fa-thumbs-up text-primary"></i>
                                <span class="fw-bold" id="helpful-yes-{{ $r->id }}">{{ $r->helpful_yes }}</span>
                            </button>
                            <button type="button" 
                                    class="btn btn-sm btn-light border-0 px-2 py-1 d-flex align-items-center gap-1" 
                                    style="font-size: 0.75rem; border-radius: 6px; background: #f1f5f9;"
                                    onclick="submitHelpful(this, {{ $r->id }}, 'no')">
                                <i class="far fa-thumbs-down text-danger"></i>
                                <span class="fw-bold" id="helpful-no-{{ $r->id }}">{{ $r->helpful_no }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-4">
                <div class="text-muted opacity-50 mb-2" style="font-size:2rem;">💬</div>
                <p class="text-muted small">Belum ada ulasan untuk produk ini.</p>
            </div>
        @endforelse
    </div>

</div>

<script>
function checkoutLangsung() {
    var qty = document.getElementById('input-qty').value;
    document.getElementById('checkout-qty').value = qty;
    document.getElementById('form-checkout-langsung').submit();
}

function submitHelpful(btn, ratingId, type) {
    // Disable buttons temporarily to prevent double click
    const buttons = btn.parentElement.querySelectorAll('button');
    buttons.forEach(b => b.disabled = true);

    fetch(`/rating/${ratingId}/helpful`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ type: type })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById(`helpful-yes-${ratingId}`).innerText = data.yes;
            document.getElementById(`helpful-no-${ratingId}`).innerText = data.no;
            
            // Mark the clicked button
            if (type === 'yes') {
                btn.querySelector('i').className = 'fas fa-thumbs-up text-primary';
            } else {
                btn.querySelector('i').className = 'fas fa-thumbs-down text-danger';
            }
        }
    })
    .catch(error => console.error('Error:', error))
    .finally(() => {
        // We can keep them disabled to prevent multiple votes if we want,
        // or just re-enable them. Let's keep them disabled for this session.
        // buttons.forEach(b => b.disabled = false);
    });
}
</script>

@endsection