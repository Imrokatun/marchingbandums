<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    // Menampilkan halaman form "Lupa Password"
    public function showLinkRequestForm()
    {
        return view('pages.auth.passwords.email');
    }

    // Mengirim link reset ke email pengguna
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        // Hapus token lama jika ada
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Buat token baru yang acak
        $token = Str::random(64);

        // Simpan token ke database
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        // Kirim email ke pengguna
        Mail::send('pages.auth.passwords.email_template', ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reset Password Notification');
        });

        return back()->with('message', 'Kami telah mengirimkan link reset password Anda melalui email!');
    }

    // Menampilkan halaman form untuk memasukkan password baru
    public function showResetForm($token)
    {
        return view('pages.auth.passwords.reset', ['token' => $token]);
    }

    // Memproses dan menyimpan password baru
    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
            'token' => 'required|string'
        ]);

        // Cari token di database
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        // Jika token tidak ditemukan atau sudah lebih dari 60 menit
        if (!$passwordReset || Carbon::parse($passwordReset->created_at)->addMinutes(60)->isPast()) {
            return back()->withInput()->with('error', 'Token tidak valid atau sudah kedaluwarsa.');
        }

        // Update password user
        User::where('email', $request->email)->update(['password' => Hash::make($request->password)]);

        // Hapus token setelah digunakan
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/login')->with('message', 'Password Anda telah berhasil direset!');
    }
}
