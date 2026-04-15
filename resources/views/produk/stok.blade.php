@extends('layout.app')

@section('title', 'Kelola Stok - ' . $produk->nama)

@section('content')
<div class="container py-4" style="max-width: 600px;">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary btn-sm">← Kembali</a>
        <h5 class="fw-bold mb-0">Kelola Stok Produk</h5>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Info Produk --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            @if($produk->gambar)
                <img src="{{ asset('storage/' . $produk->gambar) }}"
                     width="70" height="70"
                     style="object-fit:cover; border-radius:8px;">
            @else
                <div style="width:70px; height:70px; background:#f3f4f6; border-radius:8px;
                            display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                    📦
                </div>
            @endif
            <div>
                <div class="fw-bold fs-6">{{ $produk->nama }}</div>
                <div class="text-muted small">{{ $produk->kategori->nama_kategori ?? '-' }}</div>
                <div class="mt-1">
                    <span class="fw-bold fs-5 text-primary">{{ $produk->stok }}</span>
                    <span class="text-muted small"> stok tersedia</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Tambah Stok --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-1">Tambah Stok</h6>
            <p class="text-muted small mb-3">
                Masukkan jumlah stok yang ingin ditambahkan. Stok akan terakumulasi otomatis.
            </p>

            <form action="{{ route('produk.tambah-stok', $produk->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stok Saat Ini</label>
                    <input type="text" class="form-control bg-light"
                           value="{{ $produk->stok }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Jumlah Tambah <span class="text-danger">*</span>
                    </label>
                    <input type="number"
                           name="jumlah"
                           id="inputJumlah"
                           class="form-control @error('jumlah') is-invalid @enderror"
                           min="1"
                           placeholder="Cth: 10"
                           required>
                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Preview total --}}
                <div class="mb-4 p-3 rounded" style="background:#f0fdf4; border:1px solid #bbf7d0;">
                    <small class="text-muted">Total stok setelah ditambah:</small>
                    <div class="fw-bold text-success fs-5" id="previewTotal">{{ $produk->stok }}</div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-bold">
                        Simpan Tambahan Stok
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@push('scripts')
<script>
    const stokSaatIni = {{ $produk->stok }};
    const inputJumlah = document.getElementById('inputJumlah');
    const previewTotal = document.getElementById('previewTotal');

    inputJumlah.addEventListener('input', function () {
        const jumlah = parseInt(this.value) || 0;
        previewTotal.innerText = stokSaatIni + jumlah;
    });
</script>
@endpush

@endsection