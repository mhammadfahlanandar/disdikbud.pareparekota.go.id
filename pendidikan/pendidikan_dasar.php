<?php 
include '../include/header.php'; // Header umum
include '../include/config.php'; 
?>

<!-- Bootstrap CSS & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
.main-wrapper {
  padding: 60px 20px;
  background: linear-gradient(#f8faff, #eef3ff);
  min-height: 80vh;
  position: relative;
}

.back-btn {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  background: #0d6efd;
  color: #fff;
  padding: 6px 14px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
  margin-bottom: 20px;
  transition: background 0.3s;
}

.back-btn:hover {
  background: #084298;
  color: #fff;
}

.main-wrapper h2 {
  text-align: center;
  font-weight: 700;
  color: #002b5b;
  margin-bottom: 50px;
  text-transform: uppercase;
}

.card-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
}

.card {
  width: 220px;
  border-radius: 15px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
  transition: transform 0.3s;
  padding: 20px;
  text-align: center;
  background-color: #fff;
}

.card:hover {
  transform: translateY(-5px);
}

.card i {
  font-size: 60px;
  color: #0d6efd;
  margin-bottom: 15px;
}

.card h5 {
  color: #002b5b;
  font-weight: 600;
}

.card p {
  font-size: 0.9rem;
  color: #444;
}

.btn-detail {
  background-color: #0d6efd;
  color: #fff;
  border-radius: 6px;
  padding: 5px 10px;
  text-decoration: none;
  display: inline-block;
  margin-top: 10px;
}

.btn-detail:hover {
  background-color: #084298;
  color: #fff;
}
</style>

<section class="main-wrapper">
  <div class="container">
    
    <!-- Tombol Kembali -->
    <a href="data-sekolah.php" class="back-btn"><i class="bi bi-arrow-left"></i> Kembali</a>

    <h2>PENDIDIKAN DASAR KOTA PAREPARE</h2>

    <div class="card-container">
      <!-- Card SD -->
      <div class="card">
        <i class="bi bi-mortarboard-fill"></i>
        <h5>Sekolah Dasar (SD)</h5>
        <p>Pendidikan dasar untuk anak usia 6-12 tahun di Kota Parepare.</p>
        <a href="data_sd.php" class="btn-detail">Lihat Sekolah SD</a>
      </div>

      <!-- Card SMP -->
      <div class="card">
        <i class="bi bi-journal-bookmark-fill"></i>
        <h5>Sekolah Menengah Pertama (SMP)</h5>
        <p>Pendidikan menengah pertama untuk anak usia 12-15 tahun di Kota Parepare.</p>
        <a href="smp.php" class="btn-detail">Lihat Sekolah SMP</a>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include '../include/footer.php'; ?>
