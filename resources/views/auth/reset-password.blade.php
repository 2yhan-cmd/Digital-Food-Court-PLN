@extends('layout.app')

@section('title', 'Reset Password - Food Court PLN')

@section('content')
<div class="auth-minimal-wrapper">
    <div class="auth-minimal-inner">
        <div class="card mb-0">
            <div class="card-body">
                <div class="auth-logo mb-4">
                    <img src="{{ asset('assets/images/logo-full.svg') }}" alt="Logo" class="img-fluid" style="width: 200px; height: 70px; object-fit: contain;">
                </div>
                
                <h4 class="fw-700">Atur Ulang Password</h4>
                <p class="font-12 text-muted">Silakan masukkan password baru Anda.</p>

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

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="w-100 mt-4 pt-2">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email }}">
                    
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" required>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-lg btn-primary w-100">Simpan Password Baru</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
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
