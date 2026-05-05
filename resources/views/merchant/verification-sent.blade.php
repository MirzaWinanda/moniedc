<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Email - MONIEDC</title>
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
            max-width: 500px;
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
            font-size: 60px;
            color: #4b49ac;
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
        
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            color: #856404;
        }
        
        .warning h4 {
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .warning p {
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
        
        <div class="icon">📧</div>
        
        <h2 class="title">Email Verifikasi Telah Dikirim!</h2>
        
        <p class="message">
            Kami telah mengirim email verifikasi ke <strong>{{ session('pending_email', 'email Anda') }}</strong>. 
            Silakan cek inbox email Anda dan klik link verifikasi untuk melanjutkan pendaftaran.
        </p>
        
        <div class="steps">
            <h3>📋 Langkah Selanjutnya:</h3>
            <ol>
                <li><strong>Cek Email:</strong> Buka inbox email Anda</li>
                <li><strong>Klik Link:</strong> Klik link verifikasi dari email</li>
                <li><strong>Verifikasi:</strong> Email akan otomatis diverifikasi</li>
                <li><strong>Pending Approval:</strong> Akun akan menunggu approval admin</li>
            </ol>
        </div>
        
        <div class="info-box">
            <h4>ℹ️ Informasi Penting</h4>
            <p>• Email langsung masuk ke inbox Anda</p>
            <p>• Jika tidak ada di inbox, cek folder spam</p>
            <p>• Link verifikasi berlaku selama 10 menit</p>
            <p>• Setelah verifikasi, akun akan menunggu approval admin</p>
        </div>
        
        <div class="warning">
            <h4>⚠️ Penting!</h4>
            <p>Link verifikasi berlaku selama 10 menit. Jika tidak menerima email dalam 5 menit, cek folder spam atau daftar ulang.</p>
        </div>
        
        <div style="margin-top: 30px;">
            <a href="{{ route('merchant.login') }}" class="btn">Kembali ke Login</a>
            <a href="{{ route('merchant.register') }}" class="btn btn-secondary">Daftar Ulang</a>
            <button onclick="resendVerification()" class="btn" style="background: #28a745; margin-top: 10px;">
                🔄 Kirim Ulang Verifikasi
            </button>
        </div>
        
        <div id="resendMessage" style="display: none; margin-top: 15px; padding: 10px; border-radius: 8px; font-size: 14px;"></div>
        
        <script>
        function resendVerification() {
            const button = event.target;
            const originalText = button.innerHTML;
            
            // Disable button dan ubah text
            button.disabled = true;
            button.innerHTML = '⏳ Mengirim...';
            button.style.background = '#6c757d';
            
            // Ambil email dari session atau localStorage
            const email = localStorage.getItem('pending_verification_email') || '{{ session("pending_email") }}';
            
            if (!email) {
                showMessage('Email tidak ditemukan. Silakan daftar ulang.', 'error');
                button.disabled = false;
                button.innerHTML = originalText;
                button.style.background = '#28a745';
                return;
            }
            
            // Kirim request resend
            fetch('/merchant/resend-verification', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email: email })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage('Email verifikasi berhasil dikirim ulang! Cek inbox Anda.', 'success');
                } else {
                    showMessage(data.message || 'Gagal mengirim ulang email. Silakan coba lagi.', 'error');
                }
            })
            .catch(error => {
                showMessage('Terjadi kesalahan. Silakan coba lagi.', 'error');
            })
            .finally(() => {
                button.disabled = false;
                button.innerHTML = originalText;
                button.style.background = '#28a745';
            });
        }
        
        function showMessage(message, type) {
            const messageDiv = document.getElementById('resendMessage');
            messageDiv.innerHTML = message;
            messageDiv.style.display = 'block';
            
            if (type === 'success') {
                messageDiv.style.background = '#d4edda';
                messageDiv.style.color = '#155724';
                messageDiv.style.border = '1px solid #c3e6cb';
            } else {
                messageDiv.style.background = '#f8d7da';
                messageDiv.style.color = '#721c24';
                messageDiv.style.border = '1px solid #f5c6cb';
            }
            
            // Auto hide setelah 5 detik
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 5000);
        }
        </script>
    </div>
</body>
</html> 