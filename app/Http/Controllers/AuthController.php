<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;


class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
     public function redirectToGoogle()
 {
     return Socialite::driver('google')->redirect();
 }

 public function handleGoogleCallback()
 {
     try {
         $googleUser = Socialite::driver('google')->user();
         
         // Cari user berdasarkan google_id atau email
         $user = User::where('google_id', $googleUser->id)
                     ->orWhere('email', $googleUser->email)
                     ->first();

         if (!$user) {
             // Buat user baru jika belum ada
             $user = User::create([
                 'name' => $googleUser->name,
                 'email' => $googleUser->email,
                 'google_id' => $googleUser->id,
                 'password' => null, // Login dengan Google tidak butuh password lokal
                 'role' => 'user',   // Berikan role default 'user'
             ]);
         } else {
             // Jika user sudah ada tetapi belum memiliki google_id, update kolom tersebut
             if (!$user->google_id) {
                 $user->update([
                     'google_id' => $googleUser->id,
                 ]);
             }
         }

         Auth::login($user);
         return redirect()->intended('/');
         
     } catch (\Exception $e) {
         Log::error('Google login error: ' . $e->getMessage() . ' | ' . $e->getTraceAsString());
         return redirect('/login')->withErrors([
             'email' => 'Gagal masuk menggunakan Google: ' . $e->getMessage()
         ]);
     }
 }

}
