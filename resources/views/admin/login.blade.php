<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login KASPOS</title>

    <link rel="stylesheet" href="{{ asset('css/css_admin/login.css') }}">

    <!-- Font Awesome untuk icon mata -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <div class="login-container">
        <div class="logo">
            <img src="{{ asset('gambar/POSIND_PUTIH.png') }}" alt="Logo POS IND" class="logo-img">
            <h2>KASPOS</h2>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <!-- NIPPOSS -->
            <div class="input-group">
                <span class="icon">👤</span>
                <input type="text" name="nippos" placeholder="Masukkan NIPPOS" required>
            </div>

            <!-- PASSWORD + ICON MATA -->
            <div class="input-group" style="position: relative;">
                <span class="icon">🔒</span>
                <input type="password" id="password" name="password" placeholder="Masukkan Password Anda" required>

                <!-- Icon Mata -->
                <i class="fa-solid fa-eye" id="togglePassword"
                   style="position:absolute; right:10px; top:50%; transform:translateY(-50%);
                          cursor:pointer; font-size:18px; color:#666;"></i>
            </div>

            <button type="submit" class="btn-login">Masuk</button>
            <a href="{{ route('lupa.password') }}" class="forgot-password">Lupa Password?</a>
        </form>
    </div>


    <!-- JAVASCRIPT SHOW/HIDE PASSWORD -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            // Ubah tipe input
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Ubah icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>
