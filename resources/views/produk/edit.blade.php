@extends('layout.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4">Edit Produk</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Nama Produk --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input type="text"
                           name="nama"
                           value="{{ old('nama', $produk->nama) }}"
                           class="form-control" required>
                </div>

                {{-- Kategori --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->kategori_id }}"
                                {{ old('kategori_id', $produk->kategori_id) == $kategori->kategori_id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga</label>
                    <input type="number"
                           name="harga"
                           value="{{ old('harga', $produk->harga) }}"
                           class="form-control" required>
                </div>

                {{-- Stok (info only, tidak bisa diedit) --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Stok Saat Ini</label>
                    <div class="d-flex align-items-center gap-3">
                        <input type="text"
                               class="form-control bg-light"
                               value="{{ $produk->stok }}"
                               disabled>
                        <a href="{{ route('produk.stok', $produk->id) }}"
                           class="btn btn-primary text-nowrap">
                            📦 Tambah Stok
                        </a>
                    </div>
                    <small class="text-muted">Untuk mengubah stok, gunakan tombol Tambah Stok.</small>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi"
                              class="form-control"
                              rows="3">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>

                {{-- Foto Saat Ini --}}
                @if($produk->gambar)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Saat Ini</label><br>
                        <img src="{{ asset('storage/' . $produk->gambar) }}"
                             width="120"
                             class="img-thumbnail">
                    </div>
                @endif

                {{-- Ganti Foto --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Ganti Foto (Opsional)</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>

            </form>
        </div>
    </div>
</div>
@endsection