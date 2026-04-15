<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'transaksi_id' => 'required|exists:transaksis,id',
            'produk_id'    => 'required|exists:produks,id',
            'rating'       => 'required|integer|min:1|max:5',
            'ulasan'       => 'nullable|string|max:500',
        ]);

        // Verifikasi apakah transaksi milik user ini dan sudah 'paid' atau 'selesai'
        $transaksi = Transaksi::where('id', $request->transaksi_id)
            ->where('user_id', Auth::user()->user_id)
            ->firstOrFail();

        // Cek apakah produk tersebut ada di transaksi ini
        $itemExists = TransaksiItem::where('transaksi_id', $transaksi->id)
            ->where('produk_id', $request->produk_id)
            ->exists();

        if (!$itemExists) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan dalam transaksi ini.');
        }

        // Cek apakah sudah pernah kasih rating untuk produk ini di transaksi ini
        $alreadyRated = Rating::where('transaksi_id', $transaksi->id)
            ->where('produk_id', $request->produk_id)
            ->where('user_id', Auth::user()->user_id)
            ->exists();

        if ($alreadyRated) {
            return redirect()->back()->with('error', 'Kamu sudah memberikan rating untuk produk ini.');
        }

        Rating::create([
            'user_id'      => Auth::user()->user_id,
            'produk_id'    => $request->produk_id,
            'transaksi_id' => $transaksi->id,
            'rating'       => $request->rating,
            'ulasan'       => $request->ulasan,
        ]);

        return redirect()->back()->with('success', 'Terima kasih atas penilaiannya!');
    }
    
    // ── Pedagang: daftar rating toko sendiri ─────────────────────────────────
    public function merchantIndex()
    {
        $tokoId = \App\Models\TokoSetting::where('user_id', Auth::id())->value('id');

        if (!$tokoId) {
            abort(403);
        }

        $query = Rating::whereHas('produk', function($q) use ($tokoId) {
            $q->where('toko_id', $tokoId);
        });

        // Filter kata kasar (opsional)
        if (request('filter') === 'kata_kasar') {
            $kataKasar = ['anjing', 'bangsat', 'goblok', 'bego', 'tolol', 'kontol', 'memek', 'asu']; // Sesuaikan listnya
            $query->where(function($q) use ($kataKasar) {
                foreach ($kataKasar as $kata) {
                    $q->orWhere('ulasan', 'like', '%'.$kata.'%');
                }
            });
        }

        $ratings = $query->with(['produk', 'user', 'transaksi'])->latest()->paginate(10);

        return view('ratings.merchant-index', compact('ratings'));
    }

    // ── Pedagang: toggle sembunyikan ulasan ───────────────────────────────────
    public function toggleVisibility($id)
    {
        $tokoId = \App\Models\TokoSetting::where('user_id', Auth::id())->value('id');

        $rating = Rating::where('id', $id)
            ->whereHas('produk', function($q) use ($tokoId) {
                $q->where('toko_id', $tokoId);
            })->firstOrFail();

        $rating->update([
            'is_hidden' => !$rating->is_hidden
        ]);

        $status = $rating->is_hidden ? 'disembunyikan' : 'ditampilkan';
        return back()->with('success', "Ulasan berhasil {$status}.");
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'balasan' => 'required|string|max:1000',
        ]);

        $tokoId = \App\Models\TokoSetting::where('user_id', Auth::id())->value('id');

        $rating = Rating::where('id', $id)
            ->whereHas('produk', function($q) use ($tokoId) {
                $q->where('toko_id', $tokoId);
            })->firstOrFail();

        $rating->update([
            'balasan' => $request->balasan
        ]);

        return back()->with('success', 'Berhasil membalas ulasan.');
    }

    public function helpful(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|in:yes,no',
        ]);

        $rating = Rating::findOrFail($id);

        if ($request->type === 'yes') {
            $rating->increment('helpful_yes');
        } else {
            $rating->increment('helpful_no');
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'yes'     => $rating->helpful_yes,
                'no'      => $rating->helpful_no,
            ]);
        }

        return back()->with('success', 'Terima kasih atas masukannya!');
    }
}
