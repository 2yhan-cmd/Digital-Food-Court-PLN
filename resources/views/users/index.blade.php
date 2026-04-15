@extends('layout.admin')

@section('title', 'Daftar Semua User')

@section('content')
<div class="page-header">
    <div class="page-header-left d-flex align-items-center">
        <div class="page-header-title">
            <h5 class="m-b-10">Kelola User</h5>
        </div>
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Kelola User</li>
        </ul>
    </div>
</div>

<div class="main-content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Daftar Pengguna Sistem</h5>
                    <form action="{{ route('users.index') }}" method="GET" id="filterRoleForm">
                        <div class="dropdown">
                            <button class="btn btn-light-brand dropdown-toggle d-flex align-items-center rounded-pill px-3 py-2 btn-sm border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-filter me-2 text-primary"></i> 
                                <span class="fw-semibold text-dark me-1">
                                    {{ request('role') == 'admin' ? 'Admin' : (request('role') == 'pedagang' ? 'Pedagang' : (request('role') == 'user' ? 'User' : 'Semua Role')) }}
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="border-radius: 10px;">
                                <li><button type="submit" name="role" value="" class="dropdown-item {{ request('role') == '' ? 'bg-light text-primary fw-bold' : '' }} py-2"><i class="ti ti-users me-2"></i>Semua Role</button></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button type="submit" name="role" value="pedagang" class="dropdown-item {{ request('role') == 'pedagang' ? 'bg-light text-success fw-bold' : '' }} py-2"><i class="ti ti-shopping-cart text-success me-2"></i>Pedagang</button></li>
                                <li><button type="submit" name="role" value="user" class="dropdown-item {{ request('role') == 'user' ? 'bg-light text-primary fw-bold' : '' }} py-2"><i class="ti ti-user text-primary me-2"></i>User Biasa</button></li>
                                <li><button type="submit" name="role" value="admin" class="dropdown-item {{ request('role') == 'admin' ? 'bg-light text-danger fw-bold' : '' }} py-2"><i class="ti ti-shield-check text-danger me-2"></i>Admin</button></li>
                            </ul>
                        </div>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>No Telp</th>
                                    <th>Role</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $u)
                                <tr>
                                    <td><strong>{{ $u->username }}</strong></td>
                                    <td>{{ $u->nama_lengkap ?? '-' }}</td>
                                    <td>{{ $u->email }}</td>
                                    <td>{{ $u->no_telp ?? '-' }}</td>
                                    <td>
                                        @if($u->role === 'admin')
                                            <span class="badge bg-danger">Admin</span>
                                        @elseif($u->role === 'pedagang')
                                            <span class="badge bg-success">Pedagang</span>
                                        @else
                                            <span class="badge bg-primary">User</span>
                                        @endif
                                    </td>
                                    <td>{{ $u->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="d-flex gap-1 justify-content-center">
                                            <a href="{{ route('users.show', $u->user_id) }}" class="btn btn-sm btn-info text-white" title="Detail"><i class="feather-eye me-1"></i>Detail</a>
                                            <a href="{{ route('users.edit', $u->user_id) }}" class="btn btn-sm btn-warning text-white" title="Edit"><i class="feather-edit me-1"></i>Edit</a>
                                            <form action="{{ route('users.destroy', $u->user_id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini? Peringatan: Menghapus user akan turut menghapus data toko dan produk jika ada.');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger text-white" title="Hapus"><i class="feather-trash-2 me-1"></i>Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada user.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
