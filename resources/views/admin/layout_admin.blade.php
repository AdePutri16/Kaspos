<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'KasPos | Dashboard')</title>

  <!-- 🔹 CSS Global -->
  <link rel="stylesheet" href="{{ asset('css/css_admin/layout_admin.css') }}">
  <link rel="stylesheet" href="{{ asset('css/css_user/layout_user.css') }}">

  <!-- 🔹 Font & Icon -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  @stack('styles')
  @yield('head')
</head>
<body>

  <!-- 🔹 Header -->
  <div class="top-header">
    <div class="logo">
      <img src="{{ asset('gambar/POSIND_PUTIH.png') }}" alt="POS Logo" class="logo-img">
      <div class="logo-text">
        <h3>KasPos</h3>
        <p>Kas Kantor Pos</p>
      </div>
    </div>

    <!-- 🔹 Logout -->
    <a href="{{ route('logout') }}" class="logout-icon"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
      <i class="fa-solid fa-right-from-bracket"></i>
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
      @csrf
    </form>
  </div>

  <!-- 🔹 Sidebar + Konten -->
  <div class="main-container">
    <aside class="sidebar">
      <ul class="menu">
        <li><a href="{{ route('admin.kelolapengguna') }}">Kelola User</a></li>
        <li><a href="{{ route('kelola.kategori') }}">Kelola Kategori</a></li>
        <li><a href="{{ route('kelola.kantor') }}">Kelola Kantor</a></li>
      </ul>
    </aside>

    <main class="content">
      @yield('content')
    </main>
  </div>

  <!-- 🔹 Footer -->
  <div class="footer">
    <p>&copy; 2025 KasPos. All rights reserved.</p>
  </div>

</body>
</html>
