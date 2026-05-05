<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - MONIEDC</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f7fa;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #4b49ac 0%, #667eea 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .content {
            padding: 30px 20px;
        }
        .verification-box {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .verification-box h3 {
            margin: 0 0 15px 0;
            color: #4b49ac;
            font-size: 18px;
        }
        .verification-link {
            background-color: #4b49ac;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin: 15px 0;
            word-break: break-all;
        }
        .verification-link:hover {
            background-color: #3a3894;
        }
        .merchant-info {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .merchant-info h3 {
            margin: 0 0 15px 0;
            color: #4b49ac;
            font-size: 18px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .info-label {
            font-weight: 600;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin: 0 10px;
        }
        .btn-primary {
            background-color: #4b49ac;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            margin: 0;
            color: #6c757d;
            font-size: 12px;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .warning h4 {
            margin: 0 0 10px 0;
            color: #856404;
            font-size: 16px;
        }
        .warning p {
            margin: 0;
            color: #856404;
            font-size: 14px;
        }
        .link-info {
            background-color: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .link-info h4 {
            margin: 0 0 10px 0;
            color: #1976d2;
            font-size: 16px;
        }
        .link-info p {
            margin: 0;
            color: #1976d2;
            font-size: 14px;
        }
        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 8px;
            }
            .content {
                padding: 20px 15px;
            }
            .info-row {
                flex-direction: column;
                margin-bottom: 12px;
            }
            .info-label {
                margin-bottom: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>MONIEDC</h1>
            <p>Monitoring EDC BSI</p>
        </div>
        
        <div class="content">
            <h2>Halo, {{ $merchantData['nama_pemilik'] }}!</h2>
            
            <p>Terima kasih telah mendaftar di sistem MONIEDC. Untuk melanjutkan proses pendaftaran, silakan klik link verifikasi di bawah ini:</p>
            
            <div class="verification-box">
                <h3>🔗 Verifikasi Email</h3>
                <p><strong>Klik link di bawah ini untuk verifikasi email Anda:</strong></p>
                <a href="{{ url('/merchant/verify-email?token=' . $verificationData['token']) }}" class="verification-link">
                    VERIFIKASI EMAIL SEKARANG
                </a>
                <p><strong>Link ini berlaku selama 24 jam</strong></p>
            </div>
            
            <div class="link-info">
                <h4>📧 Link Verifikasi</h4>
                <p>Jika tombol di atas tidak berfungsi, copy dan paste link berikut ke browser Anda:</p>
                <p style="word-break: break-all; background: #f5f5f5; padding: 10px; border-radius: 4px; font-family: monospace; font-size: 12px;">
                    {{ url('/merchant/verify-email?token=' . $verificationData['token']) }}
                </p>
            </div>
            
            <div class="merchant-info">
                <h3>📋 Data Pendaftaran</h3>
                <div class="info-row">
                    <span class="info-label">Nama Toko:</span>
                    <span class="info-value">{{ $merchantData['nama_toko'] }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama Pemilik:</span>
                    <span class="info-value">{{ $merchantData['nama_pemilik'] }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $merchantData['email'] }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">No. HP:</span>
                    <span class="info-value">{{ $merchantData['no_hp'] }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">ID Mesin:</span>
                    <span class="info-value">{{ $merchantData['id_mesin'] }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Alamat Toko:</span>
                    <span class="info-value">{{ $merchantData['alamat_toko'] }}</span>
                </div>
            </div>
            
            <div class="warning">
                <h4>⚠️ Penting!</h4>
                <p>Jika Anda tidak merasa mendaftar di MONIEDC, abaikan email ini. Link verifikasi hanya berlaku untuk keperluan pendaftaran akun merchant.</p>
            </div>
            
            <p><strong>Langkah selanjutnya setelah verifikasi:</strong></p>
            <ul>
                <li>Akun Anda akan masuk ke dalam antrian approval admin</li>
                <li>Admin akan memeriksa data Anda dalam 1-2 hari kerja</li>
                <li>Anda akan mendapat notifikasi email saat akun disetujui/ditolak</li>
                <li>Setelah disetujui, Anda bisa login dan melaporkan kerusakan mesin EDC</li>
            </ul>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} MONIEDC - Monitoring EDC BSI. Semua hak dilindungi.</p>
            <p>Email ini dikirim otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html> 