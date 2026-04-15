@extends('layout.app')

@section('title', 'Register - Food Court PLN')

@section('content')
<div class="auth-minimal-wrapper">
    <div class="auth-minimal-inner">
        <div class="card mb-0">
            <div class="card-body">
                <div class="auth-logo mb-4">
                    <img src="{{ asset('assets/images/logo-full.svg') }}" alt="Logo" class="img-fluid" style="width: 200px; height: 70px; object-fit: contain;">
                </div>
                
                <h4 class="fw-700">Daftar Akun</h4>
                <p class="font-12 text-muted">Lengkapi data di bawah untuk bergabung dengan Food Court PLN.</p>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="w-100 mt-4 pt-2">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Username" value="{{ old('username') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap" value="{{ old('nama_lengkap') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NIK (No. KTP)</label>
                        <input type="text" name="nik" class="form-control" placeholder="16 digit NIK" value="{{ old('nik') }}" maxlength="16" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control" placeholder="Contoh: 08123456789" value="{{ old('no_telp') }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ulangi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-lg btn-primary w-100">Daftar Sekarang</button>
                    </div>
                </form>

                <div class="mt-5 text-muted">
                    <span>Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="fw-bold text-primary">Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Menyembunyikan elemen dashboard agar fokus ke form register */
    .nxl-container { margin-left: 0 !important; width: 100% !important; }
    .nxl-header, .nxl-navigation { display: none !important; } 
    
    .auth-minimal-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f4f7;
        padding: 50px 0; /* Memberi ruang agar tidak mepet atas bawah di layar kecil */
    }
    .auth-minimal-inner {
        width: 100%;
        max-width: 600px; /* Sedikit lebih lebar dari login karena field lebih banyak */
        padding: 15px;
    }
    .form-control:focus {
        border-color: #485df4;
        box-shadow: none;
    }
</style>
@endpush