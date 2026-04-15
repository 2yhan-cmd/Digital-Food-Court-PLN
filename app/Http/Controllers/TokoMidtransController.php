<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TokoMidtrans;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class TokoMidtransController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        $toko = $user->toko;

        if (!$toko) {
            abort(404, 'Toko tidak ditemukan');
        }

        $midtrans = $toko->midtrans;

        return view('midtrans.edit', compact('midtrans'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'server_key' => 'required',
            'client_key' => 'required',
        ]);

        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        $toko = $user->toko;

        if (!$toko) {
            abort(404, 'Toko tidak ditemukan');
        }

        TokoMidtrans::updateOrCreate(
            ['toko_id' => $toko->id],
            [
                'server_key' => Crypt::encryptString($request->server_key),
                'client_key' => $request->client_key,
                'is_production' => $request->boolean('is_production'),
            ]
        );

        return back()->with('success', 'Config Midtrans berhasil disimpan.');
    }
}
