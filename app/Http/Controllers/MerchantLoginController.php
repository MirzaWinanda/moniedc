<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Exception\AuthException;
use Illuminate\Support\Facades\Auth;

class MerchantLoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->input('login');
        $password = $request->input('password');

        // Prioritaskan manual login dengan password check
        $merchant = \App\Models\Merchant::where('email', $login)
            ->orWhere('no_hp', $login)
            ->first();

        if ($merchant) {
            // Cek password hash
            if (\Illuminate\Support\Facades\Hash::check($password, $merchant->password)) {
                // Password match, check if approved
                if ($merchant->status === 'approved') {
                    // Login berhasil
                    Auth::guard('merchant')->login($merchant);
                    return redirect()->route('merchant.dashboard');
                } else if ($merchant->status === 'pending') {
                    return back()->withErrors(['login' => 'Akun Anda masih menunggu persetujuan admin'])->withInput();
                } else {
                    return back()->withErrors(['login' => 'Akun Anda telah ditolak oleh admin'])->withInput();
                }
            }
        }

        // Jika manual login gagal, coba Firebase sebagai fallback
        try {
            $firebaseAuth = app(FirebaseAuth::class);
            $firebaseUser = $firebaseAuth->getUserByEmail($login);
            
            if ($firebaseUser && $merchant) {
                if ($merchant->status === 'approved') {
                    Auth::guard('merchant')->login($merchant);
                    return redirect()->route('merchant.dashboard');
                }
            }
        } catch (\Exception $e) {
            // Firebase gagal, sudah dicoba manual login di atas
        }

        return back()->withErrors(['login' => 'Email/No HP atau password salah'])->withInput();
    }
}
