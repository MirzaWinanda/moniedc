@extends('teknisi.layouts.app')

@push('styles')
<!-- Gunakan Times New Roman & gaya modern -->
<style>
    body, .content-wrapper {
        font-family: "Times New Roman", Times, serif;
        font-size: 16px;
        background: linear-gradient(180deg, #f7f9fc 0%, #ffffff 100%);
    }
    .page-header {
        background: linear-gradient(135deg, #0d6efd 0%, #6f42c1 100%);
        border-radius: 18px;
        padding: 24px;
        color: #fff;
        box-shadow: 0 10px 30px rgba(13,110,253,.15);
    }
    .card-modern {
        border: 1px solid rgba(0,0,0,.06);
        border-radius: 16px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
        backdrop-filter: saturate(140%) blur(6px);
    }
    .card-modern:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(0,0,0,.08); }

    .avatar-wrap {
        position: relative; display: inline-block;
    }
    .avatar-wrap .avatar {
        width: 180px; height: 180px; object-fit: cover; border-radius: 50%;
        border: 4px solid #fff; box-shadow: 0 8px 24px rgba(0,0,0,.12);
    }
    .avatar-edit {
        position: absolute; bottom: 8px; right: 8px;
        background: #0d6efd; color: #fff; border: none; border-radius: 999px;
        width: 44px; height: 44px; display: grid; place-items: center;
        box-shadow: 0 6px 18px rgba(13,110,253,.35);
    }
    .form-label { font-weight: 600; }
    .help-text { font-size: .9rem; color: #6c757d; }

    /* Password strength bar */
    .pw-meter { height: 8px; background: #e9ecef; border-radius: 999px; overflow: hidden; }
    .pw-meter > div { height: 100%; width: 0%; transition: width .3s ease; }
    .pw-weak { background: #dc3545; } .pw-fair { background: #fd7e14; }
    .pw-good { background: #ffc107; } .pw-strong { background: #28a745; }

    /* Toast positioning */
    .toast-container { position: fixed; top: 20px; right: 20px; z-index: 1080; }

    /* Sidebar area (optional subtle) */
    .content-wrapper { padding-bottom: 40px; }
</style>
<!-- Bootstrap Icons (jika belum ada di layout) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('teknisi.partials.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content-wrapper">
            <div class="page-header mt-3 mb-4 d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="h3 mb-1 fw-bold">Profil Teknisi</h1>
                    <div class="opacity-75">Kelola informasi akun, foto profil, dan keamanan kata sandi Anda.</div>
                </div>
                <div class="d-none d-md-flex align-items-center gap-2">
                    <a href="{{ url()->previous() }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
                    <a href="{{ route('teknisi.dashboard') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-speedometer2"></i> Dashboard</a>
                </div>
            </div>

            {{-- Toaster Alerts (success / error) --}}
            <div class="toast-container">
                @if(session('success'))
                    <div class="toast align-items-center text-bg-success border-0 show mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                {{ session('success') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                @endif
                @if(session('error'))
                    <div class="toast align-items-center text-bg-danger border-0 show mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                {{ session('error') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="toast align-items-center text-bg-warning border-0 show mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                <strong>Periksa kembali:</strong>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                @endif
            </div>

            <div class="row g-4">
                {{-- Kartu Profil --}}
                <div class="col-xl-5">
                    <div class="card card-modern h-100">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <div class="avatar-wrap">
                                    @if($teknisi->foto)
                                        <img id="avatarPreview" src="{{ asset('storage/' . $teknisi->foto) }}" alt="Foto Profil" class="avatar">
                                    @else
                                        <img id="avatarPreview" src="{{ asset('img/default-profile.png') }}" alt="Foto Profil Default" class="avatar">
                                    @endif
                                    <button class="avatar-edit" type="button" onclick="document.getElementById('foto').click()">
                                        <i class="bi bi-camera"></i>
                                    </button>
                                </div>
                                <div class="mt-3 help-text">Format disarankan: JPG/PNG, maks. 2MB.</div>
                            </div>

                            <form action="{{ route('teknisi.profile.update') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                @csrf
                                <input type="file" class="d-none" id="foto" name="foto" accept="image/*">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $teknisi->nama) }}" required>
                                        <div class="invalid-feedback">Nama tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <em><i>(read-only)</i></em></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $teknisi->email) }}" disabled>
                                    </div>
                                    <div class="help-text">Email tidak dapat diubah.</div>
                                </div>
                                <div class="mb-4">
                                    <label for="no_hp" class="form-label">Nomor HP</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                        <input type="text" class="form-control" id="no_hp" name="no_hp" inputmode="tel" placeholder="08xxxxxxxxxx"
                                               value="{{ old('no_hp', $teknisi->no_hp) }}" required>
                                        <div class="invalid-feedback">Nomor HP wajib diisi.</div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-2">
                                    <i class="bi bi-save2"></i> Simpan Perubahan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Kartu Password --}}
                <div class="col-xl-7">
                    <div class="card card-modern h-100">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="bi bi-shield-lock"></i> Ubah Password</h5>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('teknisi.profile.update.password') }}" method="POST" class="needs-validation" novalidate>
                                @csrf
                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Password Saat Ini</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                                        <button class="btn btn-outline-secondary" type="button" data-toggle-pw="current_password"><i class="bi bi-eye"></i></button>
                                        <div class="invalid-feedback">Masukkan password saat ini.</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="new_password" class="form-label">Password Baru</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                                        <button class="btn btn-outline-secondary" type="button" data-toggle-pw="new_password"><i class="bi bi-eye"></i></button>
                                        <div class="invalid-feedback">Masukkan password baru.</div>
                                    </div>
                                    <div class="pw-meter mt-2" aria-hidden="true">
                                        <div id="pwBar" class="pw-weak"></div>
                                    </div>
                                    <div id="pwHint" class="help-text mt-1">Gunakan minimal 8 karakter, kombinasi huruf besar, kecil, angka, dan simbol.</div>
                                </div>

                                <div class="mb-4">
                                    <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-check2-circle"></i></span>
                                        <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                                        <button class="btn btn-outline-secondary" type="button" data-toggle-pw="new_password_confirmation"><i class="bi bi-eye"></i></button>
                                        <div class="invalid-feedback">Konfirmasi password wajib diisi.</div>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-fill py-2">
                                        <i class="bi bi-arrow-repeat"></i> Ubah Password
                                    </button>
                                    <button type="reset" class="btn btn-light flex-fill py-2">
                                        <i class="bi bi-x-circle"></i> Reset
                                    </button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview foto profil
    const fotoInput = document.getElementById('foto');
    const avatarPreview = document.getElementById('avatarPreview');
    if (fotoInput) {
        fotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar.');
                this.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2MB.');
                this.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = e => avatarPreview.src = e.target.result;
            reader.readAsDataURL(file);
        });
    }

    // Toggle show/hide password
    document.querySelectorAll('[data-toggle-pw]').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-toggle-pw');
            const input = document.getElementById(id);
            const icon = this.querySelector('i');
            if (input.type === 'password') { input.type = 'text'; icon.classList.replace('bi-eye', 'bi-eye-slash'); }
            else { input.type = 'password'; icon.classList.replace('bi-eye-slash', 'bi-eye'); }
        });
    });

    // Password strength meter sederhana
    const newPw = document.getElementById('new_password');
    const pwBar = document.getElementById('pwBar');
    const pwHint = document.getElementById('pwHint');
    function strengthScore(pw) {
        let s = 0;
        if (pw.length >= 8) s++;
        if (/[A-Z]/.test(pw)) s++;
        if (/[a-z]/.test(pw)) s++;
        if (/\d/.test(pw)) s++;
        if (/[^A-Za-z0-9]/.test(pw)) s++;
        return s;
    }
    if (newPw && pwBar) {
        newPw.addEventListener('input', function() {
            const s = strengthScore(this.value);
            const widths = ['10%','25%','50%','75%','100%'];
            const classes = ['pw-weak','pw-weak','pw-fair','pw-good','pw-strong'];
            pwBar.className = classes[Math.max(0, s-1)];
            pwBar.style.width = widths[Math.max(0, s-1)];
            const labels = ['Sangat lemah','Lemah','Cukup','Baik','Kuat'];
            pwHint.textContent = 'Kekuatan password: ' + labels[Math.max(0, s-1)];
        });
    }

    // Bootstrap validation
    (() => {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) { event.preventDefault(); event.stopPropagation(); }
                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>
@endpush
