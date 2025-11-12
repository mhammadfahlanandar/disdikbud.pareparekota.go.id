<?php
include("../include/header.php"); // sudah memuat <html><body>
?>

<div class="heritage-hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Sekolah Tionghoa Kuo Min Tang (Gedung Dinas Pendidikan dan Kebudayaan Parepare)</h1>
    <p>Cagar Budaya Kota Parepare</p>
  </div>
</div>

<section class="heritage-content">
  <div class="heritage-info-card" data-aos="fade-up">
    <h2>Informasi Objek</h2>
    <table>
      <tr>
        <th>Nama Objek</th>
        <td>Sekolah Tionghoa Kuo Min Tang (Gedung Dinas Pendidikan dan Kebudayaan Parepare)</td>
      </tr>
      <tr>
        <th>Alamat</th>
        <td>Jl. Pettana Rajeng No. 1, Kota Parepare</td>
      </tr>
      <tr>
        <th>Jenis Bangunan</th>
        <td>Bangunan</td>
      </tr>
      <tr>
        <th>Kode Cagar Budaya</th>
        <td>CB.6061.20241112.00005</td>
      </tr>
      <tr>
        <th>Penetapan</th>
        <td>SK Wali Kota Nomor 216 Tahun 2024, Tanggal 20 Maret 2024</td>
      </tr>
      <tr>
        <th>Koordinat</th>
        <td>
          <a href="https://www.google.com/maps?q=-4.0087942,119.6228035" target="_blank" class="map-link">
             <i class="fas fa-map-marker-alt"></i> Lihat di Google Maps
          </a>
        </td>
      </tr>
    </table>
  </div>

  <div class="heritage-desc-card" data-aos="fade-up" data-aos-delay="150">
    <h2>Deskripsi</h2>
    <p>
      Bangunan Kantor Dinas Pendidikan Kota Parepare berbahan batu, semen dan kayu, bangunan tersebut terdiri dari aula yang terletak pada tengah halaman kantor, masjid yang terletak pada bagian utara dan pada bagian tiur dan selatan merupakan ruang kantor dinas Pendidikan,
      pada depan bangunan terdapat gapura berbahan batu dan semen yang masih aspi, sedangkan pada depan aula bagian atas bangunan terapat tulisan china yang sudah tertutup cat dan acih semen.
    </p>
  </div>

  <div class="heritage-map" data-aos="zoom-in" data-aos-delay="200">
    <h2>Lokasi di Peta</h2>
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.2798892341687!2d119.6228035!3d-4.0087942!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d95bb0046119e93%3A0x492f45147283381!2sDinas%20Pendidikan%20dan%20Kebudayaan%20Kota%20Parepare!5e0!3m2!1sid!2sid!4v1730090000000!5m2!1sid!2sid" 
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
  background: url('../img_objek_budaya/kantor-dispen.jpg') center/cover no-repeat;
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
