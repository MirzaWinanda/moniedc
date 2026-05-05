<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailVerificationMail;
use Illuminate\Support\Facades\Log;

class TestEmailController extends Controller
{
    public function testEmail()
    {
        try {
            // Test data
            $verificationData = [
                'token' => 'test-token-123',
                'code' => 'ABC123',
            ];
            
            $merchantData = [
                'nama_toko' => 'Toko Test',
                'nama_pemilik' => 'John Doe',
                'email' => 'test@example.com',
                'no_hp' => '08123456789',
                'id_mesin' => '123',
                'alamat_toko' => 'Jl. Test No. 123',
            ];

            // Log sebelum kirim email
            Log::info('Attempting to send test email');
            
            // Kirim email
            Mail::to('test@example.com')->send(new EmailVerificationMail($verificationData, $merchantData));
            
            // Log setelah kirim email
            Log::info('Test email sent successfully');
            
            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully',
                'mail_config' => [
                    'driver' => config('mail.default'),
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'encryption' => config('mail.mailers.smtp.encryption'),
                    'username' => config('mail.mailers.smtp.username'),
                    'from_address' => config('mail.from.address'),
                    'from_name' => config('mail.from.name'),
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to send test email: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage(),
                'mail_config' => [
                    'driver' => config('mail.default'),
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'encryption' => config('mail.mailers.smtp.encryption'),
                    'username' => config('mail.mailers.smtp.username'),
                    'from_address' => config('mail.from.address'),
                    'from_name' => config('mail.from.name'),
                ]
            ], 500);
        }
    }

    public function testMailConfig()
    {
        return response()->json([
            'mail_config' => [
                'default' => config('mail.default'),
                'smtp' => [
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'encryption' => config('mail.mailers.smtp.encryption'),
                    'username' => config('mail.mailers.smtp.username'),
                    'password' => config('mail.mailers.smtp.password') ? '***SET***' : '***NOT SET***',
                ],
                'from' => [
                    'address' => config('mail.from.address'),
                    'name' => config('mail.from.name'),
                ],
                'env_vars' => [
                    'MAIL_MAILER' => env('MAIL_MAILER'),
                    'MAIL_HOST' => env('MAIL_HOST'),
                    'MAIL_PORT' => env('MAIL_PORT'),
                    'MAIL_USERNAME' => env('MAIL_USERNAME'),
                    'MAIL_PASSWORD' => env('MAIL_PASSWORD') ? '***SET***' : '***NOT SET***',
                    'MAIL_ENCRYPTION' => env('MAIL_ENCRYPTION'),
                    'MAIL_FROM_ADDRESS' => env('MAIL_FROM_ADDRESS'),
                    'MAIL_FROM_NAME' => env('MAIL_FROM_NAME'),
                ]
            ]
        ]);
    }

    public function viewEmailLogs()
    {
        $logFile = storage_path('logs/laravel.log');
        $emailLogs = [];
        
        if (file_exists($logFile)) {
            $logContent = file_get_contents($logFile);
            $lines = explode("\n", $logContent);
            
            foreach ($lines as $line) {
                if (strpos($line, 'Attempting to send') !== false || 
                    strpos($line, 'Verification email sent') !== false ||
                    strpos($line, 'Email verification data') !== false ||
                    strpos($line, 'Failed to send email') !== false) {
                    $emailLogs[] = $line;
                }
            }
        }
        
        return response()->json([
            'log_file_exists' => file_exists($logFile),
            'log_file_path' => $logFile,
            'email_logs' => array_slice($emailLogs, -20), // Last 20 email-related logs
            'current_mail_driver' => config('mail.default'),
            'mail_config_status' => [
                'driver' => config('mail.default'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name'),
            ]
        ]);
    }

    public function getEmailSetupGuide()
    {
        return response()->json([
            'current_config' => [
                'MAIL_MAILER' => env('MAIL_MAILER', 'log'),
                'MAIL_HOST' => env('MAIL_HOST', '127.0.0.1'),
                'MAIL_PORT' => env('MAIL_PORT', '2525'),
                'MAIL_USERNAME' => env('MAIL_USERNAME'),
                'MAIL_PASSWORD' => env('MAIL_PASSWORD') ? '***SET***' : '***NOT SET***',
                'MAIL_ENCRYPTION' => env('MAIL_ENCRYPTION'),
                'MAIL_FROM_ADDRESS' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
                'MAIL_FROM_NAME' => env('MAIL_FROM_NAME', 'Laravel'),
            ],
            'setup_guide' => [
                'step1' => 'Buka file .env di root project',
                'step2' => 'Ganti konfigurasi email dengan salah satu opsi di bawah',
                'step3' => 'Jalankan: php artisan config:cache',
                'step4' => 'Test email dengan tombol "Test Kirim Email"',
            ],
            'config_options' => [
                'development_log' => [
                    'name' => 'Development (Log Driver)',
                    'description' => 'Email disimpan di log, tidak benar-benar dikirim',
                    'config' => [
                        'MAIL_MAILER=log',
                        'MAIL_HOST=127.0.0.1',
                        'MAIL_PORT=2525',
                        'MAIL_USERNAME=null',
                        'MAIL_PASSWORD=null',
                        'MAIL_ENCRYPTION=null',
                        'MAIL_FROM_ADDRESS="noreply@moniedc.com"',
                        'MAIL_FROM_NAME="MONIEDC"',
                    ]
                ],
                'gmail_smtp' => [
                    'name' => 'Gmail SMTP',
                    'description' => 'Menggunakan Gmail untuk kirim email',
                    'config' => [
                        'MAIL_MAILER=smtp',
                        'MAIL_HOST=smtp.gmail.com',
                        'MAIL_PORT=587',
                        'MAIL_USERNAME=your-email@gmail.com',
                        'MAIL_PASSWORD=your-app-password',
                        'MAIL_ENCRYPTION=tls',
                        'MAIL_FROM_ADDRESS=your-email@gmail.com',
                        'MAIL_FROM_NAME="MONIEDC"',
                    ],
                    'setup_steps' => [
                        'Aktifkan 2FA di akun Google',
                        'Buat App Password di Google Account Settings',
                        'Ganti your-email@gmail.com dengan email Anda',
                        'Ganti your-app-password dengan App Password',
                    ]
                ]
            ]
        ]);
    }
} 