@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">📧 Stored Email Verifications</h4>
                    <p class="text-muted">Email verification yang tersimpan di log (Development Mode)</p>
                </div>
                <div class="card-body">
                    @if(count($emails) > 0)
                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle"></i> Informasi Penting</h5>
                            <p>Karena menggunakan <strong>log driver</strong>, email tidak benar-benar dikirim ke user. 
                            Berikut adalah data email verification yang tersimpan di log:</p>
                        </div>
                        
                        @foreach($emails as $index => $email)
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5>Email #{{ $index + 1 }} - {{ $email['email'] }}</h5>
                                <small class="text-muted">{{ $email['timestamp'] }}</small>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>📋 Data Merchant:</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Nama Toko:</strong> {{ $email['merchant_data']['nama_toko'] ?? 'N/A' }}</li>
                                            <li><strong>Nama Pemilik:</strong> {{ $email['merchant_data']['nama_pemilik'] ?? 'N/A' }}</li>
                                            <li><strong>Email:</strong> {{ $email['email'] }}</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>🔐 Verification Data:</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Kode Verifikasi:</strong> <code>{{ $email['verification_code'] }}</code></li>
                                            <li><strong>Link Verifikasi:</strong></li>
                                            <li><a href="{{ $email['verification_link'] }}" target="_blank" class="btn btn-sm btn-primary">
                                                <i class="fas fa-external-link-alt"></i> Klik untuk Verifikasi
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <button class="btn btn-success btn-sm" onclick="copyVerificationLink('{{ $email['verification_link'] }}')">
                                        <i class="fas fa-copy"></i> Copy Link
                                    </button>
                                    <button class="btn btn-info btn-sm" onclick="showEmailContent('{{ $email['email'] }}', '{{ $email['verification_code'] }}')">
                                        <i class="fas fa-envelope"></i> Lihat Email Content
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-exclamation-triangle"></i> Cara Menggunakan:</h6>
                            <ol>
                                <li>Copy link verifikasi di atas</li>
                                <li>Kirim manual ke email user</li>
                                <li>Atau klik link untuk verifikasi langsung</li>
                                <li>Setelah verifikasi, user akan masuk ke antrian approval admin</li>
                            </ol>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5>Tidak ada email verification tersimpan</h5>
                            <p class="text-muted">Belum ada user yang mendaftar atau email verification belum diproses.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk menampilkan email content -->
<div class="modal fade" id="emailContentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📧 Email Verification Content</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="emailContent">
                    <!-- Email content akan ditampilkan di sini -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="copyEmailContent()">
                    <i class="fas fa-copy"></i> Copy Content
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function copyVerificationLink(link) {
    navigator.clipboard.writeText(link).then(function() {
        alert('Link verifikasi berhasil di-copy!');
    });
}

function showEmailContent(email, code) {
    const content = `
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #4b49ac;">MONIEDC - Email Verification</h2>
            <p>Halo!</p>
            <p>Terima kasih telah mendaftar di sistem MONIEDC. Untuk melanjutkan proses pendaftaran, silakan verifikasi email Anda dengan kode berikut:</p>
            
            <div style="background-color: #f8fafc; padding: 20px; border-radius: 8px; text-align: center; margin: 20px 0;">
                <h3>🔐 Kode Verifikasi</h3>
                <div style="background-color: #4b49ac; color: white; padding: 15px 25px; border-radius: 8px; font-size: 24px; font-weight: bold; letter-spacing: 3px; margin: 15px 0; display: inline-block;">
                    ${code}
                </div>
                <p><strong>Kode ini berlaku selama 10 menit</strong></p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="${window.location.origin}/merchant/verify-email?token=VERIFICATION_TOKEN" style="display: inline-block; padding: 12px 24px; background-color: #4b49ac; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;">
                    Verifikasi Email
                </a>
            </div>
            
            <p><strong>Langkah selanjutnya setelah verifikasi:</strong></p>
            <ul>
                <li>Akun Anda akan masuk ke dalam antrian approval admin</li>
                <li>Admin akan memeriksa data Anda dalam 1-2 hari kerja</li>
                <li>Anda akan mendapat notifikasi email saat akun disetujui/ditolak</li>
                <li>Setelah disetujui, Anda bisa login dan melaporkan kerusakan mesin EDC</li>
            </ul>
            
            <div style="background-color: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 15px; margin: 20px 0;">
                <h4>⚠️ Penting!</h4>
                <p>Jika Anda tidak merasa mendaftar di MONIEDC, abaikan email ini.</p>
            </div>
            
            <p style="text-align: center; color: #6c757d; font-size: 12px;">
                © 2025 MONIEDC - Monitoring EDC BSI. Semua hak dilindungi.
            </p>
        </div>
    `;
    
    document.getElementById('emailContent').innerHTML = content;
    new bootstrap.Modal(document.getElementById('emailContentModal')).show();
}

function copyEmailContent() {
    const content = document.getElementById('emailContent').innerText;
    navigator.clipboard.writeText(content).then(function() {
        alert('Email content berhasil di-copy!');
    });
}
</script>
@endsection 