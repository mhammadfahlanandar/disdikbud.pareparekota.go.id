<?php include("include/header.php"); ?>

<style>
/* ======= HERO SECTION ======= */
.hero {
  background-attachment: fixed;
  background-size: cover;
  background-position: center;
  min-height: 85vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  text-shadow: 0 2px 6px rgba(0, 0, 0, 0.5);
  padding: 0 15px;
}

.hero h1 {
  font-size: 2.8rem;
  color: #fff;
  font-weight: 700;
}

.hero p {
  font-size: 1.1rem;
  color: #f8f9fa;
  max-width: 700px;
  margin: 0 auto 20px;
}

/* ======= SECTION TITLE ======= */
h2.text-primary {
  position: relative;
  display: inline-block;
}

h2.text-primary::after {
  content: '';
  display: block;
  width: 60%;
  height: 3px;
  background: #007bff;
  margin: 10px auto 0;
  border-radius: 2px;
}

/* ======= CARD STYLE ======= */
.card {
  border: none;
  transition: transform 0.25s ease, box-shadow 0.25s ease;
  border-radius: 15px;
  background: #fff;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
}

/* ======= BERITA CARD ======= */
.berita-item {
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.berita-item:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* ======= STATISTIK ======= */
.statistik-section {
  background: #f8faff;
}

.statistik-section .card {
  background: white;
  border-radius: 15px;
  padding: 30px 10px;
  transition: all 0.3s ease;
}

.statistik-section .card:hover {
  background: #eef4ff;
  transform: scale(1.05);
}

/* ======= RESPONSIVE ======= */

/* --- TABLET (max-width: 992px) --- */
@media (max-width: 992px) {
  .hero {
    min-height: 70vh;
    padding: 40px 15px;
  }
  .hero h1 {
    font-size: 2.2rem;
  }
  .hero p {
    font-size: 1rem;
  }
}

/* --- MOBILE (max-width: 768px) --- */
@media (max-width: 768px) {
  .hero {
    min-height: 60vh;
    background-attachment: scroll;
    padding: 50px 10px;
  }
  .hero h1 {
    font-size: 1.8rem;
  }
  .hero p {
    font-size: 0.95rem;
  }

  .berita-section .card {
    margin-bottom: 20px;
    border-radius: 15px;
  }
  .berita-section img {
    height: 180px !important;
    object-fit: cover;
  }
  .berita-section h5 {
    font-size: 1rem;
  }
  .berita-section p {
    font-size: 0.9rem;
  }
}

/* --- SMALL MOBILE (max-width: 480px) --- */
@media (max-width: 480px) {
  .hero {
    min-height: 50vh;
    padding: 40px 10px;
  }
  .hero h1 {
    font-size: 1.5rem;
  }
  .hero p {
    font-size: 0.85rem;
  }
  .card img {
    height: 160px;
  }
}
</style>

<!-- ====== HERO SECTION ====== -->
<section id="home" class="hero" 
  style="background: linear-gradient(rgba(0,50,100,0.55), rgba(0,0,80,0.55)), url('img/grbang.jpg') center/cover;">
  <div class="container">
    <h1>Parepare: Kota Pendidikan & Inspirasi</h1>
    <p class="lead mb-4">Kota kelahiran B.J. Habibie — tempat lahirnya generasi unggul, berakhlak, dan berinovasi.</p>
    <a href="pelajari.php" class="btn btn-light btn-lg shadow-sm px-4">Pelajari Lebih Lanjut</a>
  </div>
</section>

<!-- ====== LAYANAN UNGGULAN ====== -->
<section class="layanan-section py-5 bg-light">
  <div class="container text-center">
    <h2 class="text-primary fw-bold mb-5">Layanan Unggulan</h2>
    <div class="row g-4 justify-content-center">
      <?php
      $layanan = [
        ["bi-mortarboard", "Pengelolaan Pendidikan", "Informasi sekolah negeri dan swasta di Kota Parepare.", "pendidikan/data-sekolah.php"],
        ["bi-bank", "Pengelolaan Kebudayaan", "Situs dan peninggalan bersejarah yang memperkaya identitas Parepare.", "pengelolaan-kebudayaan.php"],
        ["bi-building-gear", "Sekretariat", "Informasi umum sekretariat dan layanan Standar Operasional Prosedur (SOP).", "sekretariat2.php"],
      ];

      foreach ($layanan as $item) {
        echo "
        <div class='col-md-6 col-lg-3'>
          <div class='card h-100 shadow-sm p-4 text-center'>
            <div class='card-body'>
              <i class='bi {$item[0]} display-4 text-primary mb-3'></i>
              <h5 class='fw-bold'>{$item[1]}</h5>
              <p class='text-muted mb-3'>{$item[2]}</p>
              <a href='{$item[3]}' class='btn btn-outline-primary rounded-pill px-4'>Akses</a>
            </div>
          </div>
        </div>";
      }
      ?>
    </div>
  </div>
</section>

<!-- ====== BERITA TERBARU ====== -->
<section class="berita-section py-5 bg-light">
  <div class="container text-center">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="text-primary fw-bold">Berita Terkini</h2>
      <a href="berita.php" class="text-primary fw-semibold text-decoration-none">Lihat Semua Berita →</a>
    </div>

    <div class="row g-4 justify-content-center">
      <?php
      include("include/config.php");
      $query = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal_upload DESC LIMIT 3");

      if (mysqli_num_rows($query) > 0) {
        while ($b = mysqli_fetch_assoc($query)) {
          $gambar = !empty($b['gambar']) ? $b['gambar'] : "img/noimage.jpg";
          $deskripsi_singkat = substr(strip_tags($b['deskripsi']), 0, 120) . '...';
          $tanggal = date('d M Y', strtotime($b['tanggal_upload']));
          
          echo "
          <div class='col-lg-4 col-md-6 col-sm-12 d-flex'>
            <div class='card shadow-sm flex-fill border-0 rounded-4 overflow-hidden h-100 berita-item'>
              <img src='{$gambar}' class='card-img-top' alt='{$b['judul']}' style='height:220px; object-fit:cover;'>
              <div class='card-body d-flex flex-column'>
                <small class='text-secondary d-block mb-2'>
                  <i class='bi bi-calendar3 me-1'></i> {$tanggal}
                </small>
                <h5 class='fw-bold text-dark mb-2'>".htmlspecialchars($b['judul'])."</h5>
                <p class='text-muted small mb-3 flex-grow-1'>{$deskripsi_singkat}</p>
                <a href='detail_berita.php?id={$b['id']}' class='btn btn-outline-primary btn-sm rounded-pill px-3 mt-auto'>
                  Baca Selengkapnya
                </a>
              </div>
            </div>
          </div>";
        }
      } else {
        echo "<p class='text-center text-muted'>Belum ada berita yang ditambahkan.</p>";
      }
      ?>
    </div>
  </div>
</section>

<!-- ====== TOKOH INSPIRATIF ====== -->
<section id="habibie" class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="text-primary fw-bold mb-5">Putra Terbaik Parepare: B.J. Habibie</h2>
    <div class="row align-items-center g-4 justify-content-center">
      <div class="col-md-6">
        <img src="img/habibie.png" class="img-fluid rounded shadow" alt="B.J. Habibie">
      </div>
      <div class="col-md-6 text-md-start">
        <h4 class="fw-bold">Prof. Dr. Ing. H. Bacharuddin Jusuf Habibie</h4>
        <p>B.J. Habibie lahir di <strong>Parepare</strong> pada <strong>25 Juni 1936</strong>. Dari kota kecil ini beliau tumbuh menjadi ilmuwan cemerlang yang membanggakan bangsa.</p>
        <p>Semangat belajar, kerja keras, dan kecintaan pada ilmu pengetahuan menjadi warisan berharga bagi generasi Parepare untuk terus berinovasi.</p>
      </div>
    </div>

    <!-- JEJAK HABIBIE -->
    <div class="mt-5">
      <h2 class="text-primary fw-bold mb-5">Jejak Habibie di Parepare</h2>
      <div class="row g-4 justify-content-center">
        <?php
        $tokoh = [
          ["img/museum.png", "Museum Habibie Ainun", "Terletak di kawasan Pantai Lapadde, menjadi simbol kebanggaan warga Parepare.", "museum/museum_habibie.php"],
          ["img/ith.jpg", "Institut Teknologi B.J. Habibie (ITH)", "Perguruan tinggi negeri yang diresmikan tahun 2021.", "museum/ith.php"],
          ["img/monum.png", "Monumen Cinta Sejati Habibie-Ainun", "Monumen ini dibangun untuk mengenang kisah cinta abadi B.J. Habibie dan istrinya, Ainun.", "museum/patung-habibie.php"],
        ];

        foreach ($tokoh as $item) {
          echo "
          <div class='col-md-4'>
            <div class='card h-100 shadow-sm text-center'>
              <img src='{$item[0]}' class='card-img-top rounded-top' alt='{$item[1]}'>
              <div class='card-body'>
                <h5 class='fw-bold text-primary'>{$item[1]}</h5>
                <p class='text-muted'>{$item[2]}</p>
                <a href='{$item[3]}' class='btn btn-primary rounded-pill px-4'>Lihat Detail</a>
              </div>
            </div>
          </div>";
        }
        ?>
      </div>
    </div>
  </div>
</section>

<!-- ====== STATISTIK ====== -->
<section class="statistik-section py-5">
  <div class="container text-center">
    <h2 class="text-primary fw-bold mb-5">Statistik Pendidikan & Kebudayaan</h2>
    <div class="row g-4 justify-content-center">
      <?php
      $stats = [
        ["bi-building", "197", "Sekolah"],
        ["bi-music-note-beamed", "12", "Kegiatan Budaya"],
        ["bi-person-badge", "2.093", "Guru ASN & Non-ASN"],
        ["bi-person-badge", "15.000", "Siswa"],
      ];

      foreach ($stats as $item) {
        echo "
        <div class='col-md-4 col-6'>
          <div class='card shadow-sm py-4'>
            <div class='card-body'>
              <i class='{$item[0]} text-primary mb-3'></i>
              <h3 class='fw-bold text-primary'>{$item[1]}</h3>
              <p class='text-muted mb-0'>{$item[2]}</p>
            </div>
          </div>
        </div>";
      }
      ?>
    </div>
  </div>
</section>

<?php include("include/footer.php"); ?>
