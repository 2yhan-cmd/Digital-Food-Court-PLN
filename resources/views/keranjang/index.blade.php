@extends('layout.user')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">🛒 Keranjang Belanja</h4>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
            ← Lanjut Belanja
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($keranjangs->isEmpty())
        <div class="text-center py-5">
            <div style="font-size:4rem;">🛒</div>
            <p class="text-muted mt-2">Keranjang kamu masih kosong</p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary mt-2">Mulai Belanja</a>
        </div>
    @else

    {{-- Hitung status buka/tutup per toko --}}
    @php
        $groupedByToko = $keranjangs->groupBy(fn($k) => $k->produk->toko->id ?? 0);

        $tokoStatusMap = [];
        foreach ($groupedByToko as $tokoId => $items) {
            $toko = $items->first()->produk->toko;
            $isOpen = false;
            if ($toko && !empty($toko->jam_buka) && !empty($toko->jam_tutup)) {
                $now   = \Carbon\Carbon::now('Asia/Jakarta');
                $buka  = \Carbon\Carbon::createFromTimeString($toko->jam_buka,  'Asia/Jakarta');
                $tutup = \Carbon\Carbon::createFromTimeString($toko->jam_tutup, 'Asia/Jakarta');
                $isOpen = $now->between($buka, $tutup);
            }
            $tokoStatusMap[$tokoId] = [
                'isOpen'   => $isOpen,
                'jam_buka' => $toko->jam_buka ?? null,
                'nama'     => $toko->nama_toko ?? 'Toko',
            ];
        }
    @endphp

    {{-- Pilih Semua --}}
    <div class="d-flex align-items-center gap-2 mb-3 px-1">
        <input type="checkbox" id="pilih-semua" class="form-check-input mt-0"
               style="width:18px; height:18px; cursor:pointer;">
        <label for="pilih-semua" class="fw-semibold mb-0" style="cursor:pointer; font-size:0.9rem;">
            Pilih Semua
        </label>
    </div>

    <div class="row g-4">

        {{-- List Item --}}
        <div class="col-md-8">
            @foreach($groupedByToko as $tokoId => $items)
            @php
                $toko   = $items->first()->produk->toko;
                $isOpen = $tokoStatusMap[$tokoId]['isOpen'];
            @endphp

            <div class="card border-0 shadow-sm mb-3" style="border-radius:16px; overflow:hidden;">

                {{-- Header Toko --}}
                <div class="d-flex align-items-center gap-2 px-3 py-2"
                     style="background:#F8FAFF; border-bottom:1px solid #E5E7EB;">
                    <input type="checkbox"
                           class="form-check-input mt-0 checkbox-toko"
                           data-toko="{{ $tokoId }}"
                           style="width:17px; height:17px; cursor:pointer;">
                    @if($toko && $toko->logo)
                        <img src="{{ asset('storage/' . $toko->logo) }}"
                             style="width:28px; height:28px; border-radius:6px; object-fit:cover;">
                    @else
                        <span style="font-size:1.1rem;">🏪</span>
                    @endif
                    <span class="fw-semibold" style="font-size:0.9rem; color:#111827;">
                        {{ $toko->nama_toko ?? 'Toko tidak diketahui' }}
                    </span>
                    <span class="ms-1 badge"
                          style="font-size:0.68rem; padding:3px 8px; border-radius:20px;
                                 background:{{ $isOpen ? '#D1FAE5' : '#FEE2E2' }};
                                 color:{{ $isOpen ? '#065F46' : '#991B1B' }};">
                        {{ $isOpen ? '● Buka' : '● Tutup' }}
                    </span>
                </div>

                {{-- Produk --}}
                <div class="card-body p-0">
                    @foreach($items as $item)
                    <div class="d-flex align-items-center gap-3 p-3 {{ !$loop->last ? 'border-bottom' : '' }}">

                        <input type="checkbox"
                               class="form-check-input mt-0 checkbox-item flex-shrink-0"
                               data-toko="{{ $tokoId }}"
                               data-id="{{ $item->id }}"
                               data-harga="{{ $item->produk->harga * $item->qty }}"
                               data-open="{{ $isOpen ? '1' : '0' }}"
                               style="width:17px; height:17px; cursor:pointer;">

                        @if($item->produk->gambar)
                            <img src="{{ asset('storage/' . $item->produk->gambar) }}"
                                 width="72" height="72"
                                 style="object-fit:cover; border-radius:10px; flex-shrink:0;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light"
                                 style="width:72px; height:72px; border-radius:10px; flex-shrink:0; font-size:1.5rem;">
                                🛍️
                            </div>
                        @endif

                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="font-size:0.92rem;">{{ $item->produk->nama }}</div>
                            <div class="text-primary fw-semibold mt-1" style="font-size:0.88rem;">
                                Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                                <span class="text-muted fw-normal">× {{ $item->qty }}</span>
                            </div>
                        </div>

                        <div class="text-end" style="flex-shrink:0;">
                            <div class="fw-bold" style="font-size:0.92rem;">
                                Rp {{ number_format($item->produk->harga * $item->qty, 0, ',', '.') }}
                            </div>
                            <form action="{{ route('keranjang.destroy', $item->id) }}" method="POST" class="mt-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Hapus produk ini dari keranjang?')">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        {{-- Ringkasan --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius:16px; position:sticky; top:80px;">
                <h5 class="fw-bold mb-3">Ringkasan</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Produk dipilih</span>
                    <span id="label-terpilih">0 produk</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-3">
                    <span class="fw-bold">Total Harga</span>
                    <span class="fw-bold text-primary" style="font-size:1.1rem;" id="label-total">Rp 0</span>
                </div>

                <form action="{{ route('keranjang.checkout') }}" method="GET" id="form-checkout">
                    <input type="hidden" name="ids" id="input-ids" value="">
                    <button type="submit" id="btn-checkout"
                            class="btn btn-primary w-100 fw-semibold" disabled>
                        Lanjut ke Checkout →
                    </button>
                </form>

                {{-- Pesan info / notif --}}
                <div id="info-pilih" class="text-center mt-2 mb-0"
                     style="font-size:0.78rem; color:#6B7280;">
                    Pilih produk terlebih dahulu
                </div>

                <div id="notif-tutup"
                     class="align-items-start gap-2 mt-2 p-2 rounded-3"
                     style="display:none; background:#FFF7ED; border:1px solid #FED7AA;">
                    <div class="d-flex gap-2">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                             stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             style="flex-shrink:0; margin-top:2px;">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <span id="notif-tutup-text"
                              style="font-size:0.78rem; color:#92400E; line-height:1.5;"></span>
                    </div>
                </div>

            </div>
        </div>

    </div>
    @endif
</div>

<script>
    var tokoStatus = @json($tokoStatusMap ?? []);

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungTotal() {
        var checkboxes   = document.querySelectorAll('.checkbox-item:checked');
        var total        = 0;
        var ids          = [];
        var tokoTutupSet = {};

        checkboxes.forEach(function(cb) {
            total += parseInt(cb.dataset.harga);
            ids.push(cb.dataset.id);
            if (cb.dataset.open === '0') {
                var tid = cb.dataset.toko;
                if (!tokoTutupSet[tid]) tokoTutupSet[tid] = tokoStatus[tid];
            }
        });

        var jumlah   = checkboxes.length;
        var adaTutup = Object.keys(tokoTutupSet).length > 0;

        document.getElementById('label-total').textContent     = formatRupiah(total);
        document.getElementById('label-terpilih').textContent  = jumlah + ' produk';
        document.getElementById('input-ids').value             = ids.join(',');

        var btnCheckout = document.getElementById('btn-checkout');
        var infoPilih   = document.getElementById('info-pilih');
        var notifTutup  = document.getElementById('notif-tutup');
        var notifTeks   = document.getElementById('notif-tutup-text');

        if (jumlah === 0) {
            btnCheckout.disabled        = true;
            infoPilih.style.display     = 'block';
            notifTutup.style.display    = 'none';
        } else if (adaTutup) {
            btnCheckout.disabled        = true;
            infoPilih.style.display     = 'none';
            notifTutup.style.display    = 'block';

            var namaTutup = Object.values(tokoTutupSet).map(function(t) {
                var jam = t.jam_buka ? ' (buka ' + t.jam_buka.substring(0, 5).replace(':', '.') + ' WIB)' : '';
                return '"' + t.nama + '"' + jam;
            });
            notifTeks.textContent = 'Toko ' + namaTutup.join(' dan ') + ' sedang tutup. Hapus centang produk dari toko tersebut untuk melanjutkan checkout.';
        } else {
            btnCheckout.disabled        = false;
            infoPilih.style.display     = 'none';
            notifTutup.style.display    = 'none';
        }

        // Sinkron checkbox toko
        document.querySelectorAll('.checkbox-toko').forEach(function(cbToko) {
            var tid      = cbToko.dataset.toko;
            var items    = document.querySelectorAll('.checkbox-item[data-toko="' + tid + '"]');
            cbToko.checked = items.length > 0 && Array.from(items).every(function(cb) { return cb.checked; });
        });

        // Sinkron pilih semua
        var semuaItem = document.querySelectorAll('.checkbox-item');
        document.getElementById('pilih-semua').checked =
            semuaItem.length > 0 && Array.from(semuaItem).every(function(cb) { return cb.checked; });
    }

    document.getElementById('pilih-semua').addEventListener('change', function() {
        var checked = this.checked;
        document.querySelectorAll('.checkbox-item, .checkbox-toko').forEach(function(cb) { cb.checked = checked; });
        hitungTotal();
    });

    document.querySelectorAll('.checkbox-toko').forEach(function(cbToko) {
        cbToko.addEventListener('change', function() {
            var tid = this.dataset.toko;
            document.querySelectorAll('.checkbox-item[data-toko="' + tid + '"]').forEach(function(cb) {
                cb.checked = cbToko.checked;
            });
            hitungTotal();
        });
    });

    document.querySelectorAll('.checkbox-item').forEach(function(cb) {
        cb.addEventListener('change', hitungTotal);
    });
</script>

@endsection