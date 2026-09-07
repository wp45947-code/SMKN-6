<?php
session_start();
$username = $_POST['username'];
$password = $_POST['password'];

// DEMO LOGIN
if($username==='admin' && $password==='admin123'){
    $_SESSION['login']=true;
    $_SESSION['username']='admin';
    header("Location: ../dashboard.php"); exit;
}

include "../config/database.php";
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$data  = mysqli_fetch_assoc($query);

if ($data && password_verify($password, $data['password'])) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    header("Location: ../dashboard.php");
} else {
    echo "<script>alert('Login gagal');window.location='login.php';</script>";
}
?>
