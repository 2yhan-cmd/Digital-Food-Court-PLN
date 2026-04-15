@extends('layout.app')

@section('title', 'Manajemen Rating')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">⭐ Manajemen Rating & Ulasan</h4>
        <div>
            @if(request('filter') === 'kata_kasar')
                <a href="{{ route('admin.rating.index') }}" class="btn btn-sm btn-secondary">Tampilkan Semua</a>
            @else
                <a href="{{ route('admin.rating.index', ['filter' => 'kata_kasar']) }}" class="btn btn-sm btn-danger">
                    <i class="fas fa-filter me-1"></i> Filter Kata Kasar
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius:15px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">Produk</th>
                            <th>Pembeli</th>
                            <th>Rating</th>
                            <th>Ulasan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ratings as $r)
                        <tr>
                            <td class="px-4">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $r->produk->gambar ? asset('storage/' . $r->produk->gambar) : asset('assets/images/no-image.png') }}" 
                                         style="width:40px; height:40px; border-radius:8px; object-fit:cover;" class="me-2">
                                    <span class="small fw-semibold">{{ $r->produk->nama }}</span>
                                </div>
                            </td>
                            <td>
                                <small class="fw-bold">{{ $r->user->nama_lengkap ?? $r->user->username }}</small>
                            </td>
                            <td>
                                <div class="text-warning small">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="fas fa-star {{ $i <= $r->rating ? '' : 'text-muted opacity-25' }}"></i>
                                    @endfor
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 text-muted small" style="max-width: 250px;">
                                    {{ $r->ulasan ?: '-' }}
                                </p>
                            </td>
                            <td><small>{{ $r->created_at->format('d/m/Y') }}</small></td>
                            <td>
                                @if($r->is_hidden)
                                    <span class="badge bg-danger rounded-pill">Hidden</span>
                                @else
                                    <span class="badge bg-success rounded-pill">Visible</span>
                                @endif
                            </td>
                            <td class="px-4">
                                <form action="{{ route('admin.rating.toggle', $r->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    @if($r->is_hidden)
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-eye me-1"></i> Tampilkan
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-eye-slash me-1"></i> Sembunyikan
                                        </button>
                                    @endif
                                </form>

                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#replyModal{{ $r->id }}">
                                    <i class="fas fa-reply me-1"></i> Balas
                                </button>

                                @push('modals')
                                <!-- Reply Modal -->
                                <div class="modal fade" id="replyModal{{ $r->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <form action="{{ route('admin.rating.reply', $r->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Balas Ulasan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body py-4">
                                                    <div class="mb-3">
                                                        <label class="form-label small text-muted">Ulasan Pembeli:</label>
                                                        <p class="small p-3 bg-light rounded" style="font-style: italic;">"{{ $r->ulasan }}"</p>
                                                    </div>
                                                    <div class="mb-0">
                                                        <label for="balasan" class="form-label small fw-bold">Balasan Anda:</label>
                                                        <textarea name="balasan" class="form-control border-primary-subtle" rows="4" required placeholder="Tulis balasan ramah untuk pembeli...">{{ $r->balasan }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-sm btn-primary px-3">Kirim Balasan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endpush
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada ulasan produk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $ratings->links() }}
    </div>
</div>
@endsection
