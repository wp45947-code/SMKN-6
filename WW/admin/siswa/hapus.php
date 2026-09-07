<?php include "../../config/database.php";
mysqli_query($conn,"DELETE FROM siswa WHERE id='$_GET[id]'");
header("Location: index.php");