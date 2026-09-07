<?php
include "../../config/database.php";

if (isset($_POST['simpan'])) {
    $nama       = htmlspecialchars($_POST['nama']);
    $pendidikan = htmlspecialchars($_POST['pendidikan']);
    $jabatan    = htmlspecialchars($_POST['jabatan']);
    $bidang     = htmlspecialchars($_POST['bidang']);

    // Upload Foto
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    if ($foto != '') {
        $ext = pathinfo($foto, PATHINFO_EXTENSION);
        $namaFoto = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($tmp, "../../uploads/guru/" . $namaFoto);
    } else {
        $namaFoto = '';
    }

    mysqli_query($conn, "INSERT INTO guru 
        (nama, pendidikan, jabatan, bidang, foto)
        VALUES 
        ('$nama','$pendidikan','$jabatan','$bidang','$namaFoto')
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Guru</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }
        .card{
            border:none;
            border-radius:15px;
        }
        .form-control{
            border-radius:10px;
        }
        .btn{
            border-radius:10px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-person-plus"></i> Tambah Data Guru
                    </h5>
                </div>

                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Nama Guru</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama guru" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan" class="form-control" placeholder="Contoh: S.Pd, M.Pd">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Guru Tetap">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bidang Studi</label>
                            <input type="text" name="bidang" class="form-control" placeholder="Contoh: Matematika">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Guru</label>
                            <input type="file" name="foto" class="form-control">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" name="simpan" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
