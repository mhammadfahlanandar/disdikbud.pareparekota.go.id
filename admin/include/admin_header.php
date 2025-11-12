<?php
// Start session hanya jika belum aktif
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah admin sudah login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Tentukan base URL proyek kamu
$base_url = '/DISDIKBUD/admin/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f5f7fb;
    overflow-x: hidden;
}

/* ===== NAVBAR ===== */
.navbar {
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
.navbar-brand {
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}
.navbar-brand img {
    height: 45px;
    width: 45px;
    border-radius: 50%;
    background: #fff;
    padding: 3px;
}
.navbar .admin-name {
    font-weight: 500;
}

/* ===== OFFCANVAS MENU ===== */
.offcanvas-header {
    background-color: #0d6efd;
    color: #fff;
}
.offcanvas-body a {
    display: block;
    padding: 10px 0;
    color: #333;
    font-weight: 500;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}
.offcanvas-body a:hover {
    background: #eaf2ff;
    color: #0d6efd;
}

/* ===== MAIN CONTENT ===== */
.main-content {
    padding: 80px 30px 40px; /* jarak dari navbar */
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .navbar-brand img {
        height: 40px;
        width: 40px;
    }
}
</style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container-fluid">
    <!-- Tombol menu -->
    <button class="btn btn-light me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu">
      <i class="bi bi-list"></i>
    </button>

    <!-- Logo + Judul -->
    <a class="navbar-brand" href="<?= $base_url ?>dashboard.php">
      <span>ADMIN DISDIKBUD Parepare</span>
    </a>

    <!-- Nama admin -->
    <div class="d-flex align-items-center ms-auto text-light">
      <i class="bi bi-person-circle me-2"></i> 
      <span class="admin-name"><?= $_SESSION['admin'] ?></span>
    </div>
  </div>
</nav>

<!-- ===== OFFCANVAS MENU ===== -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu Admin</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <a href="<?= $base_url ?>dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="<?= $base_url ?>admin_berita.php"><i class="bi bi-newspaper me-2"></i> Berita</a>
    <a href="<?= $base_url ?>admin_sekretariat.php"><i class="bi bi-folder2-open me-2"></i> Berkas Sekretariat</a>
    <a href="<?= $base_url ?>admin_struktur.php"><i class="bi bi-diagram-3 me-2"></i> Struktur Organisasi</a>

    <hr>
    <h6 class="fw-bold text-muted">Pendidikan</h6>
    <a href="<?= $base_url ?>pendidikan/admin_data_asn.php"><i class="bi bi-person-badge me-2"></i> Data Guru</a>
    <a href="<?= $base_url ?>pendidikan/admin_smp.php"><i class="bi bi-building me-2"></i> Data SMP</a>
    <a href="<?= $base_url ?>pendidikan/admin_sd.php"><i class="bi bi-mortarboard me-2"></i> Data SD</a>
    <a href="<?= $base_url ?>pendidikan/admin_tk.php"><i class="bi bi-puzzle me-2"></i> Data TK</a>

    <hr>
    <a href="<?= $base_url ?>logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
  </div>
</div>

<!-- ===== MAIN CONTENT WRAPPER (untuk isi halaman lain) ===== -->
<div class="main-content">
  <div class="container">
