<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\RateLimiter;

class ForgotPasswordController extends Controller
{
    /**
     * Tampilkan form forgot password
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Proses pengiriman email reset link
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Rate limiting: 3 attempts per minute per email IP
        $key = 'forgot-password:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withInput()->with('error', "Terlalu banyak permintaan. Silakan coba lagi dalam {$seconds} detik.");
        }
        RateLimiter::hit($key, 60);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Berikan pesan sukses palsu untuk keamanan
            return back()->with('success', 'Jika email Anda terdaftar, link reset password telah dikirim ke email tersebut.');
        }

        // Hapus token lama jika ada
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        // Buat token unik
        $token = Str::random(64);

        // Masukkan token ke database
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($token),
            'created_at' => Carbon::now()
        ]);

        // Kirim email
        Mail::to($user->email)->send(new ResetPasswordMail($user->email, $token));

        return back()->with('success', 'Link reset password telah dikirim ke email Anda.');
    }

    /**
     * Tampilkan form reset password dari link email
     */
    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    /**
     * Proses reset password
     */
    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $resetRecord = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$resetRecord) {
            return back()->withInput()->with('error', 'Token reset password tidak valid atau sudah kadaluarsa.');
        }

        // Validasi expired > 1 jam
        if (Carbon::parse($resetRecord->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withInput()->with('error', 'Link reset password sudah kadaluarsa. Silakan request ulang.');
        }

        // Validasi token
        if (!Hash::check($request->token, $resetRecord->token)) {
            return back()->withInput()->with('error', 'Token reset password tidak valid.');
        }

        // Update password user
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Hapus token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password Anda berhasil diubah. Silakan login dengan password baru.');
    }
}
