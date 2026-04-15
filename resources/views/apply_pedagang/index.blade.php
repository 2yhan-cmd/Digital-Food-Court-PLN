@extends('layout.user')

@section('title', 'Daftar Menjadi Pedagang')

@push('styles')
<style>
    .premium-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 10px 40px rgba(0, 33, 71, 0.08); /* Soft Navy Shadow */
        overflow: hidden;
    }
    .hero-bg-accent {
        background: radial-gradient(circle at top right, rgba(120, 190, 32, 0.1), transparent 70%),
                    radial-gradient(circle at bottom left, rgba(0, 75, 153, 0.05), transparent 70%);
        border-bottom: 1px solid rgba(0, 75, 153, 0.05);
    }
    .premium-input {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }
    .premium-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(0, 75, 153, 0.1);
        background-color: #fff !important;
    }
    .custom-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary-color), #0077b3);
        color: white;
        font-size: 1.5rem;
        margin: 0 auto;
        box-shadow: 0 5px 15px rgba(0, 75, 153, 0.2);
    }
    .btn-submit-premium {
        background: linear-gradient(135deg, var(--secondary-color), #5ea31a);
        border: none;
        border-radius: 10px;
        padding: 14px;
        font-weight: 600;
        font-size: 1.05rem;
        color: white;
        box-shadow: 0 6px 15px rgba(120, 190, 32, 0.3);
        transition: all 0.3s ease;
    }
    .btn-submit-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(120, 190, 32, 0.4);
        background: linear-gradient(135deg, #5ea31a, #4a8214);
        color: white;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert" style="border-radius: 12px; border:none; background:#ecfdf5; color:#065f46; box-shadow:0 4px 6px rgba(0,0,0,0.02);">
                    <i class="fas fa-check-circle fs-4 me-3"></i>
                    <div>
                        <strong>Berhasil!</strong><br>
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert" style="border-radius: 12px; border:none; background:#fef2f2; color:#991b1b; box-shadow:0 4px 6px rgba(0,0,0,0.02);">
                    <i class="fas fa-exclamation-circle fs-4 me-3"></i>
                    <div>
                        <strong>Gagal!</strong><br>
                        {{ session('error') }}
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card premium-card">
                <!-- Header Card -->
                <div class="card-header bg-white hero-bg-accent text-center pt-5 pb-4 border-0">
                    <div class="custom-icon-box mb-3">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3 class="fw-bold mb-2" style="color: var(--primary-color);">Buka Toko Pertamamu!</h3>
                    <p class="text-muted mb-0 mx-auto" style="max-width: 80%; font-size: 0.95rem;">
                        Jadilah bagian dari merchant pilihan kami dan temukan lebih banyak pelanggan setiap harinya.
                    </p>
                </div>

                <!-- Body Card -->
                <div class="card-body p-4 p-sm-5">
                    @if($apply)
                        @if($apply->status == 'pending')
                            <div class="text-center py-4">
                                <div class="mb-4">
                                    <i class="fas fa-hourglass-half" style="font-size: 3rem; color: #f59e0b;"></i>
                                </div>
                                <h4 class="mb-3 fw-bold" style="color:var(--primary-color);">Menunggu Persetujuan Admin</h4>
                                <p class="text-muted mb-0">Pengajuan Anda sebagai pedagang sedang ditinjau dengan saksama. Silakan kembali lagi nanti secara bertahap.</p>
                            </div>
                        @elseif($apply->status == 'approved')
                            <div class="text-center py-4">
                                <div class="mb-4">
                                    <i class="fas fa-check-circle" style="font-size: 3.5rem; color: #10b981;"></i>
                                </div>
                                <h4 class="mb-3 fw-bold" style="color:var(--primary-color);">Selamat! Pengajuan Diterima</h4>
                                <p class="text-muted mb-4">Anda sekarang sudah menjadi bagian dari ekosistem. Kelola produkmu dan buat tokomu fantastis!</p>
                                <a href="{{ route('pedagang.dashboard') }}" class="btn btn-primary px-5 py-3 fw-bold" style="border-radius: 10px;">
                                    <i class="fas fa-rocket me-2"></i> Buka Dashboard Toko
                                </a>
                            </div>
                        @elseif($apply->status == 'rejected')
                            <div class="text-center py-4">
                                <div class="mb-4">
                                    <i class="fas fa-times-circle" style="font-size: 3rem; color: #ef4444;"></i>
                                </div>
                                <h4 class="mb-3 fw-bold text-danger">Pengajuan Ditolak</h4>
                                <p class="text-muted mb-0">Maaf, pengajuan Anda sebagai pedagang saat ini belum dapat disetujui karena tidak memenuhi syarat.</p>
                            </div>
                        @endif
                    @else
                        <!-- Form Pengajuan -->
                        <form action="{{ route('apply-pedagang.store') }}" method="POST">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="nik" class="form-label fw-semibold" style="color: var(--primary-color);">NIK (No. Induk Kependudukan)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0" style="border-top-left-radius:10px; border-bottom-left-radius:10px;">
                                        <i class="far fa-id-card text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control premium-input bg-light border-0 ps-2 fw-medium text-muted" 
                                           id="nik" 
                                           name="nik" 
                                           value="{{ Auth::user()->nik }}" 
                                           readonly
                                           style="border-top-left-radius:0; border-bottom-left-radius:0;">
                                </div>
                                <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle me-1"></i> Data aman dan disinkronisasi dari profil.</small>
                            </div>

                            <div class="mb-4">
                                <label for="nama_toko" class="form-label fw-semibold" style="color: var(--primary-color);">Nama Toko Pilihanmu <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="text" 
                                           class="form-control premium-input ps-4 @error('nama_toko') is-invalid @enderror" 
                                           id="nama_toko" 
                                           name="nama_toko" 
                                           value="{{ old('nama_toko') }}" 
                                           placeholder="Cth: Nasi Goreng Gila Seto"
                                           required>
                                    @error('nama_toko')
                                        <div class="invalid-feedback ps-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-5">
                                <label for="deskripsi" class="form-label fw-semibold" style="color: var(--primary-color);">Deskripsikan Tokomu (Opsional)</label>
                                <textarea class="form-control premium-input @error('deskripsi') is-invalid @enderror" 
                                          id="deskripsi" 
                                          name="deskripsi" 
                                          rows="4" 
                                          placeholder="Jelaskan secara singkat jenis makanan dan spesialisasi yang Anda bawa untuk memikat pembeli... (min. 20 huruf)">{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback ps-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-submit-premium text-uppercase d-flex align-items-center justify-content-center gap-2">
                                    <span>Ajukan Sekarang</span>
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                            
                            <div class="text-center mt-4">
                                <small class="text-muted"><i class="fas fa-shield-alt me-1 text-success"></i> Pengajuan akan ditinjau secara manual demi kenyamanan bersama.</small>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection