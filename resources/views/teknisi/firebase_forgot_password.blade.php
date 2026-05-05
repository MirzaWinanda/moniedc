<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password Teknisi</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        body { 
            background: url('{{ asset("img/bg bsi.jpg") }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif; 
        }
        .forgot-password-box { max-width: 400px; margin: 80px auto; background: #fff; border-radius: 18px; box-shadow: 0 6px 32px rgba(75,73,172,0.13); padding: 44px 36px 36px 36px; }
        .forgot-password-title { font-size: 1.5rem; font-weight: 700; color: #4b49ac; margin-bottom: 28px; letter-spacing: -1px; text-align:center; }
        .form-label { font-weight: 600; color: #4b49ac; }
    </style>
</head>
<body>
    <div class="forgot-password-box">
        <div class="forgot-password-title">Lupa Password Teknisi</div>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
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
        <form method="post" action="{{ route('teknisi.firebase.password.email') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required autofocus value="{{ old('email') }}">
            </div>
            <button type="submit" class="btn btn-primary w-100">Kirim Link Reset Password</button>
            <div class="mt-3 text-center">
                <a href="{{ route('teknisi.login') }}" class="text-decoration-none">Kembali ke Login</a>
            </div>
        </form>
    </div>
</body>
</html>