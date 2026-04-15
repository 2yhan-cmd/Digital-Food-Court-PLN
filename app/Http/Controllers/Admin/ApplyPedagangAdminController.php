<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplyPedagang;
use App\Models\User;
use Illuminate\Http\Request;

class ApplyPedagangAdminController extends Controller
{
    public function index()
    {
        $applies = ApplyPedagang::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.apply_pedagang.index', compact('applies'));
    }

    public function approve($id)
    {
        $apply = ApplyPedagang::findOrFail($id);
        
        // Update status pendaftaran
        $apply->update(['status' => 'approved']);

        // Update role user menjadi pedagang
        $user = User::findOrFail($apply->user_id);
        $user->update(['role' => 'pedagang']);

        return back()->with('success', 'Pendaftaran berhasil disetujui. User sekarang menjadi Pedagang.');
    }

    public function reject($id)
    {
        $apply = ApplyPedagang::findOrFail($id);
        $apply->update(['status' => 'rejected']);

        return back()->with('success', 'Pendaftaran berhasil ditolak.');
    }
}
