<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\TokoSetting;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\ApplyPedagang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    // ── Admin ─────────────────────────────────────────────────────────────────
    public function admin()
    {
        $user = Auth::user();

        if ($user?->role !== 'admin') {
            abort(403, 'Akses ditolak. Anda bukan admin.');
        }

        $totalUsers = User::count();
        $totalToko = TokoSetting::count();
        $totalPendapatan = Transaksi::whereIn('status', ['paid', 'success'])->sum('total_harga');

        $pendingCount = ApplyPedagang::where('status', 'pending')->count();
        $pendingApplications = ApplyPedagang::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalUsers', 
            'totalToko', 
            'totalPendapatan', 
            'pendingCount', 
            'pendingApplications'
        ));
    }

    // ── Pedagang ──────────────────────────────────────────────────────────────
    public function pedagang()
    {
        $user = Auth::user();

        if ($user?->role !== 'pedagang') {
            abort(403, 'Akses ditolak. Anda bukan pedagang.');
        }

        // Ambil toko milik pedagang ini
        $toko = TokoSetting::where('user_id', $user->user_id)->first();

        // Belum punya toko → arahkan buat toko dulu
        if (! $toko) {
            return redirect()->route('toko.create')
                ->with('info', 'Silakan buat toko Anda terlebih dahulu.');
        }

        // ── Stat Cards ───────────────────────────────────────────────────────
        $totalProduk = Produk::where('toko_id', $toko->id)
            ->where('status', 1)
            ->count();

        // Hitung total penjualan hanya dari produk toko ini
        $totalPenjualan = \App\Models\TransaksiItem::whereHas('produk', function($q) use ($toko) {
                $q->where('toko_id', $toko->id);
            })
            ->whereHas('transaksi', function($q) {
                $q->whereIn('status', ['paid', 'success']);
            })
            ->selectRaw('SUM(harga * qty) as total')
            ->value('total') ?? 0;

        // Hitung total pesanan yang mengandung setidaknya satu produk dari toko ini
        $totalPesanan = Transaksi::whereHas('items.produk', function($q) use ($toko) {
                $q->where('toko_id', $toko->id);
            })->count();

        $pesananPending = Transaksi::whereHas('items.produk', function($q) use ($toko) {
                $q->where('toko_id', $toko->id);
            })
            ->where('status_pengiriman', 'menunggu')
            ->count();

        // ── Grafik 7 hari terakhir ───────────────────────────────────────────
        $grafikData = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);

            $grafikData[] = [
                'label'          => $tanggal->locale('id')->isoFormat('ddd'),
                'penjualan'      => (int) \App\Models\TransaksiItem::whereHas('produk', function($q) use ($toko) {
                                        $q->where('toko_id', $toko->id);
                                    })
                                    ->whereHas('transaksi', function($q) use ($tanggal) {
                                        $q->whereIn('status', ['paid', 'success'])
                                          ->whereDate('created_at', $tanggal);
                                    })
                                    ->selectRaw('SUM(harga * qty) as total')
                                    ->value('total'),
                'jumlah_pesanan' => (int) Transaksi::whereHas('items.produk', function($q) use ($toko) {
                                        $q->where('toko_id', $toko->id);
                                    })
                                    ->whereDate('created_at', $tanggal)
                                    ->count(),
            ];
        }

        // ── Riwayat 5 transaksi terbaru ──────────────────────────────────────
        $riwayat = Transaksi::with(['user', 'items.produk'])
            ->whereHas('items.produk', function($q) use ($toko) {
                $q->where('toko_id', $toko->id);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.pedagang', compact(
            'toko',
            'totalProduk',
            'totalPenjualan',
            'totalPesanan',
            'pesananPending',
            'grafikData',
            'riwayat'
        ));
    }

    // ── User / Landing Page ───────────────────────────────────────────────────
    public function user()
    {
        $user = Auth::user();

        // Redirect admin ke dashboard admin
        if ($user) {
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
        }

        $query = Produk::with(['toko', 'kategori', 'ratings'])
            ->where('stok', '>', 0);

        if (request()->has('kategori') && request('kategori') != '') {
            $query->where('kategori_id', request('kategori'));
        }

        if (request()->has('q') && request('q') != '') {
            $search = request('q');
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhereHas('toko', function($qt) use ($search) {
                      $qt->where('nama_toko', 'like', '%' . $search . '%');
                  });
            });
        }

        $produks = $query->latest()->get();

        // Ambil daftar kategori unik dari produk yang ada
        $kategoris = KategoriProduk::whereHas('produks')->get();

        return view('dashboard.user', compact('produks', 'kategoris'));
    }
}