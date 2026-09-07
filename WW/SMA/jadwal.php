<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/database.php";

$kelasDipilih = $_GET['kelas'] ?? '';

$qKelas = mysqli_query($conn, "SELECT DISTINCT kelas FROM jadwal ORDER BY kelas");

$where = $kelasDipilih ? "WHERE kelas='$kelasDipilih'" : "";
$queryJadwal = mysqli_query(
  $conn,
  "SELECT * FROM jadwal $where ORDER BY kelas, hari, jam_ke"
);

if(!$qKelas || !$queryJadwal){
  die(mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Website Sekolah</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-kuning">
  <div class="container">
     <img src="/WW/SMA/img/logo.png" class="logo">
     <b>SMKN 6</b>
    </a>
    <nav class="navbar navbar-expand-lg navbar-kuning">
  <div class="container">
   
    <button class="navbar-toggler" type="button"
      data-bs-toggle="collapse"
      data-bs-target="#menu"
      aria-controls="menu"
      aria-expanded="false"
      aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="#">Home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            Informasi Sekolah
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Sejarah</a></li>
            <li><a class="dropdown-item" href="visi.php">Visi & Misi</a></li>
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

      </ul>
    </div>

  </div>
</nav>
</nav>
    <div class="header-sekolah">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
      <img src="/WW/SMA/img/logo.png" class="logo">
      <div class="ms-3">
        <h5>SMKN 6 KOTA BENGKULU</h5>
        <small>SEKOLAH OKE</small>
      </div>
    </div>
    <div class="header-kontak">
      📞 (0274) 540937 <br>
      📍 Jl. Kp.Bahari Sumber Jaya
    Kec.Kp.Melayu,Kota Bengkulu
    </div>
  </div>
</div>


<div class="container my-5">
  <div class="card shadow border-0">
    <div class="card-body">

      <h4 class="fw-bold text-center mb-4">
        <i class="bi bi-calendar-week"></i> Jadwal Pembelajaran
      </h4>

      <!-- FILTER -->
      <form method="get" class="row justify-content-center mb-4">
        <div class="col-md-4">
          <select name="kelas" class="form-select" onchange="this.form.submit()">
            <option value="">-- Pilih Kelas --</option>
            <?php while($k = mysqli_fetch_assoc($qKelas)){ ?>
              <option value="<?= $k['kelas']; ?>"
                <?= ($kelasDipilih == $k['kelas']) ? 'selected' : ''; ?>>
                <?= $k['kelas']; ?>
              </option>
            <?php } ?>
          </select>
        </div>
      </form>

      
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead class="text-center">
            <tr>
              <th>Kelas</th>
              <th>Hari</th>
              <th>Jam</th>
              <th>Mata Pelajaran</th>
              <th>Guru</th>
            </tr>
          </thead>
          <tbody>
            <?php if(mysqli_num_rows($queryJadwal) > 0){ ?>
              <?php while($row = mysqli_fetch_assoc($queryJadwal)){ ?>
              <tr>
                <td class="text-center"><?= $row['kelas']; ?></td>
                <td class="text-center"><?= strtoupper($row['hari']); ?></td>
                <td class="text-center"><?= $row['jam_ke']; ?></td>
                <td><?= $row['mapel']; ?></td>
                <td><?= $row['guru']; ?></td>
              </tr>
              <?php } ?>
            <?php } else { ?>
              <tr>
                <td colspan="5" class="text-center text-muted">
                  Data jadwal belum tersedia
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<footer class="text-center py-3">
  <small>© <?= date('Y'); ?> SMKN 6 Kota Bengkulu</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
