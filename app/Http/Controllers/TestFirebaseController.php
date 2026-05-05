<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Exception\AuthException;

class TestFirebaseController extends Controller
{
    protected $auth;

    public function __construct()
    {
        $this->auth = app(FirebaseAuth::class);
    }

    public function testConnection()
    {
        try {
            // Test Firebase connection
            $user = $this->auth->getUserByEmail('test@example.com');
            return response()->json(['status' => 'success', 'message' => 'Firebase connected successfully!']);
        } catch (AuthException $e) {
            // User not found is expected, but connection should work
            if (str_contains($e->getMessage(), 'No user record found')) {
                return response()->json(['status' => 'success', 'message' => 'Firebase connected! User not found (expected)']);
            }
            return response()->json(['status' => 'error', 'message' => 'Firebase connection failed: ' . $e->getMessage()]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'General error: ' . $e->getMessage()]);
        }
    }

    public function testPasswordReset()
    {
        try {
            // Test password reset email
            $this->auth->sendPasswordResetLink('test@example.com');
            return response()->json(['status' => 'success', 'message' => 'Password reset email sent successfully!']);
        } catch (AuthException $e) {
            return response()->json(['status' => 'error', 'message' => 'Password reset failed: ' . $e->getMessage()]);
        }
    }
} 