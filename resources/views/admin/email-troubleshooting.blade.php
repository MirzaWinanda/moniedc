@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">🔧 Email Troubleshooting Guide</h4>
                    <p class="text-muted">Panduan lengkap untuk mengatasi masalah email</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>📧 Masalah: Email Tidak Masuk</h5>
                                </div>
                                <div class="card-body">
                                    <h6>Penyebab:</h6>
                                    <ul>
                                        <li>Menggunakan <strong>log driver</strong> di development</li>
                                        <li>Konfigurasi SMTP belum diatur</li>
                                        <li>Firebase user belum dibuat</li>
                                        <li>Email masuk ke spam folder</li>
                                    </ul>
                                    
                                    <h6>Solusi:</h6>
                                    <ol>
                                        <li><strong>Cek Stored Emails:</strong> Lihat email yang tersimpan di log</li>
                                        <li><strong>Setup SMTP:</strong> Konfigurasi Gmail SMTP</li>
                                        <li><strong>Manual Verification:</strong> Gunakan link verifikasi manual</li>
                                        <li><strong>Check Spam:</strong> Cek folder spam email</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>🚀 Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <a href="{{ route('admin.stored.emails') }}" class="btn btn-primary mb-2 w-100">
                                        <i class="fas fa-inbox"></i> Lihat Stored Emails
                                    </a>
                                    <a href="{{ route('admin.email.logs') }}" class="btn btn-info mb-2 w-100">
                                        <i class="fas fa-cog"></i> Cek Email Config
                                    </a>
                                    <a href="{{ route('admin.email.logs.view') }}" class="btn btn-warning mb-2 w-100">
                                        <i class="fas fa-file-alt"></i> Lihat Email Logs
                                    </a>
                                    <a href="{{ route('admin.merchants.index') }}" class="btn btn-success mb-2 w-100">
                                        <i class="fas fa-store"></i> Approval Merchant
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>⚙️ Setup Email untuk Production</h5>
                                </div>
                                <div class="card-body">
                                    <h6>1. Gmail SMTP Setup:</h6>
                                    <pre><code>MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="MONIEDC"</code></pre>
                                    
                                    <h6>2. Gmail App Password Setup:</h6>
                                    <ol>
                                        <li>Aktifkan 2FA di Google Account</li>
                                        <li>Buka Google Account Settings</li>
                                        <li>Pilih Security → App passwords</li>
                                        <li>Generate password untuk aplikasi</li>
                                        <li>Gunakan password tersebut di .env</li>
                                    </ol>
                                    
                                    <h6>3. Test Email:</h6>
                                    <p>Setelah setup, test email dengan tombol "Test Kirim Email" di halaman Email Logs.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>📋 Alur Email Verification</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 text-center">
                                            <div class="border rounded p-3">
                                                <i class="fas fa-user-plus fa-2x text-primary mb-2"></i>
                                                <h6>1. User Daftar</h6>
                                                <small>Form pendaftaran merchant</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="border rounded p-3">
                                                <i class="fas fa-envelope fa-2x text-info mb-2"></i>
                                                <h6>2. Email Dikirim</h6>
                                                <small>Verifikasi email ke user</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="border rounded p-3">
                                                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                                <h6>3. User Verifikasi</h6>
                                                <small>Klik link verifikasi</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="border rounded p-3">
                                                <i class="fas fa-user-check fa-2x text-warning mb-2"></i>
                                                <h6>4. Admin Approval</h6>
                                                <small>Review dan approve/reject</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning mt-3">
                        <h6><i class="fas fa-exclamation-triangle"></i> Untuk Development:</h6>
                        <p>Email verification data tersimpan di log. Gunakan halaman "Stored Emails" untuk melihat dan menggunakan link verifikasi manual.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 