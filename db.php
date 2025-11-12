<?php
// ====== KONFIGURASI DATABASE ======
$host = "localhost"; // server database (default XAMPP)
$user = "root";      // username database (default XAMPP)
$pass = "";          // password database (default XAMPP)
$db   = "db_disdikbud"; // nama database

// ====== KONEKSI ======
$conn = mysqli_connect($host, $user, $pass, $db);

// ====== CEK KONEKSI ======
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
