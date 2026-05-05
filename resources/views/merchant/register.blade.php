<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Merchant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Registrasi Merchant</h2>
    
    <!-- Info Box untuk Pendaftaran Ulang -->
    <div class="alert alert-info">
        <h6>ℹ️ Informasi Penting</h6>
        <p class="mb-0">
            <strong>Akun Ditolak?</strong> Jika akun Anda sebelumnya ditolak, Anda dapat mendaftar ulang dengan data yang sama atau data yang diperbaiki. 
            Sistem akan otomatis menghapus data lama yang ditolak dan memungkinkan pendaftaran ulang.
        </p>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('merchant.register.submit') }}">
        @csrf
        <div class="mb-3">
            <label for="nama_toko" class="form-label">Nama Toko</label>
            <input type="text" class="form-control" id="nama_toko" name="nama_toko" value="{{ old('nama_toko') }}" required>
        </div>
        <div class="mb-3">
            <label for="id_mesin" class="form-label">ID PIC</label>
            <input type="text" class="form-control" id="id_mesin" name="id_mesin" value="{{ old('id_mesin') }}" required>
        </div>
        <div class="mb-3">
            <label for="alamat_toko" class="form-label">Alamat Toko</label>
            <textarea class="form-control" id="alamat_toko" name="alamat_toko" required>{{ old('alamat_toko') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="nama_pemilik" class="form-label">Nama Pemilik</label>
            <input type="text" class="form-control" id="nama_pemilik" name="nama_pemilik" value="{{ old('nama_pemilik') }}" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>
</div>
</body>
</html>