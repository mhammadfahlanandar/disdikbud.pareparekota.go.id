<?php
include("../include/header.php"); 
?>

<div class="heritage-hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Bunker Rumah Jabatan Wali Kota Parepare</h1>
    <p>Cagar Budaya Kota Parepare</p>
  </div>
</div>

<section class="heritage-content">
  <div class="heritage-info-card" data-aos="fade-up">
    <h2>Informasi Objek</h2>
    <table>
      <tr>
        <th>Nama Objek</th>
        <td>Bunker Rumah Jabatan Wali Kota Parepare</td>
      </tr>
      <tr>
        <th>Alamat</th>
        <td>Jl. Ganggawa</td>
      </tr>
      <tr>
        <th>Jenis Bangunan</th>
        <td>Bangunan</td>
      </tr>
      <tr>
        <th>Kode Cagar Budaya</th>
        <td> - </td>
      </tr>
      <tr>
        <th>Penetapan</th>
        <td>SK Walikota Nomor 6 Tahun 2025, Tanggal 6 Januari 2025</td>
      </tr>
      <tr>
        <th>Koordinat</th>
        <td>
          <a href="https://www.google.com/maps/place/-4.010786,119.624174/@-4.010786,119.624174,19z" 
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
      Bunker Rumah Jabatan Wali Kota Parepare bereada di sebelah selatan jalan poros parepare-Sidenreng Rappang pada tebing tepat di bawah paagar Rumah Jabatan Wali Kota Parepare sekitar 50 meter sebelah barat gerbang kota. Fasad bangunan memperlihatkan kesan dua bangunan, tetapi dengan tambahan railing penahan tebing bagian asli sebagai struktur atau bangunan menjadi kurang jelas.
      Masing-masing fasad terdiri dari 2 pintu, dengan catatan bahwa fasad sebelah barat terdapat semacam jendela semu berbentuk trapesium terbalik. Fasad sebelah timur berukuran panjag 12 meter dengan pintu timur dan barat dihubungkan dengan lorong horizontal berbentuk U sedalam  3,3 m (ke arah selatan dari pintu timur), dan 3,9 m ke arah selatan di pintu barat. Masing-masing pintu
      terpisah sejauh 7 meter, berukuran tinggi 1,4 meter dengan lebar bawah 0,6 cm, tengah 0,8 cm, dan atas 0,45 m. 
    </p>
    <p>
      Bunker ini diyakini dibangun oleh Pemerintah Kolonial Belanda, namun kemudian dimanfaatkan oleh Tentara Jepang sejak menduduki Indonesia, Khususnya Parepare pada sekitar tahun 1942. Selanjutnya pada zaman kemerdekaan khsusunya masa pemberontakan DI/TII 1958 bunker ini secara bergantian digunakan oleh pemberotak dan TNI dalam merebur pengaruh di Kota Parepare dan wilayah sekitar. 
      Selain itu, masyarakat juga mengenal tempat ini sebagai tempat memperoleh sumber ait bersih saat suplai air bersih tidak mencukupi. 
    </p>
    <p>
      Pada masa pemerintahan Walikota Zain Kator antara 2003-2013 pemerintah kota melakukan revitalisasi dengan penambahan perkuatan dan tegel keramik.
    </p>
  </div>

  <div class="heritage-map" data-aos="zoom-in" data-aos-delay="200">
    <h2>Lokasi di Peta</h2>
    <iframe 
      src="https://www.google.com/maps?q=-4.010786,119.624174&hl=id&z=18&output=embed" 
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
  background: url('../img_objek_budaya/bungker.png') center/cover no-repeat;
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
