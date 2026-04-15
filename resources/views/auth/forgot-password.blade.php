@extends('layout.app')

@section('title', 'Lupa Password - Food Court PLN')

@section('content')
<div class="auth-minimal-wrapper">
    <div class="auth-minimal-inner">
        <div class="card mb-0">
            <div class="card-body">
                <div class="auth-logo mb-4">
                    <img src="{{ asset('assets/images/logo-full.svg') }}" alt="Logo" class="img-fluid" style="width: 200px; height: 70px; object-fit: contain;">
                </div>
                
                <h4 class="fw-700">Lupa Password</h4>
                <p class="font-12 text-muted">Masukkan email yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang password Anda.</p>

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

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="w-100 mt-4 pt-2">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Email Anda" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-lg btn-primary w-100">Kirim Link Reset</button>
                    </div>
                </form>

                <div class="mt-5 text-muted text-center">
                    <a href="{{ route('login') }}" class="fw-bold text-primary">Kembali ke halaman Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* CSS Tambahan sama seperti halaman login */
    .nxl-container { margin-left: 0 !important; width: 100% !important; }
    .nxl-header, .nxl-navigation { display: none !important; } 
    
    .auth-minimal-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f4f7;
    }
    .auth-minimal-inner {
        width: 100%;
        max-width: 450px;
        padding: 15px;
    }
</style>
@endpush
