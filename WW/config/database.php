<?php
$host = "sql213.infinityfree.com";
$user = "if0_40971787";
$pass = "Bx86xn9buHVnE";
$db   = "if0_40971787_smkn61";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal!");
}
?>
