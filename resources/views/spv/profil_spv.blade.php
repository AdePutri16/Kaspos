@extends('spv.layout_spv')

@section('title', 'Profil')

@section('head')
<link rel="stylesheet" href="{{ asset('css/css_user/profil_user.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection

@section('content')
<div class="profil-page">
  <div class="profil-card">
    <h3>Profil</h3>

    <form method="POST" action="{{ route('user.updateProfil') }}">
      @csrf

      <!-- Nama Lengkap -->
      <div class="input-group">
        <i class="fa-solid fa-user"></i>
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}">
        @error('nama_lengkap') <small class="error-msg">{{ $message }}</small> @enderror
      </div>

      <!-- NIPPOS -->
      <div class="input-group">
        <i class="fa-solid fa-id-card"></i>
        <input type="text" name="nippos" value="{{ $user->nippos }}" readonly>
      </div>

      <!-- Kantor Cabang -->
      <div class="input-group">
        <i class="fa-solid fa-building"></i>
        <input type="text" name="kantor_cabang" value="{{ $user->kantor_cabang }}" {{ $user->hak_akses==='SPV' ? 'readonly':'' }}>
      </div>

      <!-- Kata Sandi Lama -->
      <div class="input-group">
        <i class="fa-solid fa-lock"></i>
        <input type="password" id="password_lama" name="password_lama" placeholder="Kata Sandi Lama">
        <span class="eye-container">
          <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('password_lama')"></i>
        </span>
        @error('password_lama') <small class="error-msg">{{ $message }}</small> @enderror
      </div>

      <!-- Kata Sandi Baru -->
      <div class="input-group">
        <i class="fa-solid fa-lock"></i>
        <input type="password" id="password_baru" name="password_baru" placeholder="Kata Sandi Baru">
        <span class="eye-container">
          <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('password_baru')"></i>
        </span>
        <div id="passwordAlert" class="password-alert"></div>
      </div>

      <!-- Konfirmasi Kata Sandi Baru -->
      <div class="input-group">
        <i class="fa-solid fa-lock"></i>
        <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" placeholder="Konfirmasi Kata Sandi Baru">
        <span class="eye-container">
          <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('password_baru_confirmation')"></i>
        </span>
      </div>

      <button type="submit" class="btn-simpan">Simpan</button>
    </form>
  </div>
</div>

<!-- Toast -->
<div id="toast" class="toast">Profil berhasil diperbarui!</div>

<script>
// Toggle password
function togglePassword(id){
  const input = document.getElementById(id);
  const icon = input.nextElementSibling.querySelector('.toggle-password');
  if(input.type==="password"){
    input.type="text"; 
    icon.classList.replace('fa-eye','fa-eye-slash');
  } else {
    input.type="password"; 
    icon.classList.replace('fa-eye-slash','fa-eye');
  }
}

// Validasi password baru realtime
const passwordBaru = document.getElementById('password_baru');
const alertBox = document.getElementById('passwordAlert');
alertBox.style.display = 'none';

passwordBaru.addEventListener('input', function(){
  const val = passwordBaru.value.trim();
  if(val === ''){
    alertBox.style.display = 'none';
    return;
  }

  let messages = [];
  if(!/[A-Z]/.test(val)) messages.push("1 huruf besar");
  if(!/[a-z]/.test(val)) messages.push("1 huruf kecil");
  if(!/[0-9]/.test(val)) messages.push("1 angka");
  if(!/[\W_]/.test(val)) messages.push("1 simbol");
  if(val.length < 6) messages.push("minimal 6 karakter");

  if(messages.length > 0){
    alertBox.innerHTML = messages.join(', ');
    alertBox.style.backgroundColor = '#ff4d4f';
    alertBox.style.display = 'block';
  } else {
    alertBox.innerHTML = 'Password valid ✅';
    alertBox.style.backgroundColor = '#4BB543';
    alertBox.style.display = 'block';
  }
});

// Toast alert
@if(session('success'))
  const toast = document.getElementById('toast');
  toast.style.display='block';
  setTimeout(()=>{ toast.style.display='none'; }, 4000);
@endif
</script>
@endsection
