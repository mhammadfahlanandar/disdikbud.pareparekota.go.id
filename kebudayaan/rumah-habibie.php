<?php
include("../include/header.php"); 
?>

<div class="heritage-hero" style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url('../img/rumah-habibie-bg.jpg');">
  <div class="hero-content">
    <h1>Rumah Tempat Lahir Presiden RI Ke-3</h1>
    <p>Prof. Dr. Ing. Bacharuddin Jusuf Habibie</p>
  </div>
</div>

<section class="heritage-content">
  <div class="heritage-info-card" data-aos="fade-up">
    <h2>Informasi Objek</h2>
    <table>
      <tr>
        <th>Nama Objek</th>
        <td>Rumah Tempat Lahir Presiden RI Ke-3 Prof. Dr. Ing. Bacharuddin Jusuf Habibie</td>
      </tr>
      <tr>
        <th>Alamat</th>
        <td>Jl. Alwi Abd. Jalil Habibie, Kelurahan Ujung Sabbang, Kecamatan Ujung, Kota Parepare</td>
      </tr>
      <tr>
        <th>Jenis Bangunan</th>
        <td>Bangunan</td>
      </tr>
      <tr>
        <th>Kode Cagar Budaya</th>
        <td>CB.6161.20241024.00012</td>
      </tr>
      <tr>
        <th>Penetapan</th>
        <td>SK Wali Kota Nomor 211 Tahun 2024, Tanggal 20 Maret 2024</td>
      </tr>
      <tr>
        <th>Koordinat</th>
        <td>
          <a href="https://www.google.com/maps?q=-4.013934,119.630465" target="_blank" class="map-link">
            <i class="fas fa-map-marker-alt"></i> Lihat di Google Maps
          </a>
        </td>
      </tr>
    </table>
  </div>

  <div class="heritage-desc-card" data-aos="fade-up" data-aos-delay="150">
    <h2>Deskripsi</h2>
    <p>
      Rumah tempat lahir Presiden Republik Indonesia ke-3, Prof. Dr. Ing. Bacharuddin Jusuf Habibie,
      merupakan bangunan bersejarah yang menjadi simbol kebanggaan masyarakat Parepare. 
      Di rumah sederhana inilah sosok jenius Indonesia ini mengawali perjalanan hidupnya yang penuh inspirasi.
    </p>
    <p>
      Bangunan ini terbuat dari bahan semen, batu bata, pasir, dan kayu, menampilkan gaya arsitektur tradisional 
      berpadu dengan pengaruh kolonial yang khas pada masa itu. Kesederhanaan bentuknya mencerminkan nilai-nilai kehidupan 
      keluarga Habibie yang sarat dengan semangat kerja keras, kecerdasan, dan ketekunan.
    </p>
    <p>
      Kini rumah tersebut telah ditetapkan sebagai salah satu situs Cagar Budaya yang dilindungi oleh Pemerintah Kota Parepare. 
      Kawasan ini juga menjadi tempat edukasi sejarah dan inspirasi bagi generasi muda untuk meneladani nilai-nilai perjuangan 
      dan kecintaan terhadap ilmu pengetahuan seperti yang dicontohkan oleh B.J. Habibie.
    </p>
    <p>
      Terletak di kawasan Ujung Sabbang yang mudah dijangkau, rumah ini menjadi destinasi wisata sejarah yang menarik untuk dikunjungi. 
      Pengunjung dapat menyaksikan secara langsung keaslian bangunan serta mengenang perjalanan hidup sang “Putra Parepare” 
      yang mengharumkan nama Indonesia di kancah dunia.
    </p>
  </div>

  <div class="heritage-map" data-aos="zoom-in" data-aos-delay="200">
    <h2>Lokasi di Peta</h2>
    <iframe 
      src="https://www.google.com/maps?q=-4.013934,119.630465&hl=id&z=18&output=embed" 
      allowfullscreen 
      loading="lazy">
    </iframe>
  </div>
</section>

<style>
/* ===== HERO SECTION ===== */
.heritage-hero {
  position: relative;
  height: 450px;
  background: url('../img_objek_budaya/rumah-habibie.jpg') center/cover no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.hero-content h1 {
  font-size: 2.8em;
  font-weight: bold;
  margin-bottom: 10px;
  text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
}

.hero-content p {
  font-size: 1.2em;
  letter-spacing: 1px;
  text-shadow: 1px 1px 6px rgba(0,0,0,0.4);
}

/* ===== CONTENT ===== */
.heritage-content {
  max-width: 1100px;
  margin: 60px auto;
  padding: 0 20px;
}

/* ===== CARD STYLE ===== */
.heritage-info-card, .heritage-desc-card, .heritage-map {
  background: #ffffff;
  border-radius: 15px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.08);
  padding: 30px 35px;
  margin-bottom: 40px;
  transition: all 0.3s ease;
}

.heritage-info-card:hover, .heritage-desc-card:hover, .heritage-map:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

/* ===== JUDUL ===== */
.heritage-info-card h2,
.heritage-desc-card h2,
.heritage-map h2 {
  color: #1a3c88;
  font-size: 1.5em;
  border-left: 5px solid #1a3c88;
  padding-left: 10px;
  margin-bottom: 20px;
}

/* ===== TABEL INFO ===== */
.heritage-info-card table {
  width: 100%;
  border-collapse: collapse;
}

.heritage-info-card th, .heritage-info-card td {
  padding: 12px 15px;
  border-bottom: 1px solid #eee;
  vertical-align: top;
}

.heritage-info-card th {
  width: 30%;
  color: #1a3c88;
  font-weight: 600;
}

.heritage-info-card td {
  color: #333;
}

.map-link {
  color: #007bff;
  text-decoration: none;
  font-weight: 600;
}

.map-link:hover {
  text-decoration: underline;
  color: #0056b3;
}

/* ===== DESKRIPSI ===== */
.heritage-desc-card p {
  text-align: justify;
  line-height: 1.8;
  margin-bottom: 15px;
  color: #444;
}

/* ===== MAP ===== */
.heritage-map iframe {
  width: 100%;
  height: 400px;
  border: none;
  border-radius: 10px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .heritage-hero {
    height: 300px;
  }
  .hero-content h1 {
    font-size: 2em;
  }
  .heritage-info-card, .heritage-desc-card, .heritage-map {
    padding: 20px;
  }
}
</style>

<!-- FontAwesome Icon -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<?php include("../include/footer.php"); ?>
