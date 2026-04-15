@extends('layout.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Welcome Card -->
            <div class="card bg-gradient-primary text-white mb-4">
                <div class="card-body">
                    <h2 class="mb-2">Halo, {{ Auth::user()->nama_lengkap ?? 'Admin' }}!</h2>
                    <p class="mb-0">Selamat datang di Dashboard Utama Food Court PLN</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Pengguna</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalUsers) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Merchant / Toko</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalToko) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-store fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Pendapatan Platform</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pendaftaran Toko Pending</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Pending Applications -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Pendaftaran Toko Terbaru (Menunggu Persetujuan)</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Tgl Pengajuan</th>
                                    <th>Pemohon</th>
                                    <th>Nama Toko</th>
                                    <th>Catatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingApplications as $app)
                                <tr>
                                    <td>{{ $app->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <strong>{{ $app->user->nama_lengkap ?? 'N/A' }}</strong><br>
                                        <small>{{ $app->user->email ?? 'N/A' }}</small>
                                    </td>
                                    <td>{{ $app->nama_toko }}</td>
                                    <td>{{ Str::limit($app->catatan, 50) }}</td>
                                    <td>
                                        <a href="{{ route('admin.apply-pedagang.index') }}" class="btn btn-sm btn-info">Proses Pendaftaran</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">Belum ada pendaftaran toko terbaru.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($pendingCount > 5)
                    <div class="text-right mt-3">
                        <a href="{{ route('admin.apply-pedagang.index') }}" class="btn btn-sm btn-primary">Lihat Semua Data ({{ $pendingCount }})</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
