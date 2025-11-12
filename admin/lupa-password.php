<?php
session_start();
include("../db.php");

$message = "";

if(isset($_POST['reset'])){
    $username = trim($_POST['username']);

    $stmt = mysqli_prepare($conn, "SELECT id FROM admin WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if($res && mysqli_num_rows($res) > 0){
        $admin = mysqli_fetch_assoc($res);
        $token = bin2hex(random_bytes(16)); // token aman
        $upd = mysqli_prepare($conn, "UPDATE admin SET reset_token = ? WHERE id = ?");
        mysqli_stmt_bind_param($upd, "si", $token, $admin['id']);
        mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);

        // untuk testing kita tampilkan link. Di production: kirim email.
        $reset_link = "http://localhost/DISDIKBUD/admin/reset-password.php?token=$token";
        $message = "Link reset password dibuat: <a href='$reset_link'>$reset_link</a>";
    } else {
        $message = "Username tidak ditemukan!";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{margin:0;font-family:'Poppins',sans-serif;height:100vh;display:flex;justify-content:center;align-items:center;background:url('../img/disdikbud.jpg') center/cover no-repeat;position:relative;}
body::before{content:"";position:absolute;inset:0;background-color: rgba(0,0,80,0.55);}
.card-reset{position:relative;width:420px;padding:40px;border-radius:12px;box-shadow:0 8px 25px rgba(0,0,0,0.25);background-color:#fff;z-index:1;}
.card-reset h3{text-align:center;color:#007bff;margin-bottom:25px;font-weight:600;}
.btn-primary{background:#007bff;border:#007bff;transition:.3s;}
.btn-primary:hover{background:#0056b3;border:#0056b3;}
.text-link{text-decoration:none;font-size:.9rem;}
.text-link:hover{text-decoration:underline;}
.alert a{text-decoration:underline;}
</style>
</head>
<body>
<div class="card card-reset">
    <h3>Lupa Password Admin</h3>

    <?php if($message != ""): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Masukkan username admin" required>
        </div>
        <button type="submit" name="reset" class="btn btn-primary w-100">Buat Link Reset</button>
    </form>

    <div class="text-center mt-3">
        <a href="login.php" class="text-link">Kembali ke Login</a>
    </div>
</div>
</body>
</html>
