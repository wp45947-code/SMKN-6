<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Website SMKN 6</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    padding:0;
}

.navbar-kuning{
    background-color:#ffc107;
}

.logo{
    width:50px;
    height:50px;
}

.header-sekolah{
    background:#f8f9fa;
    padding:15px 0;
}

.hero-img{
    height:500px;
    object-fit:cover;
}

.carousel-caption{
    background:rgba(0,0,0,0.5);
    padding:20px;
    border-radius:10px;
}

.btn-login{
    background:#0d6efd;
    color:white;
    font-weight:bold;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-kuning">
  <div class="container">
    
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="/WW/SMA/img/logo.png" class="logo me-2">
      <b>SMKN 6</b>
    </a>

    <button class="navbar-toggler" type="button"
      data-bs-toggle="collapse"
      data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item">
          <a class="nav-link" href="#">Home</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            Informasi Sekolah
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Sejarah</a></li>
            <li><a class="dropdown-item" href="/WW/SMA/visi.php">Visi & Misi</a></li>
            <li><a class="dropdown-item" href="struktur.php">Struktur Organisasi</a></li>
            <li><a class="dropdown-item" href="guru.php">Data Guru & Karyawan</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#">Galeri</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="jadwal.php">Jadwal</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="siswa.php">Siswa</a>
        </li>

        <!-- TOMBOL LOGIN DI POJOK KANAN -->
        <li class="nav-item ms-3">
          <a href="auth/login.php" class="btn btn-login btn-sm">
            Login Admin
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- HEADER SEKOLAH -->
<div class="header-sekolah">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
      <img src="/WW/SMA/img/logo.png" class="logo">
      <div class="ms-3">
        <h5 class="mb-0">SMKN 6 KOTA BENGKULU</h5>
        <small>SEKOLAH OKE</small>
      </div>
    </div>
    <div>
      📞 (0274) 540937 <br>
      📍 Jl. Kp. Bahari Sumber Jaya, Kota Bengkulu
    </div>
  </div>
</div>

<!-- CAROUSEL -->
<div id="hero" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <div class="carousel-item active">
      <img src="/WW/SMA/img/qw.jpg" class="d-block w-100 hero-img">
      <div class="carousel-caption">
        <h1>Selamat Datang</h1>
        <p>Website Resmi SMKN 6 Kota Bengkulu</p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="/WW/SMA/img/qw.jpg" class="d-block w-100 hero-img">
      <div class="carousel-caption">
        <h1>Tahun Ajaran Baru</h1>
        <p>Semangat Belajar dan Berprestasi!</p>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>