<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class MidtransController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized');
        Config::$is3ds        = config('midtrans.is_3ds');
    }

    public function createSnapToken(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'no_telp'       => 'required|string|max:20',
            'province_code' => 'required',
            'city_code'     => 'required',
            'district_code' => 'required',
            'village_code'  => 'required',
            'alamat_lengkap'=> 'required|string',
        ]);

        $user = Auth::user();

        $keranjangs = Keranjang::with('produk')
            ->where('user_id', $user->user_id)
            ->get();

        if ($keranjangs->isEmpty()) {
            return response()->json(['error' => 'Keranjang kosong'], 400);
        }

        $total   = $keranjangs->sum(fn($k) => $k->produk->harga * $k->qty);
        $orderId = 'TJP-' . $user->user_id . '-' . time();

        $transaksi = Transaksi::create([
            'order_id'      => $orderId,
            'user_id'       => $user->user_id,
            'total_harga'   => $total,
            'nama_penerima' => $request->nama_penerima,
            'no_telp'       => $request->no_telp,
            'province_id'   => $request->province_code,
            'city_id'       => $request->city_code,
            'district_id'   => $request->district_code,
            'village_id'    => $request->village_code,
            'alamat_lengkap'=> $request->alamat_lengkap,
            'status'        => 'pending',
        ]);

        foreach ($keranjangs as $item) {
            TransaksiItem::create([
                'transaksi_id' => $transaksi->id,
                'produk_id'    => $item->produk_id,
                'nama_produk'  => $item->produk->nama,
                'harga'        => $item->produk->harga,
                'qty'          => $item->qty,
            ]);
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => $user->nama_lengkap ?? $user->username,
                'email'      => $user->email,
                'phone'      => $request->no_telp,
            ],
            'item_details' => $keranjangs->map(fn($k) => [
                'id'       => $k->produk_id,
                'price'    => $k->produk->harga,
                'quantity' => $k->qty,
                'name'     => substr($k->produk->nama, 0, 50),
            ])->toArray(),
        ];

        $snapToken = Snap::getSnapToken($params);
        $transaksi->update(['snap_token' => $snapToken]);

        return response()->json([
            'snap_token' => $snapToken,
            'order_id'   => $orderId,
        ]);
    }

    /**
     * Kurangi stok untuk setiap item transaksi
     */
    private function kurangiStok(Transaksi $transaksi)
    {
        $items = TransaksiItem::where('transaksi_id', $transaksi->id)->get();
        foreach ($items as $item) {
            Produk::where('id', $item->produk_id)
                ->where('stok', '>', 0)
                ->decrement('stok', $item->qty);
        }
    }

    public function callback(Request $request)
    {
        $notification = new Notification();

        $orderId           = $notification->order_id;
        $transactionStatus = $notification->transaction_status;
        $fraudStatus       = $notification->fraud_status;
        $paymentType       = $notification->payment_type;

        Log::info('Midtrans Callback', [
            'order_id' => $orderId,
            'status'   => $transactionStatus,
            'fraud'    => $fraudStatus,
        ]);

        $transaksi = Transaksi::where('order_id', $orderId)->first();

        if (!$transaksi) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($transactionStatus == 'capture') {
            $status = $fraudStatus == 'challenge' ? 'pending' : 'success';
        } elseif ($transactionStatus == 'settlement') {
            $status = 'success';
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $status = $transactionStatus == 'expire' ? 'expired' : 'failed';
        } elseif ($transactionStatus == 'pending') {
            $status = 'pending';
        } else {
            $status = 'pending';
        }

        $statusLama = $transaksi->status;

        $transaksi->update([
            'status'       => $status,
            'payment_type' => $paymentType,
        ]);

        // Kurangi stok hanya sekali ketika baru berubah jadi success
        if ($status === 'success' && $statusLama !== 'success') {
            $this->kurangiStok($transaksi);
            Keranjang::where('user_id', $transaksi->user_id)->delete();
        }

        return response()->json(['message' => 'OK']);
    }

    public function success(Request $request)
    {
        $orderId   = $request->query('order_id');
        $transaksi = Transaksi::with('items')->where('order_id', $orderId)->first();

        if ($transaksi && $transaksi->status === 'pending') {
            try {
                $statusResponse    = \Midtrans\Transaction::status($orderId);
                $transactionStatus = $statusResponse->transaction_status;
                $fraudStatus       = isset($statusResponse->fraud_status) ? $statusResponse->fraud_status : null;

                $newStatus = 'pending';
                if ($transactionStatus == 'capture') {
                    $newStatus = $fraudStatus == 'challenge' ? 'pending' : 'success';
                } elseif ($transactionStatus == 'settlement') {
                    $newStatus = 'success';
                } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                    $newStatus = $transactionStatus == 'expire' ? 'expired' : 'failed';
                }

                if ($newStatus !== $transaksi->status) {
                    $transaksi->update([
                        'status'       => $newStatus,
                        'payment_type' => $statusResponse->payment_type ?? $transaksi->payment_type,
                    ]);

                    // Kurangi stok hanya sekali ketika baru berubah jadi success
                    if ($newStatus === 'success') {
                        $this->kurangiStok($transaksi);
                        Keranjang::where('user_id', $transaksi->user_id)->delete();
                    }
                }
            } catch (\Exception $e) {
                Log::error('Midtrans status check error: ' . $e->getMessage());
            }
        }

        return view('transaksi.success', compact('transaksi'));
    }
}