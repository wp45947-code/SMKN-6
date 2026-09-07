<?php
include "../../config/database.php";
$id=$_GET['id'];
$d=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM guru WHERE id='$id'"));
if(isset($_POST['update'])){
 $nama=$_POST['nama'];
 $pend=$_POST['pendidikan'];
 $jab=$_POST['jabatan'];
 $bid=$_POST['bidang'];
 if(!empty($_FILES['foto']['name'])){
   $foto=$_FILES['foto']['name'];
   move_uploaded_file($_FILES['foto']['tmp_name'], "../../uploads/guru/".$foto);
   mysqli_query($conn,"UPDATE guru SET nama='$nama',pendidikan='$pend',jabatan='$jab',bidang_studi='$bid',foto='$foto' WHERE id='$id'");
 }else{
   mysqli_query($conn,"UPDATE guru SET nama='$nama',pendidikan='$pend',jabatan='$jab',bidang_studi='$bid' WHERE id='$id'");
 }
 header("Location: index.php");
}
?>
<form method="post" enctype="multipart/form-data">
<input name="nama" value="<?php echo $d['nama'];?>">
<input name="pendidikan" value="<?php echo $d['pendidikan'];?>">
<input name="jabatan" value="<?php echo $d['jabatan'];?>">
<input name="bidang" value="<?php echo $d['bidang_studi'];?>">
<input type="file" name="foto">
<button name="update">Update</button>
</form>