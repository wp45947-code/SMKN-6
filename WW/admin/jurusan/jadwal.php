<?php
session_start();
if(!isset($_SESSION['login']) && !isset($_SESSION['admin'])){
  header("Location: ../../auth/login.php");
  exit;
}
include "../../config/database.php";

$kelasDipilih = $_GET['kelas'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Jadwal Pembelajaran</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- DataTables -->
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f4f6f9;
    }
    .header-card {
      background: linear-gradient(135deg, #198754, #20c997);
      color: #fff;
    }
    .table thead th {
      vertical-align: middle;
      text-align: center;
    }
    .table tbody td {
      vertical-align: middle;
    }
    .table tbody tr:hover {
      background-color: #f1f9f6;
    }
  </style>
</head>
<body>

<div class="container py-4">

  <div class="card header-card shadow-sm mb-4">
    <div class="card-body d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-0">
          <i class="bi bi-calendar-week"></i> Jadwal Pembelajaran
        </h4>
        <small>Manajemen jadwal kelas</small>
      </div>
      <a href="tambah.php" class="btn btn-light fw-semibold">
        <i class="bi bi-plus-circle"></i> Tambah Jadwal
      </a>
    </div>
  </div>

  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form method="get" class="row g-3 align-items-center">
        <div class="col-md-4">
          <label class="form-label fw-semibold">
            <i class="bi bi-funnel"></i> Filter Kelas
          </label>
          <select name="kelas" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Kelas</option>
            <?php
            $qk = mysqli_query($conn,"SELECT * FROM kelas");
            while($k = mysqli_fetch_assoc($qk)){
              $sel = ($kelasDipilih == $k['nama_kelas']) ? "selected" : "";
              echo "<option value='{$k['nama_kelas']}' $sel>{$k['nama_kelas']}</option>";
            }
            ?>
          </select>
        </div>
      </form>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table id="tabel" class="table table-bordered table-hover align-middle">
          <thead class="table-success">
            <tr>
              <th>Kelas</th>
              <th>Hari</th>
              <th>Jam Ke</th>
              <th>Mata Pelajaran</th>
              <th>Guru</th>
              <th width="90">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $where = $kelasDipilih ? "WHERE kelas='$kelasDipilih'" : "";
          $q = mysqli_query($conn,"SELECT * FROM jadwal $where ORDER BY kelas, hari, jam_ke");

          while($d = mysqli_fetch_assoc($q)){
          ?>
            <tr>
              <td class="text-center">
                <span class="badge bg-primary"><?= $d['kelas']; ?></span>
              </td>
              <td class="text-center">
                <span class="badge bg-info text-dark"><?= $d['hari']; ?></span>
              </td>
              <td class="text-center">
                <span class="badge bg-warning text-dark">Ke-<?= $d['jam_ke']; ?></span>
              </td>
              <td><?= $d['mapel']; ?></td>
              <td><?= $d['guru']; ?></td>
              <td class="text-center">
                <a href="hapus.php?id=<?= $d['id']; ?>"
                   class="btn btn-danger btn-sm"
                   title="Hapus Jadwal"
                   onclick="return confirm('Yakin hapus jadwal?')">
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

  <div class="mt-4">
    <a href="../../dashboard.php" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
  </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
  $('#tabel').DataTable({
    pageLength: 10,
    lengthChange: false,
    language: {
      search: "Cari:",
      paginate: {
        next: "›",
        previous: "‹"
      }
    }
  });
});
</script>

</body>
</html>
