<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\TokoSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    private function getToko()
    {
        return TokoSetting::where('user_id', Auth::id())->first();
    }

    public function index()
    {
        $toko = $this->getToko();

        if (!$toko) {
            return redirect()->route('toko.create')
                ->with('error', 'Silakan buat toko terlebih dahulu.');
        }

        $produks = Produk::where('toko_id', $toko->id)
            ->with('kategori')
            ->latest()
            ->paginate(10);

        return view('produk.index', compact('produks'));
    }

    public function create()
    {
        $toko = $this->getToko();

        if (!$toko) {
            return redirect()->route('toko.create')
                ->with('error', 'Silakan buat toko terlebih dahulu.');
        }

        $kategoris = KategoriProduk::all();

        return view('produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $toko = $this->getToko();

        if (!$toko) {
            return redirect()->route('toko.create');
        }

        $request->validate([
            'kategori_id' => 'required|exists:kategori_produks,kategori_id',
            'nama'        => 'required|string|max:255',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['kategori_id', 'nama', 'harga', 'stok', 'deskripsi']);
        $data['toko_id'] = $toko->id;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $toko = $this->getToko();
        $produk = Produk::where('toko_id', $toko->id)->findOrFail($id);
        $kategoris = KategoriProduk::all();

        return view('produk.edit', compact('produk', 'kategoris'));
    }

public function update(Request $request, $id)
{
    $toko = $this->getToko();
    $produk = Produk::where('toko_id', $toko->id)->findOrFail($id);

    $request->validate([
        'kategori_id' => 'required|exists:kategori_produks,kategori_id',
        'nama'        => 'required|string|max:255',
        'harga'       => 'required|numeric',
        'deskripsi'   => 'nullable|string',
        'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // stok tidak ikut diupdate di sini
    $data = $request->only(['kategori_id', 'nama', 'harga', 'deskripsi']);

    if ($request->hasFile('gambar')) {
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }
        $data['gambar'] = $request->file('gambar')->store('produk', 'public');
    }

    $produk->update($data);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
}
    public function destroy($id)
    {
        $toko = $this->getToko();
        $produk = Produk::where('toko_id', $toko->id)->findOrFail($id);

        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function stok($id)
    {
        $toko = $this->getToko();
        $produk = Produk::where('toko_id', $toko->id)->with('kategori')->findOrFail($id);

        return view('produk.stok', compact('produk'));
    }

    public function tambahStok(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $toko = $this->getToko();
        $produk = Produk::where('toko_id', $toko->id)->findOrFail($id);

        $produk->increment('stok', $request->jumlah);

        return redirect()->route('produk.stok', $id)
            ->with('success', "Stok berhasil ditambah {$request->jumlah}. Total stok sekarang: {$produk->fresh()->stok}");
    }
}