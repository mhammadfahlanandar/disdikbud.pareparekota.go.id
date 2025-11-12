<?php
// include/header.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dinas Pendidikan dan Kebudayaan Kota Parepare</title>

  <!-- Bootstrap CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      padding-top: 80px;
      background-color: #f8f9fa;
    }

    /* ===== Navbar ===== */
    .navbar {
      backdrop-filter: blur(10px);
      background: rgba(0, 91, 187, 0.9);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      transition: all 0.4s ease-in-out;
      padding: 15px 25px;
    }
    .navbar.scrolled {
      background: rgba(0, 91, 187, 0.95);
      box-shadow: 0 4px 30px rgba(0,0,0,0.25);
    }

    /* Logo & brand */
    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .navbar-brand .logo {
      height: 50px;
      transition: transform 0.3s ease;
    }
    .navbar-brand .logo:hover { transform: scale(1.08); }
    .brand-text {
      color: #fff;
      font-size: 1.1rem;
      font-weight: 600;
    }

    /* Navbar links */
    .navbar-nav .nav-link {
      color: #fff !important;
      font-weight: 500;
      margin: 0 6px;
      position: relative;
      transition: color 0.3s ease;
    }
    .navbar-nav .nav-link::after {
      content: "";
      position: absolute;
      bottom: -4px;
      left: 0;
      width: 0;
      height: 2px;
      background: #ffe082;
      transition: width 0.3s ease;
    }
    .navbar-nav .nav-link:hover::after { width: 100%; }
    .navbar-nav .nav-link:hover { color: #ffe082 !important; }

    /* Dropdown */
    .dropdown-menu {
      border-radius: 10px;
      border: none;
      padding: 8px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
    .dropdown-item { font-weight: 500; border-radius: 6px; transition: background 0.2s ease; }
    .dropdown-item:hover { background: #007bff; color: #fff; }

    /* Login button */
    .btn-login {
      background: linear-gradient(135deg, #fff, #ffe082);
      color: #004085 !important;
      font-weight: 600;
      border-radius: 25px;
      padding: 7px 18px;
      display: flex;
      align-items: center;
      gap: 8px;
      border: none;
      transition: all 0.3s ease;
    }
    .btn-login:hover {
      background: linear-gradient(135deg, #ffe082, #fff);
      transform: scale(1.08);
      box-shadow: 0 4px 15px rgba(255,255,255,0.4);
    }

    /* Responsive */
    @media (max-width: 992px) {
      .navbar { padding: 12px 18px; }
      .navbar-brand .logo { height: 45px; }
      .brand-text { font-size: 1rem; }
      .navbar-collapse { background: rgba(0,91,187,0.95); border-radius: 15px; padding: 10px; }
      .btn-login { width: 100%; justify-content: center; margin-top: 10px; }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">
    <!-- Logo -->
    <a class="navbar-brand" href="/DISDIKBUD/index.php">
      <img src="/DISDIKBUD/img/logo_parepare.png" alt="Logo Parepare" class="logo">
      <img src="/DISDIKBUD/img/logo_dispen.png" alt="Logo Disdikbud" class="logo">
      <span class="brand-text">Dinas Pendidikan dan Kebudayaan</span>
    </a>

    <!-- Toggle -->
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <i class="bi bi-list" style="font-size:1.8rem;"></i>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="/DISDIKBUD/index.php">Beranda</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Profil</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/DISDIKBUD/profil/sejarah.php">Sejarah</a></li>
            <li><a class="dropdown-item" href="/DISDIKBUD/profil/visi-misi.php">Visi & Misi</a></li>
            <li><a class="dropdown-item" href="/DISDIKBUD/profil/struktur.php">Struktur Organisasi</a></li>
            <li><a class="dropdown-item" href="/DISDIKBUD/profil/profil-dinas.php">Profil Dinas</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Pendidikan</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/DISDIKBUD/pendidikan/data-sekolah.php">Data Bidang Pendidikan</a></li>
            <li><a class="dropdown-item" href="/DISDIKBUD/pendidikan/pmgtk.php">Data Bidang PMGTK</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kebudayaan</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/DISDIKBUD/kebudayaan/habibie.php">Museum</a></li>
            <li><a class="dropdown-item" href="/DISDIKBUD/kebudayaan/cagar-budaya.php">Cagar Budaya</a></li>
            <li><a class="dropdown-item" href="/DISDIKBUD/kebudayaan/seni-tradisi.php">Seni & Tradisi</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="/DISDIKBUD/kontak.php">Kontak</a></li>

        <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
          <a class="btn-login" href="/DISDIKBUD/admin/login.php">
            <i class="bi bi-lock-fill"></i> Login Admin
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Bootstrap JS Bundle (Popper sudah termasuk) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Navbar scroll effect -->
<script>
  window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if(window.scrollY > 40) navbar.classList.add('scrolled');
    else navbar.classList.remove('scrolled');
  });
</script>
