<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Struktur Organisasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-kuning">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="/WW/SMA/img/logo.png" class="logo me-2">
      <b>SMKN 6</b>
    </a>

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

<!-- HEADER SEKOLAH (SUDAH DISAMAKAN) -->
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
    <div class="card-body p-4">

      <h3 class="fw-bold text-center mb-4">
        <i class="bi bi-bullseye"></i> Visi & Misi SMKN 6 Kota Bengkulu
      </h3>

      <div class="row align-items-center">
        
        <!-- GAMBAR -->
        <div class="col-lg-5 mb-4 text-center">
          <img src="visi misi.jpeg" class="img-fluid rounded shadow" alt="Visi dan Misi">
        </div>

        <!-- VISI & MISI -->
        <div class="col-lg-7">

          <!-- VISI -->
          <div class="mb-4">
            <span class="badge bg-primary px-4 py-2 mb-2 fs-6">VISI</span>
            <p class="mt-3 fs-5 fw-semibold">
              Mewujudkan lulusan yang 
              <strong>kompeten, berbudaya, dan religius</strong> 
              pada tahun <strong>2030</strong>.
            </p>
          </div>

          <!-- MISI -->
          <div>
            <span class="badge bg-success px-4 py-2 mb-3 fs-6">MISI</span>
            <ul class="list-group list-group-flush fs-6">

              <li class="list-group-item">
                <i class="bi bi-check-circle-fill text-success me-2"></i>
                Mewujudkan sumber daya manusia yang memiliki kompetensi 
                <strong>soft skill</strong> dan <strong>hard skill</strong> 
                bidang <strong>APHP, Teknik Otomotif, dan Teknik Informatika</strong>.
              </li>

              <li class="list-group-item">
                <i class="bi bi-check-circle-fill text-success me-2"></i>
                Mewujudkan pembelajaran berbasis kompetensi, kewirausahaan, 
                teknologi informasi, dan peduli lingkungan.
              </li>

              <li class="list-group-item">
                <i class="bi bi-check-circle-fill text-success me-2"></i>
                Mewujudkan pelayanan prima kepada pelanggan dengan penerapan 
                sistem manajemen mutu.
              </li>

              <li class="list-group-item">
                <i class="bi bi-check-circle-fill text-success me-2"></i>
                Mewujudkan kerja sama dengan dunia kerja berstandar 
                nasional dan internasional.
              </li>

              <li class="list-group-item">
                <i class="bi bi-check-circle-fill text-success me-2"></i>
                Melaksanakan budaya kerja 
                <strong>ringkas, rapi, resik, rawat, dan rajin (5R)</strong> 
                di lingkungan sekolah.
              </li>

            </ul>
          </div>

        </div>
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
