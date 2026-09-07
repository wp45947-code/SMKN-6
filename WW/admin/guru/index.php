<?php
session_start();
if (!isset($_SESSION['login']) && !isset($_SESSION['admin'])) {
  header("Location: ../../auth/login.php");
  exit;
}
include "../../config/database.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Guru & Karyawan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <!-- DataTables -->
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

  <style>
    body{
      background:#f4f6f9;
    }
    .card{
      border:none;
      border-radius:15px;
    }
    table img{
      border-radius:50%;
      object-fit:cover;
    }
    .btn{
      border-radius:8px;
    }
  </style>
</head>
<body>

<div class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">
      <i class="bi bi-people-fill"></i> Data Guru & Karyawan
    </h4>
    <a href="tambah.php" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Data
    </a>
  </div>

  <!-- Card -->
  <div class="card shadow-sm">
    <div class="card-body">

      <div class="table-responsive">
        <table id="tabel" class="table table-hover align-middle">
          <thead class="table-primary">
            <tr class="text-center">
              <th width="80">Foto</th>
              <th>Nama</th>
              <th>Pendidikan</th>
              <th>Jabatan</th>
              <th>Bidang Studi</th>
              <th width="120">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $q = mysqli_query($conn, "SELECT * FROM guru ORDER BY nama ASC");
            while ($d = mysqli_fetch_assoc($q)) {
            ?>
            <tr>
              <td class="text-center">
                <?php if (!empty($d['foto'])) { ?>
                  <img src="../../uploads/guru/<?= $d['foto']; ?>" width="50" height="50">
                <?php } else { ?>
                  <span class="text-muted">-</span>
                <?php } ?>
              </td>
              <td class="fw-semibold"><?= htmlspecialchars($d['nama']); ?></td>
              <td><?= htmlspecialchars($d['pendidikan']); ?></td>
              <td><?= htmlspecialchars($d['jabatan']); ?></td>
              <td><?= htmlspecialchars($d['bidang_studi']); ?></td>
              <td class="text-center">
                <a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <a href="hapus.php?id=<?= $d['id']; ?>" 
                   class="btn btn-danger btn-sm"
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

  <!-- Footer -->
  <div class="mt-3">
    <a href="../../dashboard.php" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
  </div>

</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function () {
  $('#tabel').DataTable({
    language: {
      search: "Cari:",
      lengthMenu: "Tampilkan _MENU_ data",
      info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
      paginate: {
        previous: "‹",
        next: "›"
      }
    }
  });
});
</script>

</body>
</html>
