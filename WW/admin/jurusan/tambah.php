<?php 
include "../../config/database.php"; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Jadwal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">

    <!-- FORM MANUAL -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <strong>Tambah Jadwal Manual</strong>
        </div>
        <div class="card-body">
          <form method="post">
            <input type="text" name="kelas" class="form-control mb-2" placeholder="Kelas" required>

            <select name="hari" class="form-control mb-2" required>
              <option value="">Pilih Hari</option>
              <option>SENIN</option>
              <option>SELASA</option>
              <option>RABU</option>
              <option>KAMIS</option>
              <option>JUMAT</option>
            </select>

            <input type="number" name="jam_ke" class="form-control mb-2" placeholder="Jam Ke" required>
            <input type="text" name="mapel" class="form-control mb-2" placeholder="Mata Pelajaran" required>
            <input type="text" name="guru" class="form-control mb-3" placeholder="Nama Guru" required>

            <button name="simpan" class="btn btn-primary w-100">💾 Simpan</button>
          </form>
        </div>
      </div>
    </div>

    <!-- FORM CSV -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
          <strong>Import Jadwal via CSV</strong>
        </div>
        <div class="card-body">
          <form method="post" enctype="multipart/form-data">
            <input type="file" name="file_csv" class="form-control mb-3" accept=".csv" required>
            <button name="import" class="btn btn-success w-100">📂 Import CSV</button>
          </form>
