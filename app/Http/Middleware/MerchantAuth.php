<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MerchantAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('merchant')->check()) {
            $merchant = Auth::guard('merchant')->user();
            
            // Cek apakah merchant sudah diapprove oleh admin
            if ($merchant->status === 'pending') {
                Auth::guard('merchant')->logout();
                return redirect()->route('merchant.login')
                    ->with('error', 'Akun Anda masih menunggu approval dari admin. Silakan coba lagi nanti.');
            }
            
            if ($merchant->status === 'rejected') {
                Auth::guard('merchant')->logout();
                return redirect()->route('merchant.login')
                    ->with('error', 'Akun Anda telah ditolak oleh admin. Silakan hubungi administrator.');
            }
            
            return $next($request);
        }
        
        return redirect()->route('merchant.login');
    }
}