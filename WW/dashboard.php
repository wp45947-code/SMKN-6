<?php
session_start();
if(!isset($_SESSION['login']) && !isset($_SESSION['admin'])){
  header("Location: auth/login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
  body {
    background: #f4f6f9;
  }
  .navbar {
    box-shadow: 0 2px 6px rgba(0,0,0,.1);
  }
  .dashboard-card {
    transition: all .3s ease;
    border: none;
    border-radius: 15px;
  }
  .dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,.15);
  }
  .icon-box {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin: 0 auto 10px;
    color: white;
  }
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand fw-semibold">
      <i class="bi bi-speedometer2"></i> Dashboard Admin
    </span>
    <div class="d-flex align-items-center">
      <span class="text-white me-3 d-none d-md-block">
        SMKN 6 Kota Bengkulu
      </span>
      <a href="auth/logout.php" class="btn btn-light btn-sm">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </div>
  </div>
</nav>

<!-- CONTENT -->
<div class="container my-5">
  <h4 class="mb-4 fw-bold">Menu Utama</h4>

  <div class="row g-4">

    <!-- GURU -->
    <div class="col-md-3">
      <div class="card dashboard-card text-center">
        <div class="card-body">
          <div class="icon-box bg-primary">
            <i class="bi bi-person-badge"></i>
          </div>
          <h6 class="fw-semibold">Data Guru</h6>
          <p class="text-muted small">Kelola data pengajar</p>
          <a href="admin/guru/index.php" class="btn btn-primary btn-sm w-100">
            Kelola
          </a>
        </div>
      </div>
    </div>

    <!-- SISWA -->
    <div class="col-md-3">
      <div class="card dashboard-card text-center">
        <div class="card-body">
          <div class="icon-box bg-success">
            <i class="bi bi-people-fill"></i>
          </div>
          <h6 class="fw-semibold">Data Siswa</h6>
          <p class="text-muted small">Manajemen peserta didik</p>
          <a href="admin/siswa/index.php" class="btn btn-success btn-sm w-100">
            Kelola
          </a>
        </div>
      </div>
    </div>

    <!-- PROFIL -->
    <div class="col-md-3">
      <div class="card dashboard-card text-center">
        <div class="card-body">
          <div class="icon-box bg-warning">
            <i class="bi bi-building"></i>
          </div>
          <h6 class="fw-semibold">Profil Sekolah</h6>
          <p class="text-muted small">Informasi sekolah</p>
          <a href="admin/profil/index.php" class="btn btn-warning btn-sm w-100">
            Kelola
          </a>
        </div>
      </div>
    </div>

    <!-- JURUSAN / JADWAL -->
    <div class="col-md-3">
      <div class="card dashboard-card text-center">
        <div class="card-body">
          <div class="icon-box bg-danger">
            <i class="bi bi-calendar-week"></i>
          </div>
          <h6 class="fw-semibold">Jadwal & Jurusan</h6>
          <p class="text-muted small">Atur jurusan & jadwal</p>
          <a href="admin/jurusan/jadwal.php" class="btn btn-danger btn-sm w-100">
            Kelola
          </a>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>
