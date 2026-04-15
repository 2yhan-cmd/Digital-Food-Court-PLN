@extends('layout.user')

@section('title', 'Pembayaran')

@section('content')
<div class="container py-4" style="max-width:560px;">

    <div class="mb-4 text-center">
        <h4 class="fw-bold">Pembayaran</h4>
        <p class="text-muted mb-0" style="font-size:0.88rem;">Order #{{ $transaksi->order_id }}</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Status badge --}}
    <div class="text-center mb-3">
        @if($transaksi->status === 'menunggu_konfirmasi')
            <span class="badge rounded-pill px-3 py-2"
                  style="background:#FEF3C7; color:#92400E; font-size:0.85rem;">
                ⏳ Menunggu konfirmasi penjual
            </span>
        @else
            <span class="badge rounded-pill px-3 py-2"
                  style="background:#EFF6FF; color:#1E40AF; font-size:0.85rem;">
                🔵 Menunggu pembayaran
            </span>
        @endif
    </div>

    {{-- Card utama --}}
    <div class="card border-0 shadow-sm mb-3" style="border-radius:16px; overflow:hidden;">

        {{-- Header toko --}}
        <div class="px-4 py-3 d-flex align-items-center gap-3"
             style="background:#F9FAFB; border-bottom:1px solid #F3F4F6;">
@if($transaksi->toko && $transaksi->toko->logo)
                <img src="{{ asset('storage/' . $transaksi->toko->logo) }}"
                     style="width:36px; height:36px; border-radius:8px; object-fit:cover;">
            @else
                <div style="width:36px; height:36px; border-radius:8px; background:#E5E7EB;
                            display:flex; align-items:center; justify-content:center; font-size:1.1rem;">🏪</div>
            @endif
            <div>
                <div class="fw-semibold" style="font-size:0.9rem;">{{ $transaksi->toko->nama_toko ?? '-' }}</div>
                <div style="font-size:0.75rem; color:#6B7280;">Scan QRIS di bawah untuk membayar</div>
            </div>
        </div>

        <div class="p-4">

            {{-- Total --}}
            <div class="text-center mb-4">
                <div style="font-size:0.8rem; color:#6B7280; margin-bottom:4px;">Total yang harus dibayar</div>
                <div class="fw-bold" style="font-size:1.8rem; color:#111827;">
                    Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                </div>
            </div>

            {{-- QRIS --}}
@if($transaksi->toko && $transaksi->toko->foto_qris)
                <div class="text-center mb-4">
                    <img src="{{ asset('storage/' . $transaksi->toko->foto_qris) }}"
                         alt="QRIS {{ $transaksi->toko->nama_toko }}"
                         style="width:240px; height:240px; object-fit:contain; border-radius:12px;
                                border:1px solid #E5E7EB; background:#fff;">
                    <div style="font-size:0.75rem; color:#6B7280; margin-top:8px;">
                        Scan menggunakan aplikasi banking / e-wallet apapun
                    </div>
                </div>
            @else
                <div class="text-center py-4 mb-4 rounded-3"
                     style="background:#FEF2F2; border:1px dashed #FCA5A5;">
                    <div style="font-size:1.5rem;">⚠️</div>
                    <div style="font-size:0.85rem; color:#991B1B; margin-top:6px;">
                        Toko belum mengatur QRIS.<br>Hubungi penjual untuk info pembayaran.
                    </div>
                </div>
            @endif

            {{-- Ringkasan pesanan --}}
            <div class="mb-4" style="background:#F9FAFB; border-radius:12px; padding:12px 16px;">
                <div style="font-size:0.78rem; font-weight:600; color:#6B7280;
                            text-transform:uppercase; letter-spacing:.05em; margin-bottom:10px;">
                    Ringkasan Pesanan
                </div>
                @foreach($transaksi->items as $item)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span style="font-size:0.85rem; color:#374151;">
                        {{ $item->produk->nama ?? '-' }}
                        <span style="color:#9CA3AF;">× {{ $item->qty }}</span>
                    </span>
                    <span style="font-size:0.85rem; font-weight:600; color:#111827;">
                        Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}
                    </span>
                </div>
                @endforeach
                <div class="d-flex justify-content-between align-items-center pt-2"
                     style="border-top:1px solid #E5E7EB; margin-top:4px;">
                    <span style="font-size:0.85rem; font-weight:600;">Total</span>
                    <span style="font-size:0.95rem; font-weight:700; color:#2563EB;">
                        Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="mb-4" style="background:#F9FAFB; border-radius:12px; padding:12px 16px;">
                <div style="font-size:0.78rem; font-weight:600; color:#6B7280;
                            text-transform:uppercase; letter-spacing:.05em; margin-bottom:8px;">
                    Alamat Pengiriman
                </div>
                <div style="font-size:0.85rem; color:#374151; line-height:1.6;">
                    <div class="fw-semibold">{{ $transaksi->nama_penerima }}</div>
                    <div>{{ $transaksi->no_telp }}</div>
                    <div>
                        {{ $transaksi->alamat_lengkap }},
                        {{ $transaksi->village_name }},
                        {{ $transaksi->district_name }},
                        {{ $transaksi->city_name }},
                        {{ $transaksi->province_name }}
                    </div>
                </div>
            </div>

            {{-- Tombol aksi --}}
            @if($transaksi->status === 'pending')
                <form action="{{ route('payment.sudahBayar', $transaksi->order_id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2 mb-2"
                            style="font-size:1rem; border-radius:10px;"
                            onclick="return confirm('Pastikan kamu sudah melakukan pembayaran via QRIS ya!')">
                        ✅ Sudah Bayar
                    </button>
                </form>
            @elseif($transaksi->status === 'menunggu_konfirmasi')
                <button class="btn w-100 fw-semibold py-2 mb-2" disabled
                        style="font-size:1rem; border-radius:10px; background:#FEF3C7; color:#92400E; border:none;">
                    ⏳ Menunggu Konfirmasi Penjual
                </button>
            @endif

            <a href="{{ route('transaksi.riwayat') }}"
               class="btn btn-outline-secondary w-100" style="border-radius:10px;">
                Lihat Riwayat Pesanan
            </a>

        </div>
    </div>

    <p class="text-center text-muted" style="font-size:0.78rem;">
        Pembayaran kamu akan dikonfirmasi oleh penjual dalam 1×24 jam.
    </p>

</div>
@endsection