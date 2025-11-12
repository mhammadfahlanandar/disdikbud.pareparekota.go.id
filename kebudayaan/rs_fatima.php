<?php
include("../include/header.php"); 
?>

<div class="heritage-hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Rumah Bersalin Fatima (Rumah Sakit Fatima)</h1>
    <p>Cagar Budaya Kota Parepare</p>
  </div>
</div>

<section class="heritage-content">
  <div class="heritage-info-card" data-aos="fade-up">
    <h2>Informasi Objek</h2>
    <?php 
      // Data objek budaya
      $nama_objek = "Rumah Bersalin Fatima (Rumah Sakit Fatima)";
      $alamat = "Jl. Ilham, Kota Parepare";
      
      // Encode nama objek & alamat agar bisa digunakan di URL
      $map_query = urlencode("$nama_objek, $alamat");
      $map_link = "https://www.google.com/maps/search/?api=1&query=$map_query";
    ?>
    <table>
      <tr>
        <th>Nama Objek</th>
        <td><?= $nama_objek; ?></td>
      </tr>
      <tr>
        <th>Alamat</th>
        <td><?= $alamat; ?></td>
      </tr>
      <tr>
        <th>Jenis Bangunan</th>
        <td>Bangunan</td>
      </tr>
      <tr>
        <th>Kode Cagar Budaya</th>
        <td>CB.6061.20241118.00002</td>
      </tr>
      <tr>
        <th>Penetapan</th>
        <td>SK Wali Kota Nomor 217 Tahun 2024, Tanggal 20 Maret 2024</td>
      </tr>
      <tr>
        <th>Koordinat / Lokasi</th>
        <td>
          <a href="<?= $map_link; ?>" target="_blank" class="map-link">
            📍 Lihat di Google Maps
          </a>
        </td>
      </tr>
    </table>
  </div>

  <div class="heritage-desc-card" data-aos="fade-up" data-aos-delay="150">
    <h2>Deskripsi</h2>
    <p>
     Sejarah awal berdirinya RS Fatima mulai dirintis pada 1953 oleh seorang suster terjerat Biarawati Karya Kesehatan yaitu dr. Anna Dengel. Kepala Daerah Kotamadya Parepare waktu itu mengundang pada suster-suster BKK yang bekerja di Ujung Pandang (sekarang ini Makassar) untuk memulai satu Klinik Bersalin dan terus mulai berkembang dengan latar sejarah operasionalnya pada 26 April 1954 Sr. Elisabeth Hammelder, BKK dan Sr. 
     Theresia Van Ham, BKK sebagai utusan BKK ke Parepare dan mulai bekerja di Patoran Jl. Veteran Parepare. Dari hasil kerja keras mereka, maka didirikan satu bangsal untuk ibu dan bayi. Atas kerjasama dengan pastor Van Schaik, pada 1 Mei 1954 bangsal tersebut resmi berstatus sebagai Rs Bersalin.
    </p>
    <p>
      Pada 15 April 1956 peletakan batu pertama oleh Sr.Dr. Anna Dengel sebagai pendiri BKK, pembangunan gedung tersebut dibantu oleh Kementerian Sosial dari Jakarta sebesar Rp500.000,-. Pada tahun 1966 di Panyanya dibuka unit pelayanan BKIA yang dikoordinir oleh Sr. Vianney untuk orang miskin di sekitar Penyanya. Tanggal 31 Juni 1968 Intuisi Kesehatan R.S.
      Bersalin berubah status dari RS. Bersalin menjadi R.S. Fatima sesuai SK Menteri Kesehatan RI No. 49/B.W/1.0/68 dan Sr. Dr. J. Barten diangkat menjadi Administator  pertama. Ada beberapa momen yang penting sehubungan dengan pengembangan gedung , 
      pengembangan pelayanan, pengembangan SDM karyawan karyawati rumah sakit, san pergantian jabatan dalam kurun waktu antara tahun 985 s/d 2009. Sabtu, 1 Mei 2004 RS Fatima genap berusia 50 Tahun yang merupakan tahun emas sebuah tonggak yang tergolong matang dan dewasa, hingga saat ini telah berusia 61 tahun melayani masyarakat dalam bidang kesehatan.
    </p>
    <p>
      Rumah Sakit Fatima merupakan klinik bersalin pertama yang didirikan di Kota Parepare dan didirikan oleh seorang Biarawati.
    </p>
  </div>

  <div class="heritage-map" data-aos="zoom-in" data-aos-delay="200">
    <h2>Lokasi di Peta</h2>
    <iframe 
      src="https://www.google.com/maps?q=Rumah+Bersalin+Fatima+Parepare&hl=id&z=18&output=embed" 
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
  background: url('../img_objek_budaya/rs fatima.jpg') center/cover no-repeat;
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
