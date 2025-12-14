<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'KasPos | Dashboard')</title>

  <!-- Font & Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- CSS Utama -->
  <link rel="stylesheet" href="{{ asset('css/css_user/layout_user.css') }}">

  @yield('head')
</head>
<body>
  <!-- Header -->
  <div class="top-header">
    <div class="logo">
      <img src="{{ asset('gambar/POSIND_PUTIH.png') }}" alt="POS Logo" class="logo-img">
      <div class="logo-text">
        <h3>KasPos</h3>
        <p>Kas Kantor Pos</p>
      </div>
    </div>

    <!-- PROFILE + LOGOUT -->
    <div class="user-info">
      <!-- Profil -->
      <a href="{{ route('user.profil') }}" class="profile-icon">
        <i class="fa-solid fa-user"></i>
      </a>

      <!-- Logout -->
      <a href="{{ route('logout') }}" class="logout-icon"
         onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="fa-solid fa-right-from-bracket"></i>
      </a>

      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
      </form>
    </div>
  </div>

  <!-- Sidebar + Konten -->
  <div class="main-container">
    <aside class="sidebar">
      <ul class="menu">
        <li class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <a href="{{ route('user.dashboard') }}">Dashboard</a>
        </li>
        <li class="{{ request()->routeIs('user.transaksi') ? 'active' : '' }}">
            <a href="{{ route('user.transaksi') }}">Transaksi</a>
        </li>
        <li class="{{ request()->routeIs('user.rekapitulasi') ? 'active' : '' }}">
            <a href="{{ route('user.rekapitulasi') }}">Rekapitulasi</a>
        </li>
        <li class="{{ request()->routeIs('user.pengosongan_kas.index') ? 'active' : '' }}">
            <a href="{{ route('user.pengosongan_kas.create') }}">Pengosongan Kas</a>
        </li>
        <li class="{{ request()->routeIs('user.ampra') ? 'active' : '' }}">
            <a href="{{ route('user.ampra') }}">Ampra BPM</a>
        </li>
        <li><a href="{{ route('transfer.index') }}">Nominal Transfer</a></li>
      </ul>
    </aside>

    <main class="content">
      @yield('content')
    </main>
  </div>

  <!-- Footer -->
  <div class="footer">
    <p>&copy; 2025 KasPos. All rights reserved.</p>
  </div>
</body>
</html>
