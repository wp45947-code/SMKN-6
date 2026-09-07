<?php
include "../../config/database.php";

/* ======================
   SIMPAN INPUT MANUAL
====================== */
if (isset($_POST['simpan_manual'])) {

  $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
  $kelas   = mysqli_real_escape_string($conn, $_POST['kelas']);
  $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);

  if ($nama != '') {
    mysqli_query($conn, "
      INSERT INTO siswa (nama, kelas, jurusan)
      VALUES ('$nama','$kelas','$jurusan')
    ");
  }

  header("Location: index.php");
  exit;
}

/* ======================
   IMPORT DARI CSV
====================== */
if (isset($_POST['simpan_csv'])) {

  $file = $_FILES['file_csv']['tmp_name'];

  if (($handle = fopen($file, "r")) !== FALSE) {

    fgetcsv($handle); // skip header

    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

      $nama    = mysqli_real_escape_string($conn, $data[0]);
      $kelas   = mysqli_real_escape_string($conn, $data[1]);
      $jurusan = mysqli_real_escape_string($conn, $data[2]);

      if ($nama != '') {
        mysqli_query($conn, "
          INSERT INTO siswa (nama, kelas, jurusan)
          VALUES ('$nama','$kelas','$jurusan')
        ");
      }
    }
    fclose($handle);
  }

  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Siswa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <!-- CARD MANUAL -->
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
          <strong>➕ Input Siswa Manual</strong>
        </div>
        <div class="card-body">
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Nama Siswa</label>
              <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Kelas</label>
              <input type="text" name="kelas" class="form-control" placeholder="Contoh: X RPL 1" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Jurusan</label>
              <input type="text" name="jurusan" class="form-control" placeholder="Contoh: RPL" required>
            </div>

            <button type="submit" name="simpan_manual" class="btn btn-primary">
              💾 Simpan
            </button>
          </form>
        </div>
      </div>

      <!-- CARD CSV -->
      <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
          <strong>📥 Import Siswa dari CSV</strong>
        </div>
        <div class="card-body">
          <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label">Upload File CSV</label>
              <input type="file" name="file_csv" class="form-control" accept=".csv" required>
              <small class="text-muted">
                Format kolom: <b>Nama, Kelas, Jurusan</b>
              </small>
            </div>

            <button type="submit" name="simpan_csv" class="btn btn-success">
              🚀 Import Data
            </button>
          </form>
        </div>
      </div>

      <!-- BACK -->
      <div class="text-center mt-4">
        <a href="index.php" class="btn btn-secondary">
          ⬅ Kembali
        </a>
      </div>

    </div>
  </div>
</div>

</body>
</html>
