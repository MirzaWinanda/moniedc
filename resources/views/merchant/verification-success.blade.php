<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Berhasil - MONIEDC</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to right, #003366,#004080,#0059b3, #0073e6);
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            background: rgba(255,255,255,0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 15px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .logo {
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: #4b49ac;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .logo p {
            color: #666;
            font-size: 14px;
        }
        
        .icon {
            font-size: 80px;
            color: #28a745;
            margin-bottom: 20px;
        }
        
        .title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }
        
        .message {
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        

        
        .steps {
            background: #f8fafc;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        
        .steps h3 {
            color: #4b49ac;
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .steps ol {
            color: #666;
            line-height: 1.8;
            padding-left: 20px;
        }
        
        .steps li {
            margin-bottom: 8px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #4b49ac;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 10px;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            background: #3a3894;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .info-box {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            color: #004085;
        }
        
        .info-box h4 {
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .info-box p {
            font-size: 12px;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>MONIEDC</h1>
            <p>Monitoring EDC BSI</p>
        </div>
        
        <div class="icon">✅</div>
        
        <h2 class="title">Email Berhasil Diverifikasi!</h2>
        
        <p class="message">
            Selamat! Email Anda telah berhasil diverifikasi. Akun merchant Anda telah dibuat dan sedang menunggu approval dari admin.
        </p>
        

        
        <div class="steps">
            <h3>📋 Langkah Selanjutnya:</h3>
            <ol>
                <li><strong>Admin Review:</strong> Admin akan memeriksa data Anda dalam 1-2 hari kerja</li>
                <li><strong>Email Notifikasi:</strong> Anda akan mendapat email saat akun disetujui/ditolak</li>
                <li><strong>Login:</strong> Setelah disetujui, Anda bisa login dan melaporkan kerusakan mesin EDC</li>
                <li><strong>Monitoring:</strong> Admin dapat memantau dan mengelola laporan kerusakan</li>
            </ol>
        </div>
        
        <div class="info-box">
            <h4>ℹ️ Informasi Penting</h4>
            <p>Jika dalam 2 hari kerja belum ada kabar, silakan hubungi admin melalui email admin@moniedc.com</p>
        </div>
        
        <div style="margin-top: 30px;">
            <a href="{{ route('merchant.login') }}" class="btn">Kembali ke Login</a>
            <a href="{{ route('merchant.register') }}" class="btn btn-secondary">Daftar Merchant Lain</a>
        </div>
    </div>
</body>
</html> 