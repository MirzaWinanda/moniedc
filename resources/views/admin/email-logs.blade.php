@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">📧 Email Logs (Development)</h4>
                    <p class="text-muted">Log email untuk debugging di development</p>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <a href="{{ route('test.mail.config') }}" class="btn btn-info">
                                <i class="fas fa-cog"></i> Cek Konfigurasi Email
                            </a>
                            <a href="{{ route('test.email') }}" class="btn btn-warning">
                                <i class="fas fa-paper-plane"></i> Test Kirim Email
                            </a>
                            <a href="{{ route('admin.email.logs.view') }}" class="btn btn-success">
                                <i class="fas fa-file-alt"></i> Lihat Log Email
                            </a>
                            <a href="{{ route('email.setup.guide') }}" class="btn btn-primary">
                                <i class="fas fa-book"></i> Panduan Setup Email
                            </a>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle"></i> Cara Mengatasi Email Tidak Masuk:</h5>
                        <ol>
                            <li><strong>Cek Konfigurasi Email:</strong> Klik tombol "Cek Konfigurasi Email" di atas</li>
                            <li><strong>Test Email:</strong> Klik tombol "Test Kirim Email" untuk testing</li>
                            <li><strong>Cek Log Laravel:</strong> Lihat file <code>storage/logs/laravel.log</code></li>
                            <li><strong>Konfigurasi SMTP:</strong> Pastikan setting SMTP di <code>.env</code> benar</li>
                        </ol>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>🔧 Konfigurasi Email yang Diperlukan</h5>
                                </div>
                                <div class="card-body">
                                    <pre><code>MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="MONIEDC"</code></pre>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>📋 Langkah Setup Email</h5>
                                </div>
                                <div class="card-body">
                                    <ol>
                                        <li>Buat file <code>.env</code> di root project</li>
                                        <li>Copy konfigurasi email di atas ke file <code>.env</code></li>
                                        <li>Ganti <code>your-email@gmail.com</code> dengan email Gmail Anda</li>
                                        <li>Ganti <code>your-app-password</code> dengan App Password dari Google</li>
                                        <li>Jalankan <code>php artisan config:cache</code></li>
                                        <li>Test email dengan tombol di atas</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h5>📝 Log Email Verification</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <strong>Untuk Development:</strong> Email verification data akan disimpan di log Laravel. 
                                Cek file <code>storage/logs/laravel.log</code> untuk melihat data verifikasi.
                            </div>
                            
                            <h6>Data yang Disimpan di Log:</h6>
                            <ul>
                                <li>Email tujuan</li>
                                <li>Kode verifikasi</li>
                                <li>Link verifikasi</li>
                                <li>Data merchant</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 