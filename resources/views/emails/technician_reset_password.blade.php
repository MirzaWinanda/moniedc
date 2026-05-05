<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #eeeeee;
        }
        .header h1 {
            margin: 0;
            color: #333333;
        }
        .content {
            padding: 20px 0;
            line-height: 1.6;
            color: #555555;
        }
        .content p {
            margin-bottom: 10px;
        }
        .button-container {
            text-align: center;
            padding: 20px 0;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eeeeee;
            font-size: 12px;
            color: #aaaaaa;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Reset Password Akun Teknisi Anda</h1>
        </div>
        <div class="content">
            <p>Halo {{ $technician_name }},</p>
            <p>Anda menerima email ini karena kami menerima permintaan reset password untuk akun teknisi Anda.</p>
            <p>Silakan klik tombol di bawah ini untuk mereset password Anda:</p>
            <div class="button-container">
                <a href="{{ $reset_link }}" class="button">Reset Password</a>
            </div>
            <p>Link reset password ini akan kadaluarsa pada {{ $expires_at->format('d M Y H:i') }} WIB.</p>
            <p>Jika Anda tidak meminta reset password, Anda bisa mengabaikan email ini.</p>
            <p>Terima kasih,</p>
            <p>Tim Moniedc</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Moniedc. All rights reserved.</p>
        </div>
    </div>
</body>
</html>