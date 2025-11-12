<?php
include("../include/header.php"); // sudah memuat <html><body>
?>

<div class="heritage-hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Gereja Immanuel</h1>
    <p>Cagar Budaya Kota Parepare</p>
  </div>
</div>

<section class="heritage-content">
  <div class="heritage-info-card" data-aos="fade-up">
    <h2>Informasi Objek</h2>
    <table>
      <tr>
        <th>Nama Objek</th>
        <td>Gereja Immanuel</td>
      </tr>
      <tr>
        <th>Alamat</th>
        <td>Jl. Bau Massepe No. 470</td>
      </tr>
      <tr>
        <th>Jenis Bangunan</th>
        <td>Bangunan</td>
      </tr>
      <tr>
        <th>Kode Cagar Budaya</th>
        <td>CB.6061.20231117.00002</td>
      </tr>
      <tr>
        <th>Penetapan</th>
        <td>SK Wali kota Nomor 48 Tahun 2020, Tanggal 27 Januari 2020</td>
      </tr>
      <tr>
        <th>Koordinat</th>
        <td>
          <a href="https://www.google.com/maps?q=-4.010417,119.622105" target="_blank" class="map-link">
             <i class="fas fa-map-marker-alt"></i> Lihat di Google Maps 
          </a>
        </td>
      </tr>
    </table>
  </div>

  <div class="heritage-desc-card" data-aos="fade-up" data-aos-delay="150">
    <h2>Deskripsi</h2>
    <p>
      Berbatasan langsung dengan Sebelah Utara SDN 9 Parepare, Sebelah Timur Kantor PM (Polisi Militer), Sebelah Selaan Bank SulSelbar dan Sebelah Barat Bangunan (Ruko). Nama pemilik Yayasan GPIB Immanuel tinggal di Parepare, dengan pengelolaa Ruth Juliana P, yang tinggal di BTN Al Bumi yala Bakti.
    </p>
    <p>
      <strong> Deskripsi : </strong> Bangunan GPIB Immanuel berada di jalan Bau Massepenomor 470 Kelurahan Ujung Sabbang Kecamatan Ujung dengan titik Koordinat / UTM -4.0115341, 119. 623672 yang berukuran 16.973x7.028m2 defaab kyar lahan 771 m2 dan luas bagunan 24.001 m2. Bangunan yang masih dipergunakan tempat ibadah bagi orang yang non islam di Parepare,
       dengan bahan utama bangunan yakni semen, pasir, kayu dan batu bata. 
      Gereja ini terdapat 1 pintu utama. Adapun nama pemilik dari BPIB Immanuel ini adalah yayasan GPIB Immanuel pada  22 Desember 1931, sedang yang mengelola Ruth Juliana P.
  </div>

  <div class="heritage-map" data-aos="zoom-in" data-aos-delay="200">
    <h2>Lokasi di Peta</h2>
    <iframe 
      src="https://www.google.com/maps?q=-4.010417,119.622105&hl=id&z=18&output=embed" 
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
  background: url('../img_objek_budaya/gbip.png') center/cover no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.45);
  z-index: 1;
}

.hero-content {
  position: relative;
  z-index: 2;
  text-align: center;
  color: #fff;
}

.hero-content h1 {
  font-size: 3em;
  font-weight: bold;
  margin-bottom: 10px;
  text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
}

.hero-content p {
  font-size: 1.3em;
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
    height: 320px;
  }
  .hero-content h1 {
    font-size: 2em;
  }
  .hero-content p {
    font-size: 1em;
  }
  .heritage-info-card, .heritage-desc-card, .heritage-map {
    padding: 20px;
  }
}
</style>

<!-- FontAwesome Icon -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<?php include("../include/footer.php"); ?>
