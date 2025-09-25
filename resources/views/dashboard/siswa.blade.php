<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Siswa</title>
  <!-- Argon CSS -->
  <link href="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/css/argon-dashboard.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-default">

  <div class="main-content">
    <div class="container mt-4">
      <div class="text-center mb-4">
        <h2 class="mb-1">Dashboard Siswa</h2>
        <p>Selamat datang, {{ Auth::user()->name }}</p>
      </div>

    {{-- Navbar tunggal di kanan --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary rounded shadow mb-4">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-white" href="#">
      Dashboard Siswa
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('inputabsen.index') }}">
            <i class="bi bi-clock-history"></i> Absensi
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('izin.index') }}">
            <i class="bi bi-file-earmark-text"></i> Pengajuan Izin
          </a>
        <li class="nav-item">
  <a class="nav-link" href="{{ route('profil.index') }}">
    <img src="{{ Auth::user()->foto
                ? asset('storage/' . Auth::user()->foto) 
                : asset('images/default.png') }}"
         alt="Foto Profil"
         class="rounded-circle"
         width="40" height="40"
         style="object-fit: cover;">
  </a>
</li>

        <li class="nav-item">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm ms-3">Logout</button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>


      <div class="alert alert-info shadow-sm">
        <i class="bi bi-info-circle"></i> Gunakan menu Absensi untuk mengisi absen dan melihat riwayat absen.
      </div>

      {{-- Konten kosong, nanti akan diisi file/folder absensi --}}
      <div class="card shadow border-0">
        <div class="card-body">
          <p>Pilih menu Absensi di atas untuk mulai.</p>
        </div>
      </div>

    </div>
  </div>

  <!-- Argon JS & Bootstrap -->
  <script src="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/js/argon-dashboard.min.js"></script>
</body>
</html>
