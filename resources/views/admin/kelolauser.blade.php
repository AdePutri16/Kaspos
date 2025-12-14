<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User</title>

    <link rel="stylesheet" href="{{ asset('css/css_admin/kelolauser.css') }}">

    <!-- Font Awesome untuk icon mata -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <div class="container">
        <h1>KELOLA USER</h1>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="alert alert-success" 
                style="background-color:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:15px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="alert alert-danger"
                style="background:#f8d7da; color:#721c24; padding:10px; border-radius:5px; margin-bottom:15px;">
                <ul style="margin:0; padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        @php
                            if ($error === "The nippos has already been taken.") {
                                $error = "NIPPOS sudah terdaftar.";
                            }
                        @endphp
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- 🔥 Pastikan route sesuai UserController -->
        <form action="{{ route('user.store') }}" method="POST">
            @csrf

            {{-- Nama lengkap --}}
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap"
                    placeholder="Masukkan nama lengkap" value="{{ old('nama_lengkap') }}" required>

                <small id="nama_warning" style="color:red; display:none;">
                    Nama lengkap hanya boleh berisi huruf dan spasi.
                </small>
            </div>

            {{-- Hak akses --}}
            <div class="form-group">
                <label for="hak_akses">Hak Akses</label>
                <select id="hak_akses" name="hak_akses" required>
                    <option value="">Pilih Hak Akses</option>
                    <option value="KCP" {{ old('hak_akses') == 'KCP' ? 'selected' : '' }}>KCP</option>
                    <option value="SPV" {{ old('hak_akses') == 'SPV' ? 'selected' : '' }}>SPV</option>
                </select>
            </div>

            {{-- Kantor cabang (dinamis dari DB) --}}
            <div class="form-group" id="kantor_cabang_group" style="display:none;">
                <label for="kantor_cabang">Kantor Cabang</label>

                <select id="kantor_cabang" name="kantor_cabang">
                    <option value="">Pilih Kantor Cabang</option>

                    {{-- 🔥 Loop data kantor dari DB --}}
                    @foreach($kantors as $kantor)
                        <option value="{{ $kantor->nama_kantor_cabang }}">
                            {{ $kantor->nama_kantor_cabang }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- NIPPOS --}}
            <div class="form-group">
                <label for="nippos">NIPPOS</label>
                <input type="text" id="nippos" name="nippos"
                    placeholder="Masukkan NIPPOS" value="{{ old('nippos') }}" required>

                <small id="nippos_warning" style="color:red; display:none;">
                    NIPPOS hanya boleh berisi angka.
                </small>
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label for="password">Password  
                    <small style="color:#555;">(kombinasi huruf & angka, min 6 karakter)</small>
                </label>

                <div style="position: relative;">
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>

                    <i class="fa-solid fa-eye" id="togglePassword"
                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%);
                        cursor:pointer; font-size:18px; color:#555;">
                    </i>
                </div>

                <small id="password_warning" style="color:red; display:none;"></small>
            </div>

            {{-- Konfirmasi Password --}}
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>

                <div style="position: relative;">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="Konfirmasi password" required>

                    <i class="fa-solid fa-eye" id="toggleConfirmPassword"
                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%);
                        cursor:pointer; font-size:18px; color:#555;">
                    </i>
                </div>
            </div>

            <button type="submit">Daftar</button>
        </form>
    </div>

    {{-- ================= JAVASCRIPT ================= --}}
    <script>
        /* ====================== NAMA LENGKAP ====================== */
        const namaLengkap = document.getElementById('nama_lengkap');
        const namaWarning = document.getElementById('nama_warning');

        namaLengkap.addEventListener('input', function () {
            const before = this.value;
            const lettersOnly = before.replace(/[^a-zA-Z\s]/g, "");
            namaWarning.style.display = before !== lettersOnly ? "block" : "none";
            this.value = lettersOnly;
        });

        /* ====================== HAK AKSES ====================== */
        const hakAkses = document.getElementById('hak_akses');
        const kantorGroup = document.getElementById('kantor_cabang_group');
        const kantorSelect = document.getElementById('kantor_cabang');

        function toggleKantorCabang() {
            if (hakAkses.value === 'KCP') {
                kantorGroup.style.display = 'block';
                kantorSelect.setAttribute('required', 'required');
            } else {
                kantorGroup.style.display = 'none';
                kantorSelect.removeAttribute('required');
                kantorSelect.value = '';
            }
        }

        hakAkses.addEventListener('change', toggleKantorCabang);
        toggleKantorCabang();

        /* ====================== VALIDASI NIPPOS ====================== */
        const nippos = document.getElementById('nippos');
        const nipposWarning = document.getElementById('nippos_warning');

        nippos.addEventListener('input', function () {
            const before = this.value;
            const numbersOnly = before.replace(/[^0-9]/g, "");
            nipposWarning.style.display = before !== numbersOnly ? "block" : "none";
            this.value = numbersOnly;
        });

        /* ====================== VALIDASI PASSWORD ====================== */
        const password = document.getElementById('password');
        const passwordWarning = document.getElementById('password_warning');

        password.addEventListener('input', function () {
            const val = password.value;
            const hasLetter = /[a-zA-Z]/.test(val);
            const hasNumber = /[0-9]/.test(val);

            if (val.length === 0) {
                passwordWarning.style.display = "none";
                password.style.borderColor = "";
                return;
            }

            if (val.length < 6) {
                passwordWarning.textContent = "Password minimal 6 karakter.";
                passwordWarning.style.display = "block";
                password.style.borderColor = "red";
                return;
            }

            if (hasLetter && !hasNumber) {
                passwordWarning.textContent = "Tambahkan angka pada password.";
                passwordWarning.style.display = "block";
                password.style.borderColor = "red";
            } 
            else if (!hasLetter && hasNumber) {
                passwordWarning.textContent = "Tambahkan huruf pada password.";
                passwordWarning.style.display = "block";
                password.style.borderColor = "red";
            }
            else {
                passwordWarning.style.display = "none";
                password.style.borderColor = "#28a745";
            }
        });

        /* ====================== TOGGLE PASSWORD ====================== */
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            this.classList.toggle('fa-eye-slash');
        });

        /* ====================== TOGGLE CONFIRM PASSWORD ====================== */
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPasswordInput = document.getElementById('password_confirmation');

        toggleConfirmPassword.addEventListener('click', function () {
            const type = confirmPasswordInput.type === 'password' ? 'text' : 'password';
            confirmPasswordInput.type = type;
            this.classList.toggle('fa-eye-slash');
        });

    </script>

</body>
</html>
