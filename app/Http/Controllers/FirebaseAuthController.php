<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Exception\AuthException;
use App\Models\Merchant;
use App\Models\Technician;
use App\Models\PasswordResetToken;
use App\Mail\MerchantPasswordResetMail;
use App\Mail\TechnicianPasswordResetMail; // New mail class for technicians
use Illuminate\Support\Facades\Mail;

class FirebaseAuthController extends Controller
{
    protected $auth;

    public function __construct()
    {
        $this->auth = app(FirebaseAuth::class);
    }

    // Show forgot password form
    public function showForgotPassword()
    {
        return view('merchant.firebase_forgot_password');
    }

    // Send password reset email via Firebase
    public function sendPasswordResetEmail(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'email' => 'required|email|exists:merchants,email',
        ], [
            'email.exists' => 'Email anda belum terdaftar',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Buat token reset password
            $resetToken = PasswordResetToken::createToken($request->email);
            
            // Cari data merchant
            $merchant = Merchant::where('email', $request->email)->first();
            
            // Kirim email menggunakan SMTP Laravel
            Mail::to($request->email)->send(new MerchantPasswordResetMail([
                'token' => $resetToken->token,
                'reset_link' => url('/merchant/reset-password/' . $resetToken->token),
                'expires_at' => $resetToken->expires_at,
            ], $merchant->toArray()));
            
            \Log::info('SMTP password reset email sent successfully to: ' . $request->email);
            \Log::info('Reset link: ' . url('/merchant/reset-password/' . $resetToken->token));
            
            return back()->with('success', 'Link reset password telah dikirim ke email Anda! Cek folder inbox atau spam.');
        } catch (\Exception $e) {
            \Log::error('Password reset email error: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim email reset: ' . $e->getMessage());
        }
    }

    // Show reset password form (dipanggil dari email SMTP)
    public function showResetPassword(Request $request, $token = null)
    {
        // Jika token dari URL parameter
        if (!$token) {
            $token = $request->query('token');
        }
        
        if (!$token) {
            return redirect()->route('firebase.forgot.password')->with('error', 'Link tidak valid!');
        }

        // Cari token reset password
        $resetToken = PasswordResetToken::where('token', $token)->first();
        
        if (!$resetToken) {
            return redirect()->route('firebase.forgot.password')->with('error', 'Token tidak valid!');
        }
        
        if ($resetToken->isExpired()) {
            return redirect()->route('firebase.forgot.password')->with('error', 'Token telah kadaluarsa! Silakan minta reset password lagi.');
        }

        return view('merchant.firebase_reset_password', compact('token'));
    }

    // Reset password via SMTP token
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        try {
            // Cari token reset password
            $resetToken = PasswordResetToken::where('token', $request->token)->first();
            
            if (!$resetToken) {
                return back()->with('error', 'Token tidak valid!');
            }
            
            if ($resetToken->isExpired()) {
                return back()->with('error', 'Token telah kadaluarsa! Silakan minta reset password lagi.');
            }
            
            // Update password di database lokal
            $merchant = Merchant::where('email', $resetToken->email)->first();
            if ($merchant) {
                $merchant->password = bcrypt($request->password);
                $merchant->save();
                
                // Hapus token setelah berhasil reset
                $resetToken->delete();
                
                \Log::info('Password reset successful for merchant: ' . $merchant->email);
                
                return redirect()->route('merchant.login')->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
            } else {
                return back()->with('error', 'Merchant tidak ditemukan!');
            }
            
        } catch (\Exception $e) {
            \Log::error('Password reset error: ' . $e->getMessage());
            return back()->with('error', 'Gagal reset password: ' . $e->getMessage());
        }
    }

    // Verify password reset code
    public function verifyResetCode(Request $request)
    {
        $request->validate([
            'oobCode' => 'required',
        ]);

        try {
            $email = $this->auth->verifyPasswordResetCode($request->oobCode)->data()['email'] ?? null;
            return response()->json(['email' => $email]);
        } catch (AuthException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    // Show forgot password form for technicians
    public function showForgotPasswordTechnician()
    {
        return view('teknisi.firebase_forgot_password');
    }

    // Send password reset email via Firebase for technicians
    public function sendPasswordResetEmailTechnician(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'email' => 'required|email|exists:technicians,email',
        ], [
            'email.exists' => 'Email anda belum terdaftar',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $resetToken = PasswordResetToken::createToken($request->email);
            $technician = Technician::where('email', $request->email)->first();
            
            Mail::to($request->email)->send(new TechnicianPasswordResetMail([
                'token' => $resetToken->token,
                'reset_link' => url('/teknisi/reset-password/' . $resetToken->token),
                'expires_at' => $resetToken->expires_at,
            ], $technician->toArray()));
            
            \Log::info('SMTP password reset email sent successfully to technician: ' . $request->email);
            \Log::info('Reset link: ' . url('/teknisi/reset-password/' . $resetToken->token));
            
            return back()->with('success', 'Link reset password telah dikirim ke email Anda! Cek folder inbox atau spam.');
        } catch (\Exception $e) {
            \Log::error('Technician password reset email error: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim email reset: ' . $e->getMessage());
        }
    }

    // Show reset password form for technicians (dipanggil dari email SMTP)
    public function showResetPasswordTechnician(Request $request, $token = null)
    {
        if (!$token) {
            $token = $request->query('token');
        }
        
        if (!$token) {
            return redirect()->route('teknisi.firebase.forgot.password')->with('error', 'Link tidak valid!');
        }

        $resetToken = PasswordResetToken::where('token', $token)->first();
        
        if (!$resetToken) {
            return redirect()->route('teknisi.firebase.forgot.password')->with('error', 'Token tidak valid!');
        }
        
        if ($resetToken->isExpired()) {
            return redirect()->route('teknisi.firebase.forgot.password')->with('error', 'Token telah kadaluarsa! Silakan minta reset password lagi.');
        }

        return view('teknisi.firebase_reset_password', compact('token'));
    }

    // Reset password for technicians via SMTP token
    public function resetPasswordTechnician(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        try {
            $resetToken = PasswordResetToken::where('token', $request->token)->first();
            
            if (!$resetToken) {
                return back()->with('error', 'Token tidak valid!');
            }
            
            if ($resetToken->isExpired()) {
                return back()->with('error', 'Token telah kadaluarsa! Silakan minta reset password lagi.');
            }
            
            $technician = Technician::where('email', $resetToken->email)->first();
            if ($technician) {
                $technician->password = bcrypt($request->password);
                $technician->password_plain = $request->password; // Update plain password for consistency
                $technician->save();
                
                $resetToken->delete();
                
                \Log::info('Password reset successful for technician: ' . $technician->email);
                
                return redirect()->route('teknisi.login')->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
            } else {
                return back()->with('error', 'Teknisi tidak ditemukan!');
            }
            
        } catch (\Exception $e) {
            \Log::error('Technician password reset error: ' . $e->getMessage());
            return back()->with('error', 'Gagal reset password: ' . $e->getMessage());
        }
    }
}