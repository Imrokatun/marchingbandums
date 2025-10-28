<?php

namespace App\Http\Controllers;

use App\Models\peserta;
use App\Models\User;
use Auth;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginAuth(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required',
                'password' => 'required',
            ]);

            $user = User::where('email', '=', $credentials["email"])->first();

            if ($user && Hash::check($credentials['password'], $user->password)) {
                session()->flash('success.message', "Sukses Login!");
                Auth::loginUsingId($user->id);
                return redirect()->route('dashboardIndex');
            } else {
                throw new Exception("Email atau Password Salah", 1);
            }
        } catch (\Throwable $th) {
            session()->flash('error.message', $th->getMessage());
            return redirect()->back();
        }
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('landing');
    }

    public function changePassword(Request $request)
    {
        try {
            $user = Auth::user();
            $credentials = $request->validate([
                'oldPass' => 'required',
                'newPass' => 'required|min:8',
                'confrimPass' => 'required|min:8',
            ]);

            if ($credentials['newPass'] !== $credentials['confrimPass']) {
                throw new Exception("Password baru dan konfirmasi tidak cocok", 1);
            }

            if (Hash::check($credentials['oldPass'], $user->password)) {
                $user->password = Hash::make($credentials['newPass']);
                $user->save();
            } else {
                throw new Exception("Password saat ini salah", 1);
            }

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengubah password'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah password: ' . $th->getMessage()
            ]);
        }
    }
}
