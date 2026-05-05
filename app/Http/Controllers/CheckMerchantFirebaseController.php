<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Merchant;
use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Exception\AuthException;

class CheckMerchantFirebaseController extends Controller
{
    public function checkMerchant($email)
    {
        try {
            // Cek di database lokal
            $merchant = Merchant::where('email', $email)->first();
            
            if (!$merchant) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Merchant tidak ditemukan di database lokal'
                ]);
            }
            
            // Cek di Firebase
            $firebaseAuth = app(FirebaseAuth::class);
            
            try {
                $firebaseUser = $firebaseAuth->getUserByEmail($email);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Merchant terdaftar di Firebase',
                    'local_merchant' => $merchant->only(['id', 'nama_toko', 'email']),
                    'firebase_user' => [
                        'uid' => $firebaseUser->uid,
                        'email' => $firebaseUser->email,
                        'displayName' => $firebaseUser->displayName,
                    ]
                ]);
            } catch (AuthException $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Merchant tidak terdaftar di Firebase',
                    'local_merchant' => $merchant->only(['id', 'nama_toko', 'email']),
                    'firebase_error' => $e->getMessage()
                ]);
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function registerToFirebase($email)
    {
        try {
            $merchant = Merchant::where('email', $email)->first();
            
            if (!$merchant) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Merchant tidak ditemukan'
                ]);
            }
            
            $firebaseAuth = app(FirebaseAuth::class);
            
            // Register ke Firebase
            $firebaseUser = $firebaseAuth->createUser([
                'email' => $merchant->email,
                'password' => 'temporary123', // Password sementara
                'displayName' => $merchant->nama_pemilik,
            ]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Merchant berhasil didaftarkan ke Firebase',
                'firebase_uid' => $firebaseUser->uid,
                'temporary_password' => 'temporary123'
            ]);
            
        } catch (AuthException $e) {
            if (str_contains($e->getMessage(), 'EMAIL_EXISTS')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Email sudah terdaftar di Firebase'
                ]);
            }
            
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mendaftarkan ke Firebase: ' . $e->getMessage()
            ]);
        }
    }
} 