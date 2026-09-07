<?php
session_start();
if (!isset($_SESSION['login']) && !isset($_SESSION['admin'])) {
  header("Location: ../../auth/login.php");
  exit;
}
include "../../config/database.php";

$total = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM siswa"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f4f6f9;
    }
    .header-card {
      background: linear-gradient(135deg, #0d6efd, #4dabf7);
      color: white;
    }
    .table thead th {
      vertical-align: middle;
    }
    .table tbody tr:hover {
      background-color: #f1f5ff;
    }
  </style>
</head>
<body>

<div class="container py-4">

  <!-- HEADER -->
  <div class="card header-card shadow-sm mb-4">
    <div class="card-body d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-1">
          <i class="bi bi-people-fill"></i> Data Siswa
        </h4>
        <small>Manajemen data siswa sekolah</small>
      </div>
      <a href="tambah.php" class="btn btn-light fw-semibold">
        <i class="bi bi-plus-circle"></i> Tambah Siswa
      </a>
    </div>
  </div>

  <!-- INFO -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex align-items-center">
          <div class="me-3 fs-1 text-primary">
            <i class="bi bi-person-lines-fill"></i>
          </div>
          <div>
            <h6 class="mb-0">Total Siswa</h6>
            <h4 class="fw-bold mb-0"><?= $total ?></h4>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- TABLE -->
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-primary text-center">
            <tr>
              <th width="60">No</th>
              <th>Nama</th>
              <th width="140">Kelas</th>
              <th width="140">Jurusan</th>
              <th width="120">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $no = 1;
          $q = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama ASC");
          while ($d = mysqli_fetch_assoc($q)) {
          ?>
            <tr>
              <td class="text-center"><?= $no++ ?></td>
              <td><?= htmlspecialchars($d['nama']) ?></td>
              <td class="text-center">
                <span class="badge bg-info"><?= $d['kelas'] ?></span>
              </td>
              <td class="text-center">
                <span class="badge bg-secondary"><?= $d['jurusan'] ?></span>
              </td>
              <td class="text-center">
                <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm" title="Edit">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <a href="hapus.php?id=<?= $d['id'] ?>"
                   class="btn btn-danger btn-sm"
                   title="Hapus"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <div class="mt-4">
    <a href="../../dashboard.php" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
  </div>

</div>

</body>
</html>
