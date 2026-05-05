<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmailViewController extends Controller
{
    public function viewStoredEmails()
    {
        $logFile = storage_path('logs/laravel.log');
        $emails = [];
        
        if (file_exists($logFile)) {
            $logContent = file_get_contents($logFile);
            $lines = explode("\n", $logContent);
            
            $currentEmail = null;
            $inEmailContent = false;
            
            foreach ($lines as $line) {
                // Cari email verification yang tersimpan
                if (strpos($line, 'Email verification data for manual sending:') !== false) {
                    $inEmailContent = true;
                    $currentEmail = [
                        'timestamp' => '',
                        'email' => '',
                        'verification_code' => '',
                        'verification_link' => '',
                        'merchant_data' => []
                    ];
                }
                
                // Cari timestamp
                if (preg_match('/\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\] local\.INFO:/', $line, $matches)) {
                    if ($currentEmail) {
                        $currentEmail['timestamp'] = $matches[1];
                    }
                }
                
                // Cari email address
                if (strpos($line, '"email"') !== false && $currentEmail) {
                    preg_match('/"email":\s*"([^"]+)"/', $line, $matches);
                    if (isset($matches[1])) {
                        $currentEmail['email'] = $matches[1];
                    }
                }
                
                // Cari verification code
                if (strpos($line, '"verification_code"') !== false && $currentEmail) {
                    preg_match('/"verification_code":\s*"([^"]+)"/', $line, $matches);
                    if (isset($matches[1])) {
                        $currentEmail['verification_code'] = $matches[1];
                    }
                }
                
                // Cari verification link
                if (strpos($line, '"verification_link"') !== false && $currentEmail) {
                    preg_match('/"verification_link":\s*"([^"]+)"/', $line, $matches);
                    if (isset($matches[1])) {
                        $currentEmail['verification_link'] = $matches[1];
                    }
                }
                
                // Cari merchant data
                if (strpos($line, '"nama_toko"') !== false && $currentEmail) {
                    preg_match('/"nama_toko":\s*"([^"]+)"/', $line, $matches);
                    if (isset($matches[1])) {
                        $currentEmail['merchant_data']['nama_toko'] = $matches[1];
                    }
                }
                
                if (strpos($line, '"nama_pemilik"') !== false && $currentEmail) {
                    preg_match('/"nama_pemilik":\s*"([^"]+)"/', $line, $matches);
                    if (isset($matches[1])) {
                        $currentEmail['merchant_data']['nama_pemilik'] = $matches[1];
                    }
                }
                
                // Jika menemukan akhir dari email data
                if (strpos($line, ']') !== false && $inEmailContent && $currentEmail) {
                    $inEmailContent = false;
                    if ($currentEmail['email']) {
                        $emails[] = $currentEmail;
                    }
                    $currentEmail = null;
                }
            }
        }
        
        return view('admin.stored-emails', compact('emails'));
    }
    
    public function resendEmail(Request $request)
    {
        $email = $request->input('email');
        $verificationLink = $request->input('verification_link');
        
        return response()->json([
            'success' => true,
            'message' => 'Email verification link: ' . $verificationLink,
            'email' => $email,
            'manual_link' => $verificationLink
        ]);
    }
} 