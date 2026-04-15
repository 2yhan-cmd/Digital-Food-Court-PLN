@extends('layout.app')

@section('title', 'Data Produk')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Data Produk</h4>
        <a href="{{ route('produk.create') }}" class="btn btn-primary px-4 fw-semibold">
            + TAMBAH PRODUK
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="text-uppercase text-muted small fw-semibold">
                        <th class="text-center" width="60">NO</th>
                        <th width="90">FOTO</th>
                        <th>NAMA PRODUK</th>
                        <th>KATEGORI</th>
                        <th width="160">HARGA</th>
                        <th class="text-center" width="80">STOK</th>
                        <th class="text-center" width="110">STATUS</th>
                        <th class="text-center" width="200">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $index => $produk)
                        <tr>
                            <td class="text-center text-muted">
                                {{ $produks->firstItem() + $index }}
                            </td>
                            <td class="text-center">
                                @if($produk->gambar)
                                    <img src="{{ asset('storage/' . $produk->gambar) }}"
                                         width="55" height="55"
                                         style="object-fit:cover; border-radius:6px;">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="fw-medium">{{ $produk->nama }}</td>
                            <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                            <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $produk->stok }}</td>
                            <td class="text-center">
                                @if($produk->stok > 0)
                                    <span class="badge px-3 py-2"
                                          style="background-color:#e6f4ea; color:#2e7d32; font-size:0.78rem;">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="badge px-3 py-2"
                                          style="background-color:#fdecea; color:#c62828; font-size:0.78rem;">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex flex-column align-items-center gap-1">

                                    <a href="{{ route('produk.stok', $produk->id) }}"
                                       class="btn btn-sm fw-semibold w-100"
                                       style="background-color:#3b82f6; color:#fff; border:none;">
                                        📦 STOK
                                    </a>

                                    <a href="{{ route('produk.edit', $produk->id) }}"
                                       class="btn btn-sm fw-semibold w-100"
                                       style="background-color:#f59e0b; color:#fff; border:none;">
                                        ✏️ EDIT
                                    </a>

                                    <form action="{{ route('produk.destroy', $produk->id) }}"
                                          method="POST" class="w-100">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm fw-semibold w-100"
                                                style="background-color:#ef4444; color:#fff; border:none;"
                                                onclick="return confirm('Yakin hapus produk ini?')">
                                            🗑️ HAPUS
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Belum ada produk
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $produks->links() }}</div>

</div>
@endsection