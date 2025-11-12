<?php
include("../include/header.php"); 
?>

<div class="heritage-hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Makam Arung Matoa Wajo ke-43 Sultan Ishak Manggabarani</h1>
    <p>Cagar Budaya Kota Parepare</p>
  </div>
</div>

<section class="heritage-content">
  <div class="heritage-info-card" data-aos="fade-up">
    <h2>Informasi Objek</h2>
    <table>
      <tr>
        <th>Nama Objek</th>
        <td>Makam Arung Matoa Wajo ke-43 Sultan Ishak Manggabarani</td>
      </tr>
      <tr>
        <th>Alamat</th>
        <td>Jl. Baso Dg. Ngerang</td>
      </tr>
      <tr>
        <th>Jenis Bangunan</th>
        <td>Bangunan</td>
      </tr>
      <tr>
        <th>Kode Cagar Budaya</th>
        <td>CB.6161.20241119.00014</td>
      </tr>
      <tr>
        <th>Penetapan</th>
        <td>SK Wali Kota Nomor 213 Tahun 2024, Tanggal 20 Maret 2024</td>
      </tr>
      <tr>
        <th>Koordinat</th>
        <td>
          <a href="https://www.google.com/maps/place/-4.006836,119.622512/@-4.006836,119.622512,19z" 
             target="_blank" class="map-link">
             📍 Lihat di Google Maps
          </a>
        </td>
      </tr>
    </table>
  </div>

  <div class="heritage-desc-card" data-aos="fade-up" data-aos-delay="150">
    <h2>Deskripsi</h2>
    <p>
      Makam Arung Matoa Wajo ke-43, Sultan Ishak Manggabarani Matinroe ri Parepare, adalah salah satu makam bersejarah yang memiliki dua nisan berbentuk gada berbahan kayu ulin setinggi sekitar 60 cm. Makam ini berada dalam satu kompleks bersama tiga makam lain yang berorientasi utara–selatan dan berjejer dari timur ke barat, yaitu We Sompa Datu Tanete (Istri), Sultan Ishak Manggabarani (Arung Matoa Wajo ke-43), Hj. Andi Soji Datu Kanjenne’ Datu Suppa Toa (Cicit), dan I Madellung Datu Tanete (Ibu).
    </p>
    <p>
      Keempat makam tersebut memiliki jirat dari bahan semen dengan ukuran 3,62 m x 1,8 m. Bangunan cungkup (kalokko’) tempat makam ini berdiri memiliki atap berbentuk piramid, berukuran panjang 4,8 m, lebar 3,5 m, dan tinggi 7,58 m dengan ketebalan dinding 0,5 m. Cungkup memiliki satu pintu di sisi timur dan tiga jendela di sisi selatan, barat, dan utara, masing-masing berukuran lebar 1 meter dan tinggi 1,5 meter.
    </p>
    <p>
      Makam Sultan Ishak Manggabarani berusia lebih dari 50 tahun dan memiliki nilai historis yang tinggi. Sosok ini dikenal sebagai tokoh pejuang yang menentang kolonialisme Belanda pada masa kepemimpinannya sebagai Arung Matoa Wajo ke-43. Situs ini kini menjadi bagian penting dari pelestarian sejarah dan identitas budaya masyarakat Parepare.
    </p>
  </div>

  <div class="heritage-map" data-aos="zoom-in" data-aos-delay="200">
    <h2>Lokasi di Peta</h2>
    <iframe 
      src="https://www.google.com/maps?q=-4.006836,119.622512&hl=id&z=18&output=embed" 
      allowfullscreen 
      loading="lazy">
    </iframe>
  </div>
</section>

<style>
/* ===== HERO SECTION ===== */
.heritage-hero {
  position: relative;
  height: 480px;
  background: url('../img_objek_budaya/makam arung matoa.png') center/cover no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
}

.hero-overlay {
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.45);
  z-index: 1;
}

.hero-content {
  position: relative;
  z-index: 2;
  text-align: center;
  color: #fff;
  padding: 0 20px;
}

.hero-content h1 {
  font-size: 2.7em;
  font-weight: 700;
  margin-bottom: 10px;
  text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
}

.hero-content p {
  font-size: 1.3em;
  letter-spacing: 1px;
  text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
}

/* ===== CONTENT SECTION ===== */
.heritage-content {
  max-width: 1100px;
  margin: 60px auto;
  padding: 0 20px;
}

/* ===== CARD BASE STYLE ===== */
.heritage-info-card,
.heritage-desc-card,
.heritage-map {
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.08);
  padding: 35px 40px;
  margin-bottom: 40px;
  transition: all 0.3s ease;
}

.heritage-info-card:hover,
.heritage-desc-card:hover,
.heritage-map:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 28px rgba(0,0,0,0.1);
}

/* ===== HEADING STYLE ===== */
.heritage-info-card h2,
.heritage-desc-card h2,
.heritage-map h2 {
  color: #1a3c88;
  font-size: 1.6em;
  border-left: 5px solid #1a3c88;
  padding-left: 12px;
  margin-bottom: 20px;
}

/* ===== TABLE STYLE ===== */
.heritage-info-card table {
  width: 100%;
  border-collapse: collapse;
}

.heritage-info-card th,
.heritage-info-card td {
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
  transition: 0.3s;
}

.map-link:hover {
  text-decoration: underline;
  color: #0056b3;
}

/* ===== DESKRIPSI STYLE ===== */
.heritage-desc-card p {
  text-align: justify;
  line-height: 1.8;
  color: #444;
  margin-bottom: 15px;
}

/* ===== MAP ===== */
.heritage-map iframe {
  width: 100%;
  height: 400px;
  border: none;
  border-radius: 12px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .heritage-hero {
    height: 320px;
  }
  .hero-content h1 {
    font-size: 1.9em;
  }
  .hero-content p {
    font-size: 1em;
  }
  .heritage-info-card, 
  .heritage-desc-card, 
  .heritage-map {
    padding: 22px;
  }
}
</style>

<?php include("../include/footer.php"); ?>
