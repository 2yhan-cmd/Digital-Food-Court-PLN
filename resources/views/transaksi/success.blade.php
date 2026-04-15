@extends('layout.user')

@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">

            <div class="card border-0 shadow-sm p-5" style="border-radius:20px;">

                @if($transaksi && $transaksi->status === 'success')
                    <div style="font-size:4rem;">✅</div>
                    <h4 class="fw-bold mt-3">Pembayaran Berhasil!</h4>
                    <p class="text-muted">Terima kasih, pesanan kamu sedang diproses.</p>
                @else
                    <div style="font-size:4rem;">⏳</div>
                    <h4 class="fw-bold mt-3">Menunggu Pembayaran</h4>
                    <p class="text-muted">Selesaikan pembayaran sesuai instruksi yang diberikan.</p>
                @endif

                @if($transaksi)
                <div class="text-start mt-3 p-3 bg-light rounded-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Order ID</span>
                        <span class="fw-semibold">{{ $transaksi->order_id }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total</span>
                        <span class="fw-semibold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Status Pembayaran</span>
                        <span class="badge {{ $transaksi->status === 'success' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ ucfirst($transaksi->status) }}
                        </span>
                    </div>
                    @if($transaksi->status === 'success')
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Status Pengiriman</span>
                        <span class="badge {{ $transaksi->badgePengiriman() }}">
                            {{ $transaksi->labelPengiriman() }}
                        </span>
                    </div>
                    @endif
                </div>

                {{-- Tombol konfirmasi terima — hanya muncul saat status dalam_pengiriman --}}
                @if($transaksi->status === 'success' && $transaksi->status_pengiriman === 'dalam_pengiriman')
                <form action="{{ route('transaksi.terima', $transaksi->id) }}" method="POST" class="mt-3">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success w-100 fw-semibold"
                            onclick="return confirm('Konfirmasi pesanan sudah diterima?')">
                        ✅ Konfirmasi Pesanan Diterima
                    </button>
                </form>
                @endif

                @if($transaksi->status_pengiriman === 'diterima')
                <div class="alert alert-success mt-3 mb-0">
                    🎉 Pesanan selesai! Terima kasih sudah berbelanja.
                </div>
                @endif
                @endif

                <a href="{{ route('transaksi.riwayat') }}" class="btn btn-outline-primary w-100 mt-3 fw-semibold">
                    📦 Lihat Riwayat Pesanan
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-primary w-100 mt-2 fw-semibold">
                    Kembali ke Dashboard
                </a>

            </div>
        </div>
    </div>
</div>
@endsection