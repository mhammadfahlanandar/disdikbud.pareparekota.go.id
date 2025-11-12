<?php
session_start();
include("../db.php");

if(isset($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit;
}

$error = "";

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM admin WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if($res && mysqli_num_rows($res) > 0){
        $admin = mysqli_fetch_assoc($res);
        if(password_verify($password, $admin['password'])){
            $_SESSION['admin'] = $admin['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    } else {
        $error = "Username atau password salah!";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin - Dinas Pendidikan & Kebudayaan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: url('../img/disdikbud.jpg') center/cover no-repeat;
  position: relative;
  overflow: hidden;
}
body::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(0,0,60,0.75), rgba(0,0,100,0.65));
  backdrop-filter: blur(3px);
}

/* CARD LOGIN */
.card-login {
  position: relative;
  width: 400px;
  padding: 40px 30px;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.15);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255,255,255,0.25);
  color: #fff;
  z-index: 1;
  text-align: center;
  animation: fadeIn 1s ease-in-out;
}
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(-20px);}
  to {opacity: 1; transform: translateY(0);}
}
.card-login h3 {
  color: #fff;
  font-weight: 600;
  margin-bottom: 10px;
}
.card-login .admin-alert {
  background: rgba(255,0,0,0.2);
  color: #ffdddd;
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 20px;
  font-size: 0.9rem;
  border: 1px solid rgba(255,255,255,0.25);
}
.form-control {
  border-radius: 10px;
  background: rgba(255,255,255,0.15);
  color: #fff;
  border: 1px solid rgba(255,255,255,0.25);
  transition: 0.3s;
}
.form-control::placeholder {
  color: #eee;
}
.form-control:focus {
  background: rgba(255,255,255,0.25);
  border-color: #00b4ff;
  box-shadow: none;
  color: #fff;
}
.btn-primary {
  background: linear-gradient(135deg, #007bff, #0056b3);
  border: none;
  border-radius: 10px;
  padding: 10px;
  transition: 0.3s;
  font-weight: 500;
}
.btn-primary:hover {
  background: linear-gradient(135deg, #0056b3, #004199);
  transform: translateY(-2px);
}
.text-link {
  color: #aad4ff;
  text-decoration: none;
  font-size: 0.9rem;
}
.text-link:hover { text-decoration: underline; color: #fff; }
.login-info {
  font-size: 0.85rem;
  color: #ddd;
  text-align: left;
  margin-top: 20px;
  line-height: 1.5;
}
.login-info ul { padding-left: 20px; }
.alert-danger {
  background: rgba(255,0,0,0.25);
  color: #fff;
  border: none;
}
</style>
</head>
<body>
<div class="card card-login">
    <div class="admin-alert">
        <i class="bi bi-shield-lock-fill me-2"></i>
        <strong>PERINGATAN!</strong> Halaman ini hanya untuk <b>Administrator Dinas Pendidikan & Kebudayaan</b>.
    </div>

    <h3><i class="bi bi-person-circle me-2"></i>Login Admin</h3>
    <p class="mb-4 text-light">Masukkan kredensial untuk mengakses panel admin</p>

    <?php if($error != ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="lupa-password.php" class="text-link"><i class="bi bi-question-circle"></i> Lupa Password?</a>
    </div>

    <div class="login-info">
        <ul>
            <li>Gunakan akun resmi admin Dinas Pendidikan & Kebudayaan.</li>
            <li>Pastikan data login tidak dibagikan ke pihak lain.</li>
            <li>Gunakan koneksi aman saat mengakses halaman ini.</li>
        </ul>
    </div>
</div>
</body>
</html>
