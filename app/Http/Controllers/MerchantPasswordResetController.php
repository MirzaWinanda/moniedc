<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MerchantPasswordResetController extends Controller
{
    public function showForgotPasswordForm()
    {
        return view('merchant.forgot_password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        // Legacy password reset functionality
        return back()->with('error', 'Fitur ini telah diganti dengan Firebase Authentication');
    }

    public function showResetForm($token)
    {
        return view('merchant.reset_password', compact('token'));
    }

    public function resetPassword(Request $request)
    {
        // Legacy password reset functionality
        return back()->with('error', 'Fitur ini telah diganti dengan Firebase Authentication');
    }
} 