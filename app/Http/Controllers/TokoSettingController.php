<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\TokoSetting;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class TokoSettingController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $toko = TokoSetting::where('user_id', Auth::id())->first();

        if (!$toko) {
            return redirect()
                ->route('toko.create')
                ->with('info', 'Anda belum memiliki toko.');
        }

        // Ambil nama wilayah jika ada
        $toko->province_name = DB::table('indonesia_provinces')->where('code', $toko->province_id)->value('name');
        $toko->regency_name  = DB::table('indonesia_cities')->where('code', $toko->regency_id)->value('name');
        $toko->district_name = DB::table('indonesia_districts')->where('code', $toko->district_id)->value('name');
        $toko->village_name  = DB::table('indonesia_villages')->where('code', $toko->village_id)->value('name');

        return view('toko.index', ['toko' => $toko]);
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $cek = TokoSetting::where('user_id', Auth::id())->exists();

        if ($cek) {
            return redirect()->route('toko.index');
        }

        $provinces = DB::table('indonesia_provinces')->orderBy('name')->get();

        return view('toko.create', compact('provinces'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'nama_toko'       => 'required|string|max:255',
            'jam_buka'        => 'required',
            'jam_tutup'       => 'required',
            'alamat'          => 'nullable|string',
            'maps_url'        => 'nullable|url',
            'deskripsi'       => 'nullable|string',
            'logo'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'background_toko' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'no_whatsapp'     => 'nullable|string|max:20',
            'no_telepon'      => 'nullable|string|max:20',
            'instagram'       => 'nullable|string|max:100',
            'foto_qris'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'province_id'     => 'nullable|string',
            'regency_id'      => 'nullable|string',
            'district_id'     => 'nullable|string',
            'village_id'      => 'nullable|string',
            'latitude'        => 'nullable|numeric',
            'longitude'       => 'nullable|numeric',
        ]);

        $data = new TokoSetting();
        $data->user_id     = Auth::id();
        $data->nama_toko   = $request->nama_toko;
        $data->jam_buka    = $request->jam_buka;
        $data->jam_tutup   = $request->jam_tutup;
        $data->alamat      = $request->alamat;
        $data->maps_url    = $request->maps_url;
        $data->deskripsi   = $request->deskripsi;
        $data->no_whatsapp = $request->no_whatsapp;
        $data->no_telepon  = $request->no_telepon;
        $data->instagram   = $request->instagram;
        
        $data->province_id = $request->province_id;
        $data->regency_id  = $request->regency_id;
        $data->district_id = $request->district_id;
        $data->village_id  = $request->village_id;
        $data->latitude    = $request->latitude;
        $data->longitude   = $request->longitude;

        if ($request->hasFile('logo')) {
            $data->logo = $request->file('logo')->store('logo-toko', 'public');
        }

        if ($request->hasFile('background_toko')) {
            $data->background_toko = $request->file('background_toko')->store('background-toko', 'public');
        }

        if ($request->hasFile('foto_qris')) {
            $data->foto_qris = $request->file('foto_qris')->store('qris', 'public');
        }

        $data->save();

        return redirect()
            ->route('toko.index')
            ->with('success', 'Toko berhasil dibuat.');
    }

    public function edit()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $toko = TokoSetting::where('user_id', Auth::id())->firstOrFail();
        $provinces = DB::table('indonesia_provinces')->orderBy('name')->get();

        return view('toko.edit', compact('toko', 'provinces'));
    }

    public function update(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $toko = TokoSetting::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'nama_toko'       => 'required|string|max:255',
            'jam_buka'        => 'required',
            'jam_tutup'       => 'required',
            'alamat'          => 'nullable|string',
            'maps_url'        => 'nullable|url',
            'deskripsi'       => 'nullable|string',
            'logo'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'background_toko' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'no_whatsapp'     => 'nullable|string|max:20',
            'no_telepon'      => 'nullable|string|max:20',
            'instagram'       => 'nullable|string|max:100',
            'foto_qris'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'province_id'     => 'nullable|string',
            'regency_id'      => 'nullable|string',
            'district_id'     => 'nullable|string',
            'village_id'      => 'nullable|string',
            'latitude'        => 'nullable|numeric',
            'longitude'       => 'nullable|numeric',
        ]);

        $toko->nama_toko   = $request->nama_toko;
        $toko->jam_buka    = $request->jam_buka;
        $toko->jam_tutup   = $request->jam_tutup;
        $toko->alamat      = $request->alamat;
        $toko->maps_url    = $request->maps_url;
        $toko->deskripsi   = $request->deskripsi;
        $toko->no_whatsapp = $request->no_whatsapp;
        $toko->no_telepon  = $request->no_telepon;
        $toko->instagram   = $request->instagram;

        $toko->province_id = $request->province_id;
        $toko->regency_id  = $request->regency_id;
        $toko->district_id = $request->district_id;
        $toko->village_id  = $request->village_id;
        $toko->latitude    = $request->latitude;
        $toko->longitude   = $request->longitude;

        if ($request->hasFile('logo')) {
            if ($toko->logo && Storage::disk('public')->exists($toko->logo)) {
                Storage::disk('public')->delete($toko->logo);
            }
            $toko->logo = $request->file('logo')->store('logo-toko', 'public');
        }

        if ($request->hasFile('background_toko')) {
            if ($toko->background_toko && Storage::disk('public')->exists($toko->background_toko)) {
                Storage::disk('public')->delete($toko->background_toko);
            }
            $toko->background_toko = $request->file('background_toko')->store('background-toko', 'public');
        }

        // Hapus foto QRIS jika checkbox dicentang
        if ($request->hapus_foto_qris && $toko->foto_qris) {
            if (Storage::disk('public')->exists($toko->foto_qris)) {
                Storage::disk('public')->delete($toko->foto_qris);
            }
            $toko->foto_qris = null;
        }

        // Upload foto QRIS baru
        if ($request->hasFile('foto_qris')) {
            if ($toko->foto_qris && Storage::disk('public')->exists($toko->foto_qris)) {
                Storage::disk('public')->delete($toko->foto_qris);
            }
            $toko->foto_qris = $request->file('foto_qris')->store('qris', 'public');
        }

        $toko->save();

        return redirect()
            ->route('toko.index')
            ->with('success', 'Toko berhasil diperbarui.');
    }

    public function profil($id)
    {
        $toko = TokoSetting::findOrFail($id);
        
        // Ambil nama wilayah jika ada
        $toko->province_name = DB::table('indonesia_provinces')->where('code', $toko->province_id)->value('name');
        $toko->regency_name  = DB::table('indonesia_cities')->where('code', $toko->regency_id)->value('name');
        $toko->district_name = DB::table('indonesia_districts')->where('code', $toko->district_id)->value('name');
        $toko->village_name  = DB::table('indonesia_villages')->where('code', $toko->village_id)->value('name');

        $produk = Produk::where('toko_id', $toko->id)
                    ->where('stok', '>', 0)
                    ->latest()
                    ->get();

        return view('toko.profil', compact('toko', 'produk'));
    }
}