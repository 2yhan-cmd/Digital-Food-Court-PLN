@extends('layout.user')

@section('title', 'Riwayat Pesanan')

@push('styles')
<style>
    /* Star Rating CSS */
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
        gap: 8px;
    }
    .star-rating input {
        display: none;
    }
    .star-rating label {
        font-size: 2.5rem;
        color: #ddd;
        cursor: pointer;
        transition: color 0.2s;
    }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffc107;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4">📦 Riwayat Pesanan</h4>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @forelse($transaksis as $t)
    <div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
        <div class="card-body p-4">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <span class="fw-semibold">{{ $t->order_id }}</span>
                    <small class="text-muted d-block">{{ $t->created_at->format('d M Y, H:i') }}</small>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge {{ in_array($t->status, ['paid', 'success']) ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ ucfirst($t->status) }}
                    </span>
                    @if(in_array($t->status, ['paid', 'success']))
                    <span class="badge {{ $t->badgePengiriman() }}">
                        {{ $t->labelPengiriman() }}
                    </span>
                    @endif
                </div>
            </div>

            {{-- Items --}}
            @foreach($t->items as $item)
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center">
                    <img src="{{ $item->produk->gambar ? asset('storage/' . $item->produk->gambar) : asset('assets/images/no-image.png') }}" 
                         alt="{{ $item->nama_produk }}" 
                         style="width:50px; height:50px; border-radius:8px; object-fit:cover;" class="me-3">
                    <div>
                        <div class="fw-semibold text-dark">{{ $item->nama_produk }} <small class="text-muted fw-normal">({{ $item->qty }}x)</small></div>
                        @php
                            $rating = \App\Models\Rating::where('transaksi_id', $t->id)
                                        ->where('produk_id', $item->produk_id)
                                        ->first();
                        @endphp
                        
                        @if($rating)
                            <div class="small text-warning mt-1">
                                @for($i=1; $i<=5; $i++)
                                    <i class="fas fa-star {{ $i <= $rating->rating ? '' : 'text-muted opacity-25' }}"></i>
                                @endfor
                                <span class="text-muted italic ms-1">"{{ $rating->ulasan }}"</span>
                            </div>
                        @elseif($t->status_pengiriman === 'diterima')
                            <button class="btn btn-link p-0 text-primary text-decoration-none small fw-bold mt-1" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalRating{{ $item->id }}">
                                ⭐ Beri Rating
                            </button>

                            <!-- Modal Rating -->
                            <div class="modal fade" id="modalRating{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form action="{{ route('rating.store') }}" method="POST" class="modal-content border-0 shadow-lg" style="border-radius:18px;">
                                        @csrf
                                        <input type="hidden" name="transaksi_id" value="{{ $t->id }}">
                                        <input type="hidden" name="produk_id" value="{{ $item->produk_id }}">
                                        
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">Penilaian Produk</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-center py-4">
                                            <p class="text-muted px-4">Bagaimana kualitas <strong>{{ $item->nama_produk }}</strong> yang kamu terima?</p>
                                            
                                            <div class="star-rating mb-4">
                                                <input type="radio" id="star5-{{ $item->id }}" name="rating" value="5" required /><label for="star5-{{ $item->id }}" class="fa-solid fa-star"></label>
                                                <input type="radio" id="star4-{{ $item->id }}" name="rating" value="4" /><label for="star4-{{ $item->id }}" class="fa-solid fa-star"></label>
                                                <input type="radio" id="star3-{{ $item->id }}" name="rating" value="3" /><label for="star3-{{ $item->id }}" class="fa-solid fa-star"></label>
                                                <input type="radio" id="star2-{{ $item->id }}" name="rating" value="2" /><label for="star2-{{ $item->id }}" class="fa-solid fa-star"></label>
                                                <input type="radio" id="star1-{{ $item->id }}" name="rating" value="1" /><label for="star1-{{ $item->id }}" class="fa-solid fa-star"></label>
                                            </div>

                                            <div class="text-start px-3">
                                                <label class="form-label small fw-bold text-dark">Ulasan Singkat (Opsional)</label>
                                                <textarea name="ulasan" class="form-control border-0 bg-light" rows="3" placeholder="Ceritakan rasa atau kualitas produk ini..." style="border-radius:12px;"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0 px-4 pb-4">
                                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm" style="border-radius:12px;">Kirim Penilaian</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="small text-muted mt-1 italic">Rating tersedia setelah barang diterima</div>
                        @endif
                    </div>
                </div>
                <div class="text-end">
                    <span class="d-block fw-semibold text-dark">Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}</span>
                    <small class="text-muted">{{ number_format($item->harga, 0, ',', '.') }} / item</small>
                </div>
            </div>
            @endforeach

            <hr>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="fw-bold">Total: Rp {{ number_format($t->total_harga, 0, ',', '.') }}</span>

                {{-- Tombol konfirmasi terima --}}
                @if(in_array($t->status, ['paid', 'success']) && $t->status_pengiriman === 'dalam_pengiriman')
                <form action="{{ route('transaksi.terima', $t->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success btn-sm fw-semibold"
                            onclick="return confirm('Konfirmasi pesanan sudah diterima?')">
                        ✅ Konfirmasi Diterima
                    </button>
                </form>
                @elseif($t->status_pengiriman === 'diterima')
                <span class="text-success fw-semibold">🎉 Pesanan Selesai</span>
                @endif
            </div>

        </div>
    </div>
    @empty
    <div class="text-center text-muted py-5">
        <div style="font-size:3rem;">📭</div>
        <p class="mt-2">Belum ada pesanan.</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Mulai Belanja</a>
    </div>
    @endforelse
</div>
@endsection