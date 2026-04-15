<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // Halaman payment QRIS
    public function show($orderId)
    {
        $transaksi = Transaksi::with(['items.produk', 'toko'])
            ->where('order_id', $orderId)
            ->where('user_id', Auth::user()->user_id)
            ->firstOrFail();

        if (!in_array($transaksi->status, ['pending', 'menunggu_konfirmasi'])) {
            return redirect()->route('transaksi.riwayat')
                ->with('info', 'Transaksi ini sudah diproses.');
        }

        return view('payment.show', compact('transaksi'));
    }

    // Buyer klik "Sudah Bayar"
    public function sudahBayar($orderId)
    {
        $transaksi = Transaksi::where('order_id', $orderId)
            ->where('user_id', Auth::user()->user_id)
            ->where('status', 'pending')
            ->firstOrFail();

        $transaksi->update(['status' => 'menunggu_konfirmasi']);

        return redirect()->route('transaksi.riwayat')
            ->with('success', 'Pembayaran kamu sedang menunggu konfirmasi penjual.');
    }

    // Penjual approve pembayaran
    public function approve($orderId)
    {
        $transaksi = Transaksi::with(['toko', 'items'])
            ->where('order_id', $orderId)
            ->firstOrFail();

        // Pastikan yang approve adalah penjual toko ini
        if ($transaksi->toko->user_id !== Auth::user()->user_id) {
            abort(403);
        }

        if ($transaksi->status !== 'menunggu_konfirmasi') {
            return redirect()->back()->with('error', 'Status transaksi tidak valid untuk dikonfirmasi.');
        }

        DB::transaction(function () use ($transaksi) {
            // Kurangi stok setiap produk yang dibeli
            foreach ($transaksi->items as $item) {
                Produk::where('id', $item->produk_id)
                    ->where('stok', '>=', $item->qty)
                    ->decrement('stok', $item->qty);
            }

            $transaksi->update(['status' => 'paid']);
        });

        return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi dan stok produk telah diperbarui.');
    }

    // Penjual tolak pembayaran
    public function reject($orderId)
    {
        $transaksi = Transaksi::with('toko')
            ->where('order_id', $orderId)
            ->firstOrFail();

        if ($transaksi->toko->user_id !== Auth::user()->user_id) {
            abort(403);
        }

        if ($transaksi->status !== 'menunggu_konfirmasi') {
            return redirect()->back()->with('error', 'Status transaksi tidak valid.');
        }

        $transaksi->update(['status' => 'pending']);

        return redirect()->back()->with('success', 'Pembayaran ditolak, buyer perlu scan ulang.');
    }
}   