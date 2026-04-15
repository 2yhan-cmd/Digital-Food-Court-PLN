<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    public function loginForm()
    {
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // cek user ada atau tidak
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->withErrors([
                'login' => 'Username tidak ditemukan',
            ])->withInput();
        }

        // cek password
        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'login' => 'Password salah',
            ])->withInput();
        }

        // regenerate session (WAJIB)
        $request->session()->regenerate();

        $role = Auth::user()->role;

        return match ($role) {
            'admin'     => redirect()->route('admin.dashboard'),
            'pedagang'  => redirect()->route('pedagang.dashboard'),
            default     => redirect()->route('dashboard'),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        $request->validate([
            'username'      => 'required|unique:users,username',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6|confirmed',
            'nik'           => 'required|numeric|digits:16|unique:users,nik',
            'nama_lengkap'  => 'required',
            'no_telp'       => 'required',
        ]);

        $user = User::create([
            'username'      => $request->username,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => 'user',
            'nik'           => $request->nik,
            'nama_lengkap'  => $request->nama_lengkap,
            'no_telp'       => $request->no_telp,
        ]);

        // Auto Login
        Auth::login($user);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Registrasi berhasil, selamat datang!');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}