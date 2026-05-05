<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Exception\AuthException;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailVerificationMail;
use App\Models\EmailVerification;
use Illuminate\Support\Str;

class MerchantRegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('merchant.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'id_mesin' => 'required|numeric|digits_between:1,255',
            'alamat_toko' => 'required|string',
            'nama_pemilik' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail) {
                    $existingMerchant = \App\Models\Merchant::where('email', $value)
                        ->where('status', '!=', 'rejected')
                        ->first();
                    if ($existingMerchant) {
                        $fail('Email sudah terdaftar.');
                    }
                }
            ],
            'no_hp' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $existingMerchant = \App\Models\Merchant::where('no_hp', $value)
                        ->where('status', '!=', 'rejected')
                        ->first();
                    if ($existingMerchant) {
                        $fail('Nomor HP sudah terdaftar.');
                    }
                }
            ],
            'password' => 'required|string|min:6',
            'password_confirmation' => 'required|same:password',
        ], [
            'password_confirmation.same' => 'Konfirmasi password tidak cocok dengan password.',
            'id_mesin.numeric' => 'ID Mesin harus berupa angka.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        try {
            // 1. BUAT EMAIL VERIFICATION RECORD (TANPA FIREBASE)
            $token = 'smtp-token-' . time() . '-' . Str::random(10);
            
            // Simpan data merchant untuk approval admin
            $emailVerification = EmailVerification::create([
                'email' => $validated['email'],
                'token' => $token, // Token sederhana tanpa Firebase
                'code' => strtoupper(Str::random(6)),
                'merchant_data' => $validated,
                'expires_at' => now()->addMinutes(10),
            ]);

            \Log::info('Created EmailVerification record successfully: ' . $emailVerification->id);

            // 2. KIRIM EMAIL VIA SMTP
            try {
                // Kirim email menggunakan Laravel Mail (SMTP)
                Mail::to($validated['email'])->send(new EmailVerificationMail([
                    'token' => $emailVerification->token,
                    'code' => $emailVerification->code,
                    'verification_link' => url('/merchant/verify-email?token=' . $emailVerification->token),
                    'merchant_data' => $emailVerification->merchant_data
                ], $emailVerification->merchant_data));

                \Log::info('SMTP email verification sent successfully to: ' . $validated['email']);
                \Log::info('Verification link: ' . url('/merchant/verify-email?token=' . $emailVerification->token));
                \Log::info('Verification code: ' . $emailVerification->code);
                
            } catch (\Exception $emailException) {
                \Log::error('Failed to send SMTP email verification: ' . $emailException->getMessage());
                
                // Fallback: Simpan data untuk manual verification
                \Log::info('Fallback: Email verification data saved for manual verification');
                \Log::info('Manual verification link: ' . url('/merchant/verify-email?token=' . $emailVerification->token));
            }

            // Simpan email di session untuk resend
            session(['pending_email' => $validated['email']]);
            
            return view('merchant.verification-sent');

        } catch (AuthException $e) {
            \Log::error('Firebase Auth Exception: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Gagal mendaftar: ' . $e->getMessage()])->withInput();
        } catch (\Exception $e) {
            \Log::error('Registration error: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function verifyFirebaseEmail(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');
        
        if (!$token || !$email) {
            return redirect()->route('merchant.login')->with('error', 'Parameter verifikasi tidak valid!');
        }

        try {
            $firebaseAuth = app(FirebaseAuth::class);
            
            // Cek Firebase user
            $firebaseUser = $firebaseAuth->getUserByEmail($email);
            
            // Cek apakah email sudah diverifikasi di Firebase
            if (!$firebaseUser->emailVerified) {
                return redirect()->route('merchant.login')->with('error', 'Email belum diverifikasi di Firebase! Silakan cek email Anda dan klik link verifikasi.');
            }

            // Cari verification data berdasarkan email
            $verification = EmailVerification::where('email', $email)
                ->where('verified_at', null)
                ->first();

            if (!$verification) {
                return redirect()->route('merchant.login')->with('error', 'Data verifikasi tidak ditemukan!');
            }

            if ($verification->isExpired()) {
                return redirect()->route('merchant.login')->with('error', 'Token verifikasi telah kadaluarsa! Silakan daftar ulang.');
            }

            // Cek apakah merchant sudah ada (kecuali yang ditolak)
            $existingMerchant = \App\Models\Merchant::where('email', $email)
                ->where('status', '!=', 'rejected')
                ->first();
            if ($existingMerchant) {
                return redirect()->route('merchant.login')->with('error', 'Email sudah terdaftar!');
            }
            
            // Hapus merchant yang ditolak jika ada (untuk mengizinkan pendaftaran ulang)
            \App\Models\Merchant::where('email', $email)
                ->where('status', 'rejected')
                ->delete();

            // Simpan ke database lokal dengan status pending
            $merchantData = $verification->merchant_data;
            $merchantData['password'] = bcrypt($merchantData['password']);
            $merchantData['status'] = 'pending';
            $merchant = \App\Models\Merchant::create($merchantData);

            \Log::info('Created local merchant record from Firebase verification: ' . $merchant->id);

            // Mark verification as verified
            $verification->markAsVerified();

            // Redirect ke halaman success dengan pesan approval admin
            return view('merchant.verification-success');

        } catch (\Exception $e) {
            \Log::error('Firebase Email Verification Error: ' . $e->getMessage());
            return redirect()->route('merchant.login')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function verifyEmail(Request $request)
    {
        $token = $request->query('token');
        
        if (!$token) {
            return redirect()->route('merchant.login')->with('error', 'Token verifikasi tidak valid!');
        }

        // Cari verification berdasarkan token saja
        $verification = EmailVerification::where('token', $token)->first();

        if (!$verification) {
            return redirect()->route('merchant.login')->with('error', 'Token verifikasi tidak ditemukan!');
        }

        if ($verification->isExpired()) {
            return redirect()->route('merchant.login')->with('error', 'Token verifikasi telah kadaluarsa! Silakan daftar ulang.');
        }

        if ($verification->isVerified()) {
            return redirect()->route('merchant.login')->with('error', 'Email sudah diverifikasi sebelumnya!');
        }

        try {
            // Cek apakah email sudah ada di database lokal (kecuali yang ditolak)
            $existingMerchant = \App\Models\Merchant::where('email', $verification->merchant_data['email'])
                ->where('status', '!=', 'rejected')
                ->first();
            if ($existingMerchant) {
                return redirect()->route('merchant.login')->with('error', 'Email sudah terdaftar!');
            }
            
            // Hapus merchant yang ditolak jika ada (untuk mengizinkan pendaftaran ulang)
            \App\Models\Merchant::where('email', $verification->merchant_data['email'])
                ->where('status', 'rejected')
                ->delete();

            // Simpan ke database lokal dengan status pending (tanpa Firebase check)
            $merchantData = $verification->merchant_data;
            $merchantData['password'] = bcrypt($merchantData['password']);
            $merchantData['status'] = 'pending';
            $merchant = \App\Models\Merchant::create($merchantData);

            \Log::info('Created local merchant record: ' . $merchant->id);

            // Mark verification as verified
            $verification->markAsVerified();

            // Kirim notifikasi ke semua admin
            $admins = \App\Models\Admin::all();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\NewMerchantNotification($merchant));
            }

            // Redirect ke halaman success dengan pesan approval admin
            return view('merchant.verification-success');

        } catch (\Exception $e) {
            \Log::error('General Exception in verifyEmail: ' . $e->getMessage());
            return redirect()->route('merchant.login')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    public function resendVerification(Request $request)
    {
        try {
            $email = $request->input('email');
            
            if (!$email) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email tidak ditemukan'
                ]);
            }
            
            // Cari email verification yang belum diverifikasi
            $verification = EmailVerification::where('email', $email)
                ->where('verified_at', null)
                ->first();
            
            if (!$verification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email verification tidak ditemukan atau sudah diverifikasi'
                ]);
            }
            
            // Update expires_at ke 10 menit dari sekarang
            $verification->expires_at = now()->addMinutes(10);
            $verification->save();
            
            // Kirim email verification ulang via SMTP
            try {
                // Kirim email menggunakan Laravel Mail (SMTP)
                Mail::to($email)->send(new EmailVerificationMail([
                    'token' => $verification->token,
                    'code' => $verification->code,
                    'verification_link' => url('/merchant/verify-email?token=' . $verification->token),
                    'merchant_data' => $verification->merchant_data
                ], $verification->merchant_data));
                
                \Log::info('SMTP resend verification email sent successfully to: ' . $email);
                \Log::info('Verification link: ' . url('/merchant/verify-email?token=' . $verification->token));
                \Log::info('Verification code: ' . $verification->code);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Email verifikasi berhasil dikirim ulang'
                ]);
                
            } catch (\Exception $e) {
                \Log::error('Failed to resend SMTP verification email: ' . $e->getMessage());
                
                // Fallback: Log untuk manual verification
                \Log::info('SMTP email verification data for manual sending: ' . json_encode([
                    'email' => $email,
                    'verification_code' => $verification->code,
                    'verification_link' => url('/merchant/verify-email?token=' . $verification->token),
                    'merchant_data' => $verification->merchant_data
                ]));
                
                return response()->json([
                    'success' => true,
                    'message' => 'Email verifikasi berhasil dikirim ulang (development mode)'
                ]);
            }
            
        } catch (\Exception $e) {
            \Log::error('Resend verification error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
}
