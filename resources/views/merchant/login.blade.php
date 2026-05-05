<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Merchant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Login Merchant</h2>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('merchant.login.submit') }}">
        @csrf
        <div class="mb-3">
            <label for="login" class="form-label">Email atau No HP</label>
            <input type="text" class="form-control" id="login" name="login" value="{{ old('login') }}" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    <div class="mt-3">
        <a href="{{ route('merchant.register') }}">Belum punya akun? Daftar di sini</a>
    </div>
    
    <!-- Info untuk user yang ditolak -->
    <div class="mt-3">
        <div class="alert alert-warning">
            <small>
                <strong>Akun Ditolak?</strong> Jika akun Anda sebelumnya ditolak oleh admin, 
                Anda dapat <a href="{{ route('merchant.register') }}" class="alert-link">mendaftar ulang</a> 
                dengan data yang sama atau data yang diperbaiki.
            </small>
        </div>
    </div>
</div>
</body>
</html> 