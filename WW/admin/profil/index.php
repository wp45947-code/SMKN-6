<?php
session_start();
if(!isset($_SESSION['login']) && !isset($_SESSION['admin'])){
 header("Location: ../../auth/login.php"); exit;
}
include "../../config/database.php";
$row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM profil_sekolah WHERE id=1"));
if(isset($_POST['simpan'])){
 $visi = mysqli_real_escape_string($conn,$_POST['visi']);
 $misi = mysqli_real_escape_string($conn,$_POST['misi']);
 $sejarah = mysqli_real_escape_string($conn,$_POST['sejarah']);
 mysqli_query($conn,"UPDATE profil_sekolah SET visi='$visi', misi='$misi', sejarah='$sejarah' WHERE id=1");
 header("Location: index.php?ok=1");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Profil Sekolah</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h4>Profil Sekolah</h4>
<?php if(isset($_GET['ok'])) echo '<div class="alert alert-success">Tersimpan</div>'; ?>
<form method="post">
<div class="mb-3">
<label class="form-label">Visi</label>
<textarea name="visi" class="form-control" rows="3"><?php echo $row['visi']; ?></textarea>
</div>
<div class="mb-3">
<label class="form-label">Misi</label>
<textarea name="misi" class="form-control" rows="4"><?php echo $row['misi']; ?></textarea>
</div>
<div class="mb-3">
<label class="form-label">Sejarah</label>
<textarea name="sejarah" class="form-control" rows="6"><?php echo $row['sejarah']; ?></textarea>
</div>
<button class="btn btn-primary" name="simpan">Simpan</button>
<a href="../../dashboard.php" class="btn btn-secondary">Kembali</a>
</form>
</div>
</body>
</html>
