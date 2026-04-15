<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class DetailProdukController extends Controller
{
    public function show($id)
    {
        $produk = Produk::with([
            'toko',
            'kategori',
            'detail',
            'ratings' => function($q) {
                $q->where('is_hidden', false)->with('user')->latest();
            },
        ])->findOrFail($id);

        return view('produk.detail', compact('produk'));
    }
}