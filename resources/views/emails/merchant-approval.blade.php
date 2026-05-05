<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Akun Merchant - MONIEDC</title>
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
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .status-approved {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-rejected {
            background-color: #fecaca;
            color: #dc2626;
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
        .admin-notes {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .admin-notes h4 {
            margin: 0 0 10px 0;
            color: #856404;
            font-size: 16px;
        }
        .admin-notes p {
            margin: 0;
            color: #856404;
            font-size: 14px;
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
            <h2>Halo, {{ $merchant->nama_pemilik }}!</h2>
            
            @if($status === 'approved')
                <div class="status-badge status-approved">
                    ✅ Akun Anda Telah Disetujui
                </div>
                <p>Selamat! Akun merchant Anda telah disetujui oleh administrator. Anda sekarang dapat mengakses sistem MONIEDC untuk melaporkan kerusakan mesin EDC.</p>
            @else
                <div class="status-badge status-rejected">
                    ❌ Akun Anda Ditolak
                </div>
                <p>Mohon maaf, akun merchant Anda tidak dapat disetujui pada saat ini. Berikut adalah detail informasi akun Anda:</p>
            @endif
            
            <div class="merchant-info">
                <h3>📋 Informasi Akun</h3>
                <div class="info-row">
                    <span class="info-label">Nama Toko:</span>
                    <span class="info-value">{{ $merchant->nama_toko }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama Pemilik:</span>
                    <span class="info-value">{{ $merchant->nama_pemilik }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $merchant->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">No. HP:</span>
                    <span class="info-value">{{ $merchant->no_hp }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">ID Mesin:</span>
                    <span class="info-value">{{ $merchant->id_mesin }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Alamat Toko:</span>
                    <span class="info-value">{{ $merchant->alamat_toko }}</span>
                </div>
            </div>
            
            @if($adminNotes)
                <div class="admin-notes">
                    <h4>📝 Catatan Administrator:</h4>
                    <p>{{ $adminNotes }}</p>
                </div>
            @endif
            
            @if($status === 'approved')
                <div class="action-buttons">
                    <a href="{{ url('/merchant/login') }}" class="btn btn-primary">Login ke Sistem</a>
                </div>
                <p><strong>Langkah selanjutnya:</strong></p>
                <ul>
                    <li>Login ke sistem menggunakan email dan password Anda</li>
                    <li>Pelajari cara membuat laporan kerusakan mesin EDC</li>
                    <li>Hubungi teknisi jika ada pertanyaan</li>
                </ul>
            @else
                <div class="action-buttons">
                    <a href="{{ url('/merchant/register') }}" class="btn btn-secondary">Daftar Ulang</a>
                </div>
                <p><strong>Jika Anda ingin mendaftar ulang:</strong></p>
                <ul>
                    <li>Pastikan semua informasi yang Anda berikan akurat</li>
                    <li>Lengkapi semua field yang diperlukan</li>
                    <li>Hubungi administrator jika ada pertanyaan</li>
                </ul>
            @endif
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} MONIEDC - Monitoring EDC BSI. Semua hak dilindungi.</p>
            <p>Email ini dikirim otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html> 