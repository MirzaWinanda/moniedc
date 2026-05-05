<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Password Merchant</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 25px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reset Password Merchant</h1>
        <p>Anda telah meminta reset password untuk akun merchant Anda</p>
    </div>
    
    <div class="content">
        <p>Halo,</p>
        
        <p>Kami menerima permintaan untuk mereset password akun merchant Anda. Jika Anda tidak melakukan permintaan ini, Anda dapat mengabaikan email ini.</p>
        
        <p>Untuk mereset password Anda, silakan klik tombol di bawah ini:</p>
        
        <div style="text-align: center;">
            <a href="{{ $resetData['reset_link'] }}" class="button">
                Reset Password
            </a>
        </div>
        
        <p>Atau Anda dapat menyalin link berikut ke browser Anda:</p>
        <p style="word-break: break-all; background: #e9ecef; padding: 10px; border-radius: 5px;">
            {{ $resetData['reset_link'] }}
        </p>
        
        <p><strong>Link ini akan kadaluarsa dalam 24 jam.</strong></p>
        
        <p>Jika Anda tidak meminta reset password, tidak ada tindakan yang diperlukan.</p>
        
        <p>Terima kasih,<br>
        Tim Moniedc</p>
    </div>
    
    <div class="footer">
        <p>Email ini dikirim secara otomatis. Mohon tidak membalas email ini.</p>
        <p>&copy; {{ date('Y') }} Moniedc. All rights reserved.</p>
    </div>
</body>
</html> 