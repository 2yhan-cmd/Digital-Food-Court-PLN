@extends('layout.app')

@section('content')

<div class="container">
    <h4>Tambah Produk</h4>

    {{-- Tampilkan Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produk.store') }}" 
          method="POST" 
          enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" 
                   name="nama" 
                   class="form-control" 
                   value="{{ old('nama') }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" 
                      class="form-control">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" 
                   name="harga" 
                   class="form-control"
                   value="{{ old('harga') }}" 
                   required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" 
                   name="stok" 
                   class="form-control"
                   value="{{ old('stok') }}" 
                   required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    {{-- ✅ Fix: pakai kategori_id dan nama_kategori --}}
                    <option value="{{ $kategori->kategori_id }}" 
                            {{ old('kategori_id') == $kategori->kategori_id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" 
                   name="gambar" 
                   class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>

        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>

    </form>
</div>

@endsection