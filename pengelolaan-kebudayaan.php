<?php include 'include/header.php'; ?>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
/* ===== PENGELOLAAN KEBUDAYAAN STYLE ===== */
.kebudayaan-wrapper {
  background: linear-gradient(180deg, #f8fbff 0%, #eef3ff 100%);
  min-height: 100vh;
  padding: 80px 20px;
}

.kebudayaan-wrapper h2 {
  text-align: center;
  color: #002b5b;
  font-weight: 800;
  letter-spacing: 1px;
  margin-bottom: 30px;
  text-transform: uppercase;
  position: relative;
}

.kebudayaan-wrapper h2::after {
  content: "";
  width: 80px;
  height: 4px;
  background: #004aad;
  display: block;
  margin: 12px auto 0;
  border-radius: 2px;
}

/* === Deskripsi Section === */
.description-container {
  background: #ffffff;
  border-left: 5px solid #004aad;
  border-radius: 12px;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
  max-width: 900px;
  margin: 0 auto 70px;
  padding: 30px 35px;
  text-align: center;
  transition: all 0.3s ease;
}

.description-container:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
}

.description-container p {
  color: #333;
  font-size: 1.05rem;
  line-height: 1.8;
  margin-bottom: 0;
}

.description-container strong {
  color: #004aad;
}

/* === Card Section === */
.card-container {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 50px;
}

.card-item {
  background: white;
  border-radius: 18px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
  text-align: center;
  width: 300px;
  padding: 40px 25px;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.card-item::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 6px;
  background: linear-gradient(90deg, #004aad, #0084ff);
  border-top-left-radius: 18px;
  border-top-right-radius: 18px;
}

.card-item:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
}

.card-icon {
  font-size: 60px;
  color: #004aad;
  margin-bottom: 20px;
  transition: color 0.3s ease;
}

.card-item:hover .card-icon {
  color: #002f6c;
}

.card-item h4 {
  color: #003366;
  font-weight: 700;
  margin-bottom: 15px;
  font-size: 1.2rem;
}

.card-item p {
  color: #555;
  font-size: 0.95rem;
  margin-bottom: 25px;
  line-height: 1.5;
}

.btn-detail {
  background: linear-gradient(90deg, #004aad, #007bff);
  color: white;
  padding: 10px 22px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}

.btn-detail:hover {
  background: linear-gradient(90deg, #00327a, #005ecc);
  text-decoration: none;
  color: #fff;
}

@media (max-width: 768px) {
  .card-item {
    width: 90%;
  }
}
</style>

<section class="kebudayaan-wrapper">
  <div class="container" data-aos="fade-up">
    <h2>Data KEBUDAYAAN</h2>

    <!-- Deskripsi Pengelolaan Kebudayaan -->
    <div class="description-container" data-aos="fade-up" data-aos-delay="100">
      <p>
        <strong>Pengelolaan Kebudayaan</strong> merupakan upaya untuk melestarikan, mengembangkan, dan memanfaatkan 
        warisan budaya yang dimiliki oleh <strong>Kota Parepare</strong>. Melalui kegiatan pelestarian <strong>Cagar Budaya</strong>, 
        pengembangan <strong>Seni dan Tradisi</strong>, serta pengelolaan <strong>Museum</strong>, Dinas Pendidikan dan Kebudayaan 
        berkomitmen menjaga identitas dan nilai-nilai luhur daerah agar tetap hidup dan diwariskan kepada generasi mendatang.
      </p>
    </div>

    <!-- Card Section -->
    <div class="card-container" data-aos="fade-up" data-aos-delay="200">

      <!-- CARD 1: Cagar Budaya -->
      <div class="card-item">
        <div class="card-icon">
          <i class="bi bi-bank2"></i>
        </div>
        <h4>Cagar Budaya</h4>
        <p>Informasi dan data mengenai situs, bangunan, serta benda bersejarah yang menjadi bagian dari warisan budaya Kota Parepare.</p>
        <a href="kebudayaan/cagar-budaya.php" class="btn-detail">Lihat Selengkapnya</a>
      </div>

      <!-- CARD 2: Seni dan Tradisi -->
      <div class="card-item">
        <div class="card-icon">
          <i class="bi bi-palette-fill"></i>
        </div>
        <h4>Seni dan Tradisi</h4>
        <p>Ragam kesenian dan tradisi lokal yang memperkaya kehidupan budaya masyarakat Parepare dalam berbagai bentuk dan ekspresi.</p>
        <a href="kebudayaan/seni-tradisi.php" class="btn-detail">Lihat Selengkapnya</a>
      </div>

      <!-- CARD 3: Museum -->
      <div class="card-item">
        <div class="card-icon">
          <i class="bi bi-building"></i>
        </div>
        <h4>Museum</h4>
        <p>Tempat penyimpanan, pelestarian, dan edukasi tentang benda-benda bersejarah yang menggambarkan perjalanan budaya Kota Parepare.</p>
        <a href="kebudayaan/habibie.php" class="btn-detail">Lihat Selengkapnya</a>
      </div>

    </div>
  </div>
</section>

<?php include 'include/footer.php'; ?>
