<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchant Auth</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <style>
    @import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');
    *{
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    html, body {
      min-height: 100vh;
      width: 100vw;
      display: flex;
      align-items: center;
      justify-content: center;
      background: url('{{ asset("img/bg bsi.jpg") }}') no-repeat center center fixed;
      background-size: cover;
      overflow-x: hidden;
    }
    @media (max-width: 450px) {
      .wrapper {
        max-width: 98vw;
        padding: 4vw 2vw;
        margin: 2vw;
      }
      .wrapper .title {
        font-size: 6vw;
      }
      .form-inner form .field input {
        font-size: 4vw;
      }
    }
    ::selection{
      background: #1a75ff;
      color: #fff;
    }
    .wrapper {
      width: 100%;
      max-width: 390px;
      min-width: 280px;
      background: rgba(255,255,255,0.95);
      padding: 5vw 4vw;
      border-radius: 15px;
      box-shadow: 0px 15px 20px rgba(0,0,0,0.1);
      margin: 4vw auto;
      box-sizing: border-box;
    }
    .wrapper .title-text{
      display: flex;
      width: 200%;
      overflow: hidden;
    }
    .wrapper .title{
      width: 50%;
      font-size: 35px;
      font-weight: 600;
      text-align: center;
      transition: all 0.6s cubic-bezier(0.68,-0.55,0.265,1.55);
    }
    .wrapper .slide-controls{
      position: relative;
      display: flex;
      height: 50px;
      width: 100%;
      overflow: hidden;
      margin: 30px 0 10px 0;
      justify-content: space-between;
      border: 1px solid lightgrey;
      border-radius: 15px;
    }
    .slide-controls .slide{
      height: 100%;
      width: 100%;
      color: #fff;
      font-size: 18px;
      font-weight: 500;
      text-align: center;
      line-height: 48px;
      cursor: pointer;
      z-index: 1;
      transition: all 0.6s ease;
    }
    .slide-controls label.signup{
      color: #000;
    }
    .slide-controls .slider-tab{
      position: absolute;
      height: 100%;
      width: 50%;
      left: 0;
      z-index: 0;
      border-radius: 15px;
      background: -webkit-linear-gradient(left,#003366,#004080,#0059b3, #0073e6);
      transition: all 0.6s cubic-bezier(0.68,-0.55,0.265,1.55);
    }
    input[type="radio"]{
      display: none;
    }
    #signup:checked ~ .slider-tab{
      left: 50%;
    }
    #signup:checked ~ label.signup{
      color: #fff;
      cursor: default;
      user-select: none;
    }
    #signup:checked ~ label.login{
      color: #000;
    }
    #login:checked ~ label.signup{
      color: #000;
    }
    #login:checked ~ label.login{
      cursor: default;
      user-select: none;
    }
    .wrapper .form-container{
      width: 100%;
      overflow: hidden;
    }
    .form-container .form-inner{
      display: flex;
      width: 200%;
    }
    .form-container .form-inner form{
      width: 50%;
      transition: all 0.6s cubic-bezier(0.68,-0.55,0.265,1.55);
    }
    .form-inner form .field{
      height: 50px;
      width: 100%;
      margin-top: 20px;
    }
    .form-inner form .field input{
      height: 100%;
      width: 100%;
      outline: none;
      padding-left: 15px;
      border-radius: 15px;
      border: 1px solid lightgrey;
      border-bottom-width: 2px;
      font-size: 17px;
      transition: all 0.3s ease;
    }
    .form-inner form .field input:focus{
      border-color: #1a75ff;
    }
    .form-inner form .field input::placeholder{
      color: #999;
      transition: all 0.3s ease;
    }
    form .field input:focus::placeholder{
      color: #1a75ff;
    }
    .form-inner form .pass-link{
      margin-top: 5px;
    }
    .form-inner form .signup-link{
      text-align: center;
      margin-top: 30px;
    }
    .form-inner form .pass-link a,
    .form-inner form .signup-link a{
      color: #1a75ff;
      text-decoration: none;
    }
    .form-inner form .pass-link a:hover,
    .form-inner form .signup-link a:hover{
      text-decoration: underline;
    }
    form .btn{
      height: 50px;
      width: 100%;
      border-radius: 15px;
      position: relative;
      overflow: hidden;
    }
    form .btn .btn-layer{
      height: 100%;
      width: 300%;
      position: absolute;
      left: -100%;
      background: -webkit-linear-gradient(right,#003366,#004080,#0059b3, #0073e6);
      border-radius: 15px;
      transition: all 0.4s ease;;
    }
    form .btn:hover .btn-layer{
      left: 0;
    }
    form .btn input[type="submit"]{
      height: 100%;
      width: 100%;
      z-index: 1;
      position: relative;
      background: none;
      border: none;
      color: #fff;
      padding-left: 0;
      border-radius: 15px;
      font-size: 20px;
      font-weight: 500;
      cursor: pointer;
    }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="title-text-wrapper" style="width:100%;overflow:hidden;">
      <div class="title-text">
        <div class="title login">Yuk Login</div>
        <div class="title signup">Daftar</div>
      </div>
    </div>
    <div class="form-container">
      <div class="slide-controls">
        <input type="radio" name="slide" id="login" checked>
        <input type="radio" name="slide" id="signup">
        <label for="login" class="slide login">Login</label>
        <label for="signup" class="slide signup">Daftar</label>
        <div class="slider-tab"></div>
      </div>
      <div class="form-inner">
        <!-- Login Form -->
        <form method="POST" action="{{ route('merchant.login.submit') }}" class="login">
          @csrf
          @if ($errors->has('login'))
            <div class="alert alert-danger">{{ $errors->first('login') }}</div>
          @endif
          <div class="field">
            <input type="text" name="login" placeholder="Email atau No HP" value="{{ old('login') }}" required>
          </div>
          <div class="field">
            <input type="password" name="password" placeholder="Password" required>
          </div>
          <div class="pass-link"><a href="{{ route('firebase.forgot.password') }}">Lupa Password?</a></div>
          <div class="field btn">
            <div class="btn-layer"></div>
            <input type="submit" value="Login">
          </div>
          <div class="signup-link"> Belum punya akun? <a href="#">Daftar Sekarang</a></div>
        </form>
        <!-- Signup Form -->
        <form method="POST" action="{{ route('merchant.register.submit') }}" class="signup">
          @csrf
          @if ($errors->any() && !$errors->has('login'))
            <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #f5c6cb;">
              <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          <div class="field">
            <input type="text" name="nama_toko" placeholder="Nama Toko" value="{{ old('nama_toko') }}" required>
          </div>
          <div class="field">
            <input type="number" name="id_mesin" placeholder="TID" value="{{ old('id_mesin') }}" required pattern="[0-9]*" inputmode="numeric">
          </div>
          <div class="field">
            <input type="text" name="alamat_toko" placeholder="Alamat Toko" value="{{ old('alamat_toko') }}" required>
          </div>
          <div class="field">
            <input type="text" name="nama_pemilik" placeholder="Nama Pemilik" value="{{ old('nama_pemilik') }}" required>
          </div>
          <div class="field">
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
          </div>
          <div class="field">
            <input type="text" name="no_hp" placeholder="No HP" value="{{ old('no_hp') }}" required>
          </div>
          <div class="field">
            <input type="password" name="password" id="password" placeholder="Password" required>
          </div>
          <div class="field">
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Konfirmasi Password" required>
          </div>
          <div id="password-error" style="color: red; margin-top: 10px; text-align: center; display: none; font-size: 12px;">Password tidak cocok!</div>
          <div class="field btn">
            <div class="btn-layer"></div>
            <input type="submit" value="Daftar">
          </div>
        </form>
      </div>
    </div>
  </div>
<script>
const loginText = document.querySelector(".title-text .login");
const loginForm = document.querySelector("form.login");
const loginBtn = document.querySelector("label.login");
const signupBtn = document.querySelector("label.signup");
const signupLink = document.querySelector("form .signup-link a");
const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('password_confirmation');
const signupSubmitBtn = document.querySelector('form.signup .btn input[type="submit"]');
const passwordError = document.getElementById('password-error');

function validatePassword() {
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;
    
    // Reset error message
    passwordError.style.display = 'none';
    signupSubmitBtn.disabled = false;
    
    // Check password length
    if (password && password.length < 6) {
        passwordInput.setCustomValidity("Password minimal 6 karakter!");
        passwordError.style.display = 'block';
        passwordError.textContent = 'Password minimal 6 karakter!';
        signupSubmitBtn.disabled = true;
        return;
    } else {
        passwordInput.setCustomValidity('');
    }
    
    // Check password confirmation
    if (confirmPassword && password !== confirmPassword) {
        confirmPasswordInput.setCustomValidity("Password tidak cocok!");
        passwordError.style.display = 'block';
        passwordError.textContent = 'Password tidak cocok!';
        signupSubmitBtn.disabled = true;
    } else {
        confirmPasswordInput.setCustomValidity('');
    }
}

passwordInput.addEventListener('input', validatePassword);
confirmPasswordInput.addEventListener('input', validatePassword);

signupBtn.onclick = (()=>{ 
    loginForm.style.marginLeft = "-50%";
    loginText.style.marginLeft = "-50%";
});

loginBtn.onclick = (()=>{ 
    loginForm.style.marginLeft = "0%";
    loginText.style.marginLeft = "0%";
});

signupLink.onclick = (()=>{ 
    signupBtn.click();
    return false;
});

// Initial validation check in case of pre-filled form fields
validatePassword();
</script>
</body>
</html>