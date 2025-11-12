<?php
session_start();
include("../db.php");

$message = "";
$token = isset($_GET['token']) ? trim($_GET['token']) : '';

if($token == '') {
    die("Token tidak valid.");
}

// cek token
$stmt = mysqli_prepare($conn, "SELECT id, username FROM admin WHERE reset_token = ?");
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if(!$res || mysqli_num_rows($res) == 0){
    die("Token tidak valid atau sudah digunakan.");
}
$admin = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if(isset($_POST['submit'])){
    $newUsername = trim($_POST['username']);
    $p1 = $_POST['password1'];
    $p2 = $_POST['password2'];

    if($newUsername == ''){
        $message = "Username tidak boleh kosong!";
    } elseif($p1 !== $p2){
        $message = "Password dan konfirmasi tidak cocok!";
    } else {
        // Update username dan password sekaligus
        $hash = password_hash($p1, PASSWORD_DEFAULT);
        $upd = mysqli_prepare($conn, "UPDATE admin SET username = ?, password = ?, reset_token = NULL WHERE id = ?");
        mysqli_stmt_bind_param($upd, "ssi", $newUsername, $hash, $admin['id']);
        mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);

        $message = "Username dan password berhasil diubah. <a href='login.php'>Kembali ke Login</a>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Username & Password Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{margin:0;font-family:'Poppins',sans-serif;height:100vh;display:flex;justify-content:center;align-items:center;background:url('../img/disdikbud.jpg') center/cover no-repeat;position:relative;}
body::before{content:"";position:absolute;inset:0;background-color: rgba(0,0,80,0.55);}
.card-reset{position:relative;width:420px;padding:40px;border-radius:12px;box-shadow:0 8px 25px rgba(0,0,0,0.25);background-color:#fff;z-index:1;}
.card-reset h3{text-align:center;color:#007bff;margin-bottom:25px;font-weight:600;}
.btn-primary{background:#007bff;border:#007bff;transition:.3s;}
.btn-primary:hover{background:#0056b3;border:#0056b3;}
.alert a{text-decoration:underline;}
</style>
</head>
<body>
<div class="card card-reset">
    <h3>Reset Username & Password Admin</h3>

    <?php if($message != ""): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <?php if($message == "" || strpos($message,'berhasil') === false): ?>
    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username Baru" value="<?= htmlspecialchars($admin['username']) ?>" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password1" class="form-control" placeholder="Password Baru" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password2" class="form-control" placeholder="Konfirmasi Password Baru" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary w-100">Ganti Username & Password</button>
    </form>
    <?php endif; ?>
</div>
</body>
</html>
