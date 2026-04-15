<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /* ======================
        ADMIN
    ======================= */

    public function index(Request $request)
    {
        $role = $request->get('role');
        
        $query = User::latest();
        
        if ($role && in_array($role, ['admin', 'pedagang', 'user'])) {
            $query->where('role', $role);
        }
        
        $users = $query->get();

        return view('users.index', compact('users', 'role'));
    }

    public function show($id)
    {
        $user = User::with('toko')->findOrFail($id);

        if ($user->province_id) {
            $user->province_name = DB::table('indonesia_provinces')->where('code', $user->province_id)->value('name');
            $user->regency_name  = DB::table('indonesia_cities')->where('code', $user->regency_id)->value('name');
            $user->district_name = DB::table('indonesia_districts')->where('code', $user->district_id)->value('name');
            $user->village_name  = DB::table('indonesia_villages')->where('code', $user->village_id)->value('name');
        }

        if ($user->toko && $user->toko->province_id) {
            $user->toko->province_name = DB::table('indonesia_provinces')->where('code', $user->toko->province_id)->value('name');
            $user->toko->regency_name  = DB::table('indonesia_cities')->where('code', $user->toko->regency_id)->value('name');
            $user->toko->district_name = DB::table('indonesia_districts')->where('code', $user->toko->district_id)->value('name');
            $user->toko->village_name  = DB::table('indonesia_villages')->where('code', $user->toko->village_id)->value('name');
        }

        return view('users.show', compact('user'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username'      => 'required|string|max:50|unique:users,username',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'role'          => 'required|in:admin,user',
            'nama_lengkap'  => 'required|string|max:100',
            'no_telp'       => 'required|string|max:20',
        ]);

        User::create([
            'username'      => $validated['username'],
            'email'         => $validated['email'],
            'password'      => Hash::make($validated['password']),
            'role'          => $validated['role'],
            'nama_lengkap'  => $validated['nama_lengkap'],
            'no_telp'       => $validated['no_telp'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'email'         => 'required|email|unique:users,email,' . $user->user_id . ',user_id',
            'nama_lengkap'  => 'required|string|max:100',
            'no_telp'       => 'required|string|max:20',
            'role'          => 'required|in:admin,user,pedagang',
            'alamat_lengkap'=> 'nullable|string',
        ]);

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'User berhasil dihapus');
    }

    /* ======================
        PROFIL (USER LOGIN)
    ======================= */

    public function profile()
    {
        $provinces = DB::table('indonesia_provinces')->orderBy('name')->get();
        return view('users.profile', [
            'user'      => Auth::user(),
            'provinces' => $provinces,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'username'          => 'required|string|max:50|unique:users,username,' . Auth::user()->user_id . ',user_id',
            'nama_lengkap'      => 'required|string|max:100',
            'no_telp'           => 'required|string|max:20',
            'alamat_lengkap'    => 'nullable|string',
            'province_id'       => 'nullable|integer',
            'regency_id'        => 'nullable|integer',
            'district_id'       => 'nullable|integer',
            'village_id'        => 'nullable|integer',
        ]);

        Auth::user()->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui');
    }
}