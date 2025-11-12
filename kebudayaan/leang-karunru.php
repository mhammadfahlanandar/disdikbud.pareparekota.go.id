<?php
include("../include/header.php"); // sudah memuat <html><body>
?>

<div class="heritage-hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Makam La Cammunu Karaeng (Leang Karunrung)</h1>
    <p>Cagar Budaya Kota Parepare</p>
  </div>
</div>

<section class="heritage-content">
  <div class="heritage-info-card" data-aos="fade-up">
    <h2>Informasi Objek</h2>
    <table>
      <tr>
        <th>Nama Objek</th>
        <td>Makam La Cammunu Karaeng (Leang Karunrung)</td>
      </tr>
      <tr>
        <th>Alamat</th>
        <td>Jl. Karaeng Burane</td>
      </tr>
      <tr>
        <th>Jenis Bangunan</th>
        <td>Struktur</td>
      </tr>
      <tr>
        <th>Kode Cagar Budaya</th>
        <td>CB.6061.20241030.00002</td>
      </tr>
      <tr>
        <th>Penetapan</th>
        <td>SK Wali Kota Nomor 212 Tahun 2024, Tanggal 20 Maret 2024</td>
      </tr>
      <tr>
        <th>Koordinat</th>
        <td>
          <a href="https://www.google.com/maps/place/-4.013073,119.625723/@-4.013073,119.625723,19z" target="_blank" class="map-link">
             <i class="fas fa-map-marker-alt"></i> Lihat di Google Maps
          </a>
        </td>
      </tr>
    </table>
  </div>

  <div class="heritage-desc-card" data-aos="fade-up" data-aos-delay="150">
    <h2>Deskripsi</h2>
    <p>
      La Cammunnu Karaeng Karunrung adalah putera La Wawo Arung Berru Addatuang Sidenreng ke IX dengan We Sompa Daeng Risunra Datu Pammana.
      La Cammunnu Karaeng Karunrung adalah merupakan tokoh sejarah Sulawesi Selatan yang berpengaruh pada pertengahan Abad 19 sebagai seorang pangeran Gowa 
      yang berdarah Sidenreng dan Pammana (Wajo) beliau memilih Kota Pelabuhan Parepare sebagai tempat bermukim dan beliau menganulir segala kepentingan Kerajaan Gowa pada pelabuhan ini,
      termasuk mengembangkan pelabuhan Parepare sehingga dapat disandari oleh kapal uap yang ukurannya relatif lebih besar dibanding kapal kayu.
    </p>
    <p>
      Makam La Cammunnu’ Karaeng Karunrung memiliki nilai penting terkait ilmu pengetahuan dan kebudayaan yang terlihat pada tipilogi makam yang merefleksikan identitas budaya Bugis Makassar yang terlihat 
      pada langgam baya makam Islam yang berkembang pada abad 19-20 Masehi. Demikian juga keberadaan atribut khas pada bagian puncak nisan mempertegas bahwa tokoh yang dimakamkan adalah orang penting yang pada masa hidupnya pernah berkuasa.
    </p>
    <p>
      Makam La Cammunnu’ Karaeng Karungrung berada dalam lokasi yang meruoakan kompleks Makam tua yang oleh masyarakat disebut Kompleks Makam La Cammunnu’ Karaeng Karunrung. Di Lokasi juga terdapat makam tua lainnya namun dalam kondisi rusak.
      Makam La Cammunnu berada di area tengah kompleks makam dengan kondisi realtif cukup terawat. Makam ini memiliki komponen beruap gunungan berbentuk segitiga yang ditempatka pada sisi barat dan timur. Ornamen pada gunungan berupa motif hias pada sisi gunungan yang membentuk segetiga. 
      Komponen lainnya yaitu berupa nisa tipe silindris sebanyak 4 buah. Masing -masing nisan dilengkapi dengan motif hias geometris berupa garis melingkat pada bagian atas yang menjadikan nisan ini menyerupai bentuk gada, sehingga dapat dikategorikan nisan tipe gada, salah satu tipe yang berkembang pada abad 19-20 di wilayah Sulawesi Selatan.
      Pada bagian puncak niisan terdapat motif hias floraistik berupa kelopak bunga yang menyerupai mahkota. Motif ini merupakan atribut khas pada nisan yang merefleksikan bahwa tokoh yang dimakamkan adalah seseorang yang pernah berkuasa atau memiliki jabatan.
    </p>
  </div>

  <div class="heritage-map" data-aos="zoom-in" data-aos-delay="200">
    <h2>Lokasi di Peta</h2>
    <iframe 
      src="https://www.google.com/maps?q=-4.013073,119.625723&hl=id&z=18&output=embed" 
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
  background: url('../img_objek_budaya/leang_karunru.jpg') center/cover no-repeat;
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
