<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#0d6efd,#20c997);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}
.login-box{
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
    width:100%;
    max-width:380px;
}
</style>
</head>
<body>

<div class="login-box">

    <h4 class="text-center mb-3">Admin SMKN</h4>

    <form method="POST" action="proses_login.php">
        <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button class="btn btn-primary w-100 mb-2">Login</button>

        <!-- TOMBOL KEMBALI -->
        <a href="../index.php" class="btn btn-secondary w-100">
            Kembali ke Halaman Utama
        </a>
    </form>

</div>

</body>
</html>