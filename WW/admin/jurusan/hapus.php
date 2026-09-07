<?php
session_start();
if(!isset($_SESSION['login']) && !isset($_SESSION['admin'])){
  header("Location: ../../auth/login.php");
  exit;
}

include "../../config/database.php";

$id = $_GET['id'] ?? '';

if($id != ''){
  mysqli_query($conn, "DELETE FROM jadwal WHERE id='$id'");
}

/* setelah hapus → kembali ke halaman jadwal */
header("Location: jadwal.php");
exit;
