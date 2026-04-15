<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KeranjangController extends Controller
{
    public function index()
    {
        session()->forget('keranjang_baru');

        $keranjangs = Keranjang::with('produk.toko')
            ->where('user_id', Auth::user()->user_id)
            ->get();

        $total = $keranjangs->sum(fn($k) => $k->produk->harga * $k->qty);

        return view('keranjang.index', compact('keranjangs', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'qty'       => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($request->qty > $produk->stok) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi.');
        }

        if ($produk->toko && $produk->toko->user_id == Auth::user()->user_id) {
            return redirect()->back()->with('error', 'Anda tidak dapat membeli produk dari toko Anda sendiri.');
        }

        $existing = Keranjang::where('user_id', Auth::user()->user_id)
            ->where('produk_id', $request->produk_id)
            ->first();

        if ($existing) {
            $existing->update(['qty' => $existing->qty + $request->qty]);
        } else {
            Keranjang::create([
                'user_id'   => Auth::user()->user_id,
                'produk_id' => $request->produk_id,
                'qty'       => $request->qty,
            ]);
        }

        session(['keranjang_baru' => true]);

        if ($request->checkout_langsung) {
            return redirect()->route('keranjang.checkout');
        }

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function destroy($id)
    {
        Keranjang::where('id', $id)
            ->where('user_id', Auth::user()->user_id)
            ->delete();

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $query = Keranjang::with('produk.toko')
            ->where('user_id', Auth::user()->user_id);

        if ($request->filled('ids')) {
            $ids = explode(',', $request->ids);
            $ids = array_filter(array_map('intval', $ids));
            $query->whereIn('id', $ids);
        }

        $keranjangs = $query->get();

        if ($keranjangs->isEmpty()) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Pilih produk terlebih dahulu.');
        }

        // Validasi: semua produk harus dari toko yang sama
        $tokoIds = $keranjangs->pluck('produk.toko_id')->unique();
        if ($tokoIds->count() > 1) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Checkout hanya bisa dilakukan untuk produk dari 1 toko sekaligus.');
        }

        $total = $keranjangs->sum(fn($k) => $k->produk->harga * $k->qty);

        $user = Auth::user();

        // Load all provinces
        $provinces = DB::table('indonesia_provinces')->orderBy('name')->get(['code', 'name']);

        // Pre-load dropdown options based on saved address
        $cities    = $user->province_id ? DB::table('indonesia_cities')
            ->where('province_code', $user->province_id)->orderBy('name')->get(['code', 'name']) : collect();
        $districts = $user->regency_id ? DB::table('indonesia_districts')
            ->where('city_code', $user->regency_id)->orderBy('name')->get(['code', 'name']) : collect();
        $villages  = $user->district_id ? DB::table('indonesia_villages')
            ->where('district_code', $user->district_id)->orderBy('name')->get(['code', 'name']) : collect();

        return view('keranjang.checkout', compact('keranjangs', 'total', 'provinces', 'cities', 'districts', 'villages'));
    }

    public function prosesCheckout(Request $request)
    {
        $request->validate([
            'nama_penerima'  => 'required|string|max:255',
            'no_telp'        => 'required|string|max:20',
            'province_code'  => 'required|string',
            'city_code'      => 'required|string',
            'district_code'  => 'required|string',
            'village_code'   => 'required|string',
            'alamat_lengkap' => 'required|string',
            'keranjang_ids'  => 'required|string',
        ]);

        $ids        = array_filter(array_map('intval', explode(',', $request->keranjang_ids)));
        $keranjangs = Keranjang::with('produk.toko')
            ->where('user_id', Auth::user()->user_id)
            ->whereIn('id', $ids)
            ->get();

        if ($keranjangs->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang kosong.');
        }

        // Validasi 1 toko
        $tokoIds = $keranjangs->pluck('produk.toko_id')->unique();
        if ($tokoIds->count() > 1) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Checkout hanya bisa dilakukan untuk produk dari 1 toko sekaligus.');
        }

        // Ambil nama wilayah
        $province = DB::table('indonesia_provinces')->where('code', $request->province_code)->first();
        $city     = DB::table('indonesia_cities')->where('code', $request->city_code)->first();
        $district = DB::table('indonesia_districts')->where('code', $request->district_code)->first();
        $village  = DB::table('indonesia_villages')->where('code', $request->village_code)->first();

        $total = $keranjangs->sum(fn($k) => $k->produk->harga * $k->qty);

        DB::beginTransaction();
        try {
            $transaksi = Transaksi::create([
                'order_id'       => 'ORD-' . strtoupper(Str::random(10)),
                'user_id'        => Auth::user()->user_id,
                'toko_id'        => $tokoIds->first(),
                'total_harga'    => $total,
                'nama_penerima'  => $request->nama_penerima,
                'no_telp'        => $request->no_telp,
                'province_id'    => $request->province_code,
                'province_name'  => $province->name ?? '',
                'city_id'        => $request->city_code,
                'city_name'      => $city->name ?? '',
                'district_id'    => $request->district_code,
                'district_name'  => $district->name ?? '',
                'village_id'     => $request->village_code,
                'village_name'   => $village->name ?? '',
                'alamat_lengkap' => $request->alamat_lengkap,
                'status'         => 'pending',
            ]);

foreach ($keranjangs as $item) {
    TransaksiItem::create([
        'transaksi_id' => $transaksi->id,
        'produk_id'    => $item->produk_id,
        'nama_produk'  => $item->produk->nama,
        'qty'          => $item->qty,
        'harga'        => $item->produk->harga,
    ]);
}

            Keranjang::whereIn('id', $ids)->delete();

            // Simpan alamat ke profil user supaya checkout berikutnya otomatis terisi
            Auth::user()->update([
                'province_id'    => $request->province_code,
                'regency_id'     => $request->city_code,
                'district_id'    => $request->district_code,
                'village_id'     => $request->village_code,
                'alamat_lengkap' => $request->alamat_lengkap,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }

        return redirect()->route('payment.show', $transaksi->order_id);
    }
}