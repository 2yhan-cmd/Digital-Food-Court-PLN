<?php

namespace App\Http\Controllers;

use App\Models\ApplyPedagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplyPedagangController extends Controller
{
    public function index()
    {
        $apply = ApplyPedagang::where('user_id', Auth::id())->first();
        return view('apply_pedagang.index', compact('apply'));
    }

    public function store(Request $request)
    {
        // Cek sudah pernah apply belum
        $existing = ApplyPedagang::where('user_id', Auth::id())->first();
        if ($existing) {
            return back()->with('error', 'Kamu sudah pernah mengajukan pendaftaran pedagang.');
        }

        $request->validate([
            'nama_toko'  => 'required|string|max:255',
            'deskripsi'  => 'nullable|string|max:1000',
        ]);

        ApplyPedagang::create([
            'user_id'   => Auth::id(),
            'nik'       => Auth::user()->nik,
            'nama_toko' => $request->nama_toko,
            'deskripsi' => $request->deskripsi,
            'status'    => 'pending',
        ]);


        return back()->with('success', 'Pengajuan berhasil dikirim! Tunggu persetujuan admin.');
    }
}