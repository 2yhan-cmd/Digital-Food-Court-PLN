@extends('layout.app')

@section('title', 'Kelola Pesanan')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4">📦 Kelola Pesanan</h4>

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

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Pembeli</th>
                    <th>Produk</th>
                    <th>Total</th>
                    <th>Tgl</th>
                    <th>Status Bayar</th>
                    <th>Status Kirim</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                <tr>
                    <td><small class="fw-semibold">{{ $t->order_id }}</small></td>
                    <td>
                        <span>{{ $t->nama_penerima }}</span>
                        <small class="text-muted d-block">{{ $t->user->email ?? '-' }}</small>
                    </td>
                    <td>
                        @php $subtotal = 0; @endphp
                        @foreach($t->items as $item)
                            @if($item->produk->toko_id == $toko->id)
                                <small class="d-block">{{ $item->nama_produk }} ({{ $item->qty }}x)</small>
                                @php $subtotal += ($item->harga * $item->qty); @endphp
                            @endif
                        @endforeach
                    </td>
                    <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    <td><small>{{ $t->created_at->format('d M Y, H:i') }}</small></td>

                    {{-- Status Bayar --}}
                    <td>
                        @if($t->status === 'pending')
                            <span class="badge bg-warning text-dark">Menunggu Bayar</span>
                        @elseif($t->status === 'menunggu_konfirmasi')
                            <span class="badge bg-info text-dark">Menunggu Konfirmasi</span>
                        @elseif($t->status === 'paid' || $t->status === 'success')
                            <span class="badge bg-success">Lunas</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($t->status) }}</span>
                        @endif
                    </td>

                    {{-- Status Kirim --}}
                    <td>
                        <span class="badge {{ $t->badgePengiriman() }}">
                            {{ $t->labelPengiriman() }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td>
                        <div class="d-flex flex-column gap-1">

                            {{-- Konfirmasi / Tolak Pembayaran --}}
                            @if($t->status === 'menunggu_konfirmasi')
                                <form action="{{ route('payment.approve', $t->order_id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm w-100"
                                            onclick="return confirm('Konfirmasi pembayaran order {{ $t->order_id }}?')">
                                        ✅ Konfirmasi Bayar
                                    </button>
                                </form>
                                <form action="{{ route('payment.reject', $t->order_id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm w-100"
                                            onclick="return confirm('Tolak pembayaran order {{ $t->order_id }}?')">
                                        ❌ Tolak
                                    </button>
                                </form>

                            {{-- Tombol Kirim — hanya setelah paid --}}
                            @elseif(in_array($t->status, ['paid', 'success']) && $t->status_pengiriman === 'menunggu')
                                <form action="{{ route('admin.transaksi.kirim', $t->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-primary btn-sm w-100"
                                            onclick="return confirm('Update ke Dalam Pengiriman?')">
                                        🚚 Kirim
                                    </button>
                                </form>

                            @elseif($t->status_pengiriman === 'dalam_pengiriman')
                                <span class="text-primary fw-semibold">🚚 Dikirim</span>

                            @elseif($t->status_pengiriman === 'diterima')
                                <span class="text-success fw-semibold">✅ Selesai</span>

                            @else
                                <span class="text-muted" style="font-size:0.8rem;">-</span>
                            @endif

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada pesanan masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection