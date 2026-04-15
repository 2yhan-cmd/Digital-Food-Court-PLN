<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use App\Models\TokoSetting;

class TransaksiController extends Controller
{
    // ── Pembeli: daftar pesanan saya ────────────────────────────────────────

    public function riwayat()
    {
        $transaksis = Transaksi::with(['items.produk'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('transaksi.riwayat', compact('transaksis'));
    }

    // ── Pembeli: konfirmasi pesanan sudah diterima ──────────────────────────

    public function konfirmasiTerima(Request $request, $id)
    {
        $transaksi = Transaksi::where('id', $id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['paid', 'success'])
            ->where('status_pengiriman', 'dalam_pengiriman')
            ->firstOrFail();

        $transaksi->update(['status_pengiriman' => 'diterima']);

        return back()->with('success', 'Pesanan dikonfirmasi diterima. Terima kasih!');
    }

    // ── Pedagang: daftar pesanan masuk ke toko sendiri ─────────────────────

    public function adminIndex()
    {
        $toko = TokoSetting::where('user_id', Auth::id())->firstOrFail();

        $transaksis = Transaksi::with(['items.produk', 'user'])
            ->whereHas('items.produk', function($q) use ($toko) {
                $q->where('toko_id', $toko->id);
            })
            ->latest()
            ->get();

        return view('transaksi.admin-index', compact('transaksis', 'toko'));
    }

    // ── Pedagang: update status jadi "dalam_pengiriman" ────────────────────

    public function kirim($id)
    {
        $toko = TokoSetting::where('user_id', Auth::id())->firstOrFail();

        $transaksi = Transaksi::where('id', $id)
            ->whereHas('items.produk', function($q) use ($toko) {
                $q->where('toko_id', $toko->id);
            })
            ->whereIn('status', ['paid', 'success'])
            ->where('status_pengiriman', 'menunggu')
            ->firstOrFail();

        $transaksi->update(['status_pengiriman' => 'dalam_pengiriman']);

        return back()->with('success', "Pesanan {$transaksi->order_id} berhasil diupdate ke Dalam Pengiriman.");
    }

    // ── Success page (legacy) ───────────────────────────────────────────────

    public function success(Request $request)
    {
        $orderId   = $request->order_id;
        $transaksi = Transaksi::where('order_id', $orderId)->first();

        return view('transaksi.success', compact('transaksi'));
    }
}