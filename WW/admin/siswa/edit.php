<?php
session_start();
if(!isset($_SESSION['login']) && !isset($_SESSION['admin'])){
 header("Location: ../../auth/login.php"); exit;
}
include "../../config/database.php";
$id=$_GET['id'];
$d=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM siswa WHERE id='$id'"));
if(isset($_POST['update'])){
 mysqli_query($conn,"UPDATE siswa SET 
 nama='$_POST[nama]',
 kelas='$_POST[kelas]',
 jurusan='$_POST[jurusan]'
 WHERE id='$id'");
 header("Location: index.php");
}
?>
<form method="post">
<input name="nama" value="<?php echo $d['nama'];?>">
<input name="kelas" value="<?php echo $d['kelas'];?>">
<input name="jurusan" value="<?php echo $d['jurusan'];?>">
<button name="update">Update</button>
</form>