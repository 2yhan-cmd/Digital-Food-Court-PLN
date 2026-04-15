@extends('layout.app')

@section('title', 'Login - Food Court PLN')

@section('content')
<div class="auth-minimal-wrapper">
    <div class="auth-minimal-inner">
        <div class="card mb-0">
            <div class="card-body">
                <div class="auth-logo mb-4">
                    <img src="{{ asset('assets/images/logo-full.svg') }}" alt="Logo" class="img-fluid" style="width: 200px; height: 70px; object-fit: contain;">
                </div>
                
                <h4 class="fw-700">Login</h4>
                <p class="font-12 text-muted">Selamat datang kembali! Silakan masuk ke akun Anda.</p>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Error:</strong>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="w-100 mt-4 pt-2">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Username" value="{{ old('username') }}" required autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember"> Ingat Saya </label>
                        </div>
                        <a href="{{ route('password.request') }}" class="fs-11 text-primary fw-bold text-decoration-none">Lupa Password?</a>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-lg btn-primary w-100">Login</button>
                    </div>
                </form>

                <div class="mt-5 text-muted">
                    <span>Belum punya akun?</span>
                    <a href="{{ route('register') }}" class="fw-bold text-primary">Register</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* CSS Tambahan agar halaman login benar-benar di tengah (Centering) */
    .nxl-container { margin-left: 0 !important; width: 100% !important; }
    .nxl-header, .nxl-navigation { display: none !important; } /* Sembunyikan Navigasi saat Login */
    
    .auth-minimal-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f4f7; /* Warna background khas Duralux */
    }
    .auth-minimal-inner {
        width: 100%;
        max-width: 450px;
        padding: 15px;
    }
</style>
@endpush