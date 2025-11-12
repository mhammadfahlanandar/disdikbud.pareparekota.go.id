<?php include("include/header.php"); ?>

<style>
/* ===== GLOBAL ===== */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f8faff;
  color: #333;
  margin: 0;
  padding: 0;
  overflow-x: hidden;
}

/* ===== HERO SLIDER ===== */
.carousel-item {
  height: 85vh;
  min-height: 450px;
  background-position: center;
  background-size: cover;
  position: relative;
}
.carousel-item::before {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 70, 0.55);
  z-index: 1;
}
.carousel-caption {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  z-index: 2;
  text-align: center;
  padding: 0 20px;
}
.carousel-caption h1 {
  font-size: 3rem;
  font-weight: 700;
  color: #fff;
  text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
  margin-bottom: 15px;
}
.carousel-caption p {
  font-size: 1.25rem;
  color: #f0f0f0;
  line-height: 1.5;
}

/* ===== CARD STYLING ===== */
.card {
  border: none;
  border-radius: 15px;
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
.card img {
  height: 240px;
  object-fit: cover;
}
.card-body h5 {
  color: #004aad;
  font-weight: 600;
}
.card small {
  color: #666;
  display: block;
  margin-top: 8px;
  font-size: 0.85rem;
}

/* ===== QUOTE SECTION ===== */
.quote-section {
  background: linear-gradient(135deg, #004aad, #007bff);
  color: #fff;
  text-align: center;
  padding: 80px 20px;
  font-style: italic;
}
.quote-section blockquote {
  font-size: 1.6rem;
  font-weight: 400;
  margin-bottom: 10px;
}
.quote-section footer {
  font-size: 1rem;
  opacity: 0.9;
}

/* ===== CLOSING SECTION ===== */
.closing-section {
  text-align: center;
  padding: 80px 20px;
  background: #f0f4ff;
}
.closing-section h3 {
  color: #004aad;
  font-weight: 700;
  margin-bottom: 20px;
}
.closing-section p {
  max-width: 700px;
  margin: 0 auto 30px;
  line-height: 1.7;
}
.closing-buttons .btn {
  margin: 10px;
  border-radius: 30px;
  padding: 10px 25px;
  transition: all 0.3s ease;
}
.closing-buttons .btn:hover {
  transform: scale(1.05);
}
.btn-kembali {
  margin-top: 30px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 992px) {
  .carousel-item {
    height: 70vh;
  }
  .carousel-caption h1 {
    font-size: 2.4rem;
  }
  .carousel-caption p {
    font-size: 1.1rem;
  }
  .card img {
    height: 200px;
  }
}

@media (max-width: 768px) {
  .carousel-item {
    height: 55vh; /* kurangi tinggi agar tidak kebesaran di HP */
    background-position: center center;
  }
  .carousel-caption {
    top: 55%;
    padding: 0 15px;
  }
  .carousel-caption h1 {
    font-size: 1.7rem;
    line-height: 1.3;
  }
  .carousel-caption p {
    font-size: 0.95rem;
  }
  .card img {
    height: 180px;
  }
  .quote-section {
    padding: 60px 15px;
  }
  .quote-section blockquote {
    font-size: 1.2rem;
  }
  .closing-section {
    padding: 60px 15px;
  }
  .closing-section h3 {
    font-size: 1.4rem;
  }
}

@media (max-width: 480px) {
  .carousel-caption h1 {
    font-size: 1.5rem;
  }
  .carousel-caption p {
    font-size: 0.9rem;
  }
  .card img {
    height: 160px;
  }
}
</style>

<!-- ===== HERO CAROUSEL ===== -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
  <div class="carousel-inner">
    <div class="carousel-item active" style="background-image: url('img/habibie2.jpg');">
      <div class="carousel-caption text-white">
        <h1>Prof. Dr. Ing. H. Bacharuddin Jusuf Habibie</h1>
        <p>Putra terbaik Parepare dan simbol kejayaan ilmu pengetahuan Indonesia</p>
      </div>
    </div>
    <div class="carousel-item" style="background-image: url('img/bg2.jpg');">
      <div class="carousel-caption text-white">
        <h1>Inspirasi Tanpa Batas</h1>
        <p>Dari Parepare menuju dunia, Habibie mengajarkan arti kerja keras dan cinta ilmu</p>
      </div>
    </div>
    <div class="carousel-item" style="background-image: url('img/habibie.jpg');">
      <div class="carousel-caption text-white">
        <h1>Warisan Teknologi dan Cinta Tanah Air</h1>
        <p>“Cintailah apa yang kamu kerjakan, dan kerjakanlah apa yang kamu cintai.”</p>
      </div>
    </div>
  </div>
</div>

<!-- ===== PROFIL ===== -->
<section id="profil" class="py-5">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-md-6" data-aos="fade-right">
        <img src="img/habibie.png" alt="B.J. Habibie" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6" data-aos="fade-left">
        <h2 class="fw-bold mb-3 text-primary">Perjalanan Hidup & Pendidikan</h2>
        <p>
          B.J. Habibie lahir di <strong>Parepare</strong> pada <strong>25 Juni 1936</strong>. Sejak kecil, beliau dikenal cerdas dan tekun belajar.
          Setelah menamatkan pendidikan di Parepare dan Bandung, Habibie melanjutkan studi ke <strong>Jerman</strong> dan meraih gelar doktor teknik penerbangan.
        </p>
        <p>
          Karier Habibie penuh inovasi, termasuk penemuan <em>Teori Crack Propagation</em> yang diakui dunia.
          Beliau kembali ke Indonesia atas panggilan Presiden Soeharto untuk membangun industri strategis seperti IPTN.
        </p>
        <small><strong>Sumber:</strong> Biografi resmi B.J. Habibie, Wikipedia Indonesia</small>
      </div>
    </div>
  </div>
</section>

<!-- ===== JEJAK HABIBIE DI PAREPARE ===== -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center fw-bold text-primary mb-5">Jejak Habibie di Parepare</h2>
    <div class="row g-4 justify-content-center">
      <?php
      $jejak = [
        ["img/museum.png", "Museum Habibie Ainun", "Museum di Pantai Lapadde yang mengenang kisah hidup dan cinta sejati Habibie–Ainun.", "museum/museum_habibie.php"],
        ["img/ith.jpg", "Institut Teknologi B.J. Habibie (ITH)", "Perguruan tinggi kebanggaan Parepare yang meneruskan cita-cita beliau di bidang teknologi.", "museum/ith.php"],
        ["img/monum.png", "Monumen Cinta Sejati Habibie-Ainun", "Monumen cinta dan dedikasi yang menjadi simbol kasih abadi dan kebanggaan masyarakat Parepare.", "museum/patung-habibie.php"],
        ["img/rumah.webp", "Rumah Kelahiran B.J. Habibie", "Rumah masa kecil Habibie yang kini menjadi museum penting di Parepare.", "museum/museum_habibie.php"],
      ];

      foreach ($jejak as $item) {
        echo "
        <div class='col-md-4 col-sm-6'>
          <div class='card h-100 shadow-sm'>
            <img src='{$item[0]}' alt='{$item[1]}' class='card-img-top'>
            <div class='card-body'>
              <h5>{$item[1]}</h5>
              <p>{$item[2]}</p>
              <a href='{$item[3]}' class='btn btn-primary rounded-pill px-4 mt-2'>Lihat Detail</a>
            </div>
          </div>
        </div>";
      }
      ?>
    </div>
  </div>
</section>

<!-- ===== QUOTE ===== -->
<section class="quote-section" data-aos="fade-in">
  <div class="container">
    <blockquote>“Cintailah apa yang kamu kerjakan, dan kerjakanlah apa yang kamu cintai.”</blockquote>
    <footer>— B.J. Habibie</footer>
  </div>
</section>

<!-- ===== PENUTUP ===== -->
<section class="closing-section" data-aos="fade-up">
  <div class="container">
    <h3>Warisan untuk Generasi Bangsa</h3>
    <p>
      “Habibie adalah simbol bahwa dari kota kecil bisa lahir tokoh besar dunia.
      Semangat dan kecintaannya pada ilmu menjadi teladan bagi generasi muda Indonesia.”
    </p>
    <div class="closing-buttons">
      <a href="https://id.wikipedia.org/wiki/B._J._Habibie" class="btn btn-light btn-lg shadow-sm" target="_blank">
        <i class="bi bi-book"></i> Baca Lebih Lanjut
      </a>
    </div>
    <a href="index.php" class="btn btn-outline-primary btn-kembali">
      <i class="bi bi-arrow-left"></i> Kembali ke Beranda
    </a>
  </div>
</section>

<?php include("include/footer.php"); ?>
