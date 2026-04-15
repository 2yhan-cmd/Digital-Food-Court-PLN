@extends('layout.user')

@section('title', 'Food Court PLN')

@section('content')
<div class="container py-4">

    {{-- Hero Section (Premium white background with Navy/Orange accents) --}}
    <div class="mb-5 position-relative overflow-hidden" style="background-color: #ffffff; border-radius: 16px; box-shadow: 0 4px 25px rgba(0, 33, 71, 0.04); padding: 50px 40px; border: 1px solid #f1f5f9;">
        <!-- Abstract Decoration -->
        <div style="position: absolute; top: -30px; right: -20px; width: 150px; height: 150px; background: rgba(120, 190, 32, 0.08); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -40px; right: 120px; width: 200px; height: 200px; background: rgba(0, 75, 153, 0.03); border-radius: 50%;"></div>

        <div class="row align-items-center position-relative" style="z-index: 1;">
            <div class="col-md-9">
                <h2 class="fw-bolder mb-2" style="color: var(--primary-color); letter-spacing: -0.5px; font-size: 2.2rem;">
                    @auth
                        Halo, <span style="color: var(--secondary-color);">{{ Auth::user()->nama_lengkap ?? Auth::user()->username }}</span>! 👋
                    @else
                        Selamat Datang di <span style="color: var(--secondary-color);">Food Court PLN</span>! 👋
                    @endauth
                </h2>
                <p class="mb-4" style="color: #64748b; font-size: 1.1rem; max-width: 600px; line-height: 1.6;">
                    Temukan berbagai hidangan lezat dan minuman segar dari puluhan merchant terbaik kami. Langsung pesan dari genggamanmu!
                </p>

                @auth
                <div class="d-flex gap-3">
                    <a href="{{ route('transaksi.riwayat') }}"
                       class="btn btn-primary fw-bold px-4 py-2"
                       style="border-radius: 30px; box-shadow: 0 4px 15px rgba(120, 190, 32, 0.25); transition: all 0.3s;">
                        <i class="fas fa-box-open me-2"></i> Pesanan Saya
                    </a>
                    <a href="#produk-area" class="btn btn-outline-primary fw-bold px-4 py-2"
                       style="border-radius: 30px; transition: all 0.3s;">
                        Jelajahi Menu
                    </a>
                </div>
                @endauth
            </div>
            <div class="col-md-3 d-none d-md-flex align-items-center justify-content-center">
                <!-- Ikan dekoratif menggunakan fontawesome -->
                <div style="background: rgba(120, 190, 32, 0.1); width: 120px; height: 120px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-hamburger" style="font-size: 4rem; color: var(--secondary-color); transform: rotate(-10deg);"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="px-0" id="produk-area">

        {{-- Header Section Kategori --}}
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h4 class="fw-bold mb-0" style="color: var(--primary-color); letter-spacing: -0.5px;">Menu Tersedia</h4>
                <div style="width: 60px; height: 4px; background-color: var(--secondary-color); border-radius: 2px; margin-top: 10px;"></div>
            </div>
        </div>

        {{-- Filter Kategori --}}
        @if($kategoris->count() > 0)
        <div class="d-flex gap-3 flex-wrap mb-4 pb-2">
            <a href="{{ url('/') }}"
               class="btn fw-semibold px-4 py-2"
               style="border-radius: 30px; font-size: 0.95rem; transition: all 0.3s; 
                      {{ !request('kategori') ? 'background-color: var(--primary-color); color: white; border: 1px solid var(--primary-color); box-shadow: 0 4px 12px rgba(0,75,153,0.2);' : 'background-color: white; color: var(--primary-color); border: 1px solid #cbd5e1;' }}">
                Semua
            </a>
            @foreach($kategoris as $kategori)
                <a href="{{ url('/') }}?kategori={{ $kategori->kategori_id }}"
                   class="btn fw-semibold px-4 py-2 text-nowrap"
                   style="border-radius: 30px; font-size: 0.95rem; transition: all 0.3s; 
                          {{ request('kategori') == $kategori->kategori_id ? 'background-color: var(--primary-color); color: white; border: 1px solid var(--primary-color); box-shadow: 0 4px 12px rgba(0,75,153,0.2);' : 'background-color: white; color: var(--primary-color); border: 1px solid #cbd5e1;' }}">
                    {{ $kategori->nama_kategori }}
                </a>
            @endforeach
        </div>
        @endif

        {{-- Grid Produk --}}
        @if($produks->count() > 0)
            <div class="row g-4 mb-5">
                @foreach($produks as $produk)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <a href="{{ route('produk.detail', $produk->id) }}" class="text-decoration-none">
                            <div class="card h-100 border-0"
                                 style="border-radius: 16px; background: #ffffff; border: 1px solid #f1f5f9 !important; box-shadow: 0 8px 24px rgba(0,0,0,0.04); transition: transform 0.3s, box-shadow 0.3s;"
                                 onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 15px 35px rgba(0, 75, 153, 0.1)';"
                                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.04)';">

                                <div class="position-relative overflow-hidden" style="border-radius: 16px 16px 0 0;">
                                    @if($produk->gambar)
                                        <img src="{{ asset('storage/' . $produk->gambar) }}"
                                             class="card-img-top"
                                             style="height: 220px; object-fit: contain; background: #fff; transition: transform 0.5s;"
                                             onmouseover="this.style.transform='scale(1.05)';"
                                             onmouseout="this.style.transform='scale(1)';">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center"
                                             style="height: 220px; background: #f8fafc;">
                                            <i class="fas fa-image" style="font-size: 3rem; color: #cbd5e1;"></i>
                                        </div>
                                    @endif
                                    
                                     @if($produk->kategori)
                                        <div class="position-absolute top-0 start-0 m-3 px-3 py-1" 
                                             style="background: rgba(0, 75, 153, 0.95); color: white; border-radius: 20px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 10px rgba(0,75,153,0.3);">
                                            {{ $produk->kategori->nama_kategori }}
                                        </div>
                                    @endif
                                </div>

                                <div class="card-body p-4">
                                    <p class="text-uppercase mb-2 text-truncate" style="font-size: 0.7rem; letter-spacing: 1px; color: #64748b; font-weight: 700;">
                                        <i class="fas fa-store-alt me-1" style="color: var(--primary-color);"></i> {{ $produk->toko->nama_toko ?? 'Toko' }}
                                    </p>
                                    
                                    <div class="d-flex align-items-center gap-1 mb-2">
                                        <div class="text-warning small" style="font-size: 0.75rem;">
                                            @for($i=1; $i<=5; $i++)
                                                <i class="fas fa-star {{ $i <= round($produk->rata_rating) ? '' : 'text-muted opacity-25' }}"></i>
                                            @endfor
                                        </div>
                                        @if($produk->jumlah_rating > 0)
                                            <span class="fw-bold text-dark ms-1" style="font-size: 0.75rem;">{{ number_format($produk->rata_rating, 1) }}</span>
                                            <span class="text-muted" style="font-size: 0.75rem;">({{ $produk->jumlah_rating }})</span>
                                        @endif
                                    </div>
                                    
                                    <h5 class="fw-bolder mb-3 text-truncate" style="color: var(--primary-color); font-size: 1.15rem; line-height: 1.4;">
                                        {{ $produk->nama }}
                                    </h5>
                                    
                                    <div class="d-flex align-items-end justify-content-between mt-auto pt-3" style="border-top: 1px solid #f1f5f9;">
                                        <div>
                                            <p class="mb-0 text-muted" style="font-size: 0.75rem; font-weight: 500;">Harga</p>
                                            <div class="fw-bolder" style="color: var(--secondary-color); font-size: 1.25rem;">
                                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                            </div>
                                        </div>
                                        <div style="background: rgba(0, 75, 153, 0.05); color: var(--primary-color); padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 700;">
                                            Stok: {{ $produk->stok }}
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5 my-4" style="background: #ffffff; border-radius: 16px; border: 2px dashed #cbd5e1;">
                <div style="font-size: 4rem; color: #cbd5e1; margin-bottom: 20px;">
                    <i class="fas fa-search"></i>
                </div>
                <h4 class="fw-bold text-muted">Belum Ada Menu</h4>
                <p class="text-muted mb-0">Menu di kategori ini belum tersedia. Silakan cek kembali nanti!</p>
            </div>
        @endif

    </div>
</div>
@endsection