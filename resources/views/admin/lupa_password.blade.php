<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password</title>

    <link rel="stylesheet" href="{{ asset('css/css_admin/lupa_password.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="login-container">
    <div class="logo">
        <img src="{{ asset('gambar/POSIND_BIRU.png') }}" alt="Logo POS IND" class="logo-img">
        <h2>Lupa Password</h2>
    </div>

    <!-- Alert error -->
    @if(session('error'))
        <div class="alert-danger" style="margin-bottom: 10px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Alert validasi -->
    @if ($errors->any())
        <div class="alert-danger" style="margin-bottom: 10px;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('lupa.password.post') }}" method="POST">
        @csrf
        <div class="input-group"> 
            <span class="icon">👤</span> 
            <input type="text" name="nippos" placeholder="Masukkan NIPPOS" required> 
        </div>
        <!-- PASSWORD -->
        <div class="input-group" style="position: relative;">
            <span class="icon">🔒</span>
            <input type="password" id="password1" name="password" placeholder="Password Baru" required>

            <i class="fa-solid fa-eye" id="togglePassword1"
               style="position:absolute; right:10px; top:50%; transform:translateY(-50%);
                      cursor:pointer; font-size:18px; color:#666;"></i>
        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div class="input-group" style="position: relative;">
            <span class="icon">🔒</span>
            <input type="password" id="password2" name="password_confirmation" placeholder="Konfirmasi Password" required>

            <i class="fa-solid fa-eye" id="togglePassword2"
               style="position:absolute; right:10px; top:50%; transform:translateY(-50%);
                      cursor:pointer; font-size:18px; color:#666;"></i>
        </div>

        <button type="submit" class="btn-login">Reset Password</button>

        <a href="{{ route('login') }}" class="forgot-password">Kembali ke Login</a>
    </form>
</div>

<!-- JAVASCRIPT SHOW/HIDE PASSWORD -->
<script>
    // PASSWORD 1
    const togglePassword1 = document.getElementById('togglePassword1');
    const password1 = document.getElementById('password1');

    togglePassword1.addEventListener('click', function () {
        const type = password1.getAttribute('type') === 'password' ? 'text' : 'password';
        password1.setAttribute('type', type);

        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    // PASSWORD 2
    const togglePassword2 = document.getElementById('togglePassword2');
    const password2 = document.getElementById('password2');

    togglePassword2.addEventListener('click', function () {
        const type = password2.getAttribute('type') === 'password' ? 'text' : 'password';
        password2.setAttribute('type', type);

        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>
