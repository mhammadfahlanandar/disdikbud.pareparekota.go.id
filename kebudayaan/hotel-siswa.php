<?php
include("../include/header.php"); // sudah memuat <html><body>
?>

<div class="heritage-hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Hotel Siswa</h1>
    <p>Cagar Budaya Kota Parepare</p>
  </div>
</div>

<section class="heritage-content">
  <div class="heritage-info-card" data-aos="fade-up">
    <h2>Informasi Objek</h2>
    <table>
      <tr>
        <th>Nama Objek</th>
        <td>Hotel Siswa</td>
      </tr>
      <tr>
        <th>Alamat</th>
        <td>Jl. Baso Daeng Patompo</td>
      </tr>
      <tr>
        <th>Jenis Bangunan</th>
        <td>Bangunan</td>
      </tr>
      <tr>
        <th>Kode Cagar Budaya</th>
        <td>CB.6161.20241030.00009</td>
      </tr>
      <tr>
        <th>Penetapan</th>
        <td>SK Wali Kota Nomor 215 Tahun 2024, Tanggal 20 Maret 2024</td>
      </tr>
      <tr>
        <th>Koordinat</th>
        <td>
          <a href="https://www.google.com/maps/place/-4.006836,119.622512/@-4.006836,119.622512,19z" target="_blank" class="map-link">
             <i class="fas fa-map-marker-alt"></i> Lihat di Google Maps
          </a>
        </td>
      </tr>
    </table>
  </div>

  <div class="heritage-desc-card" data-aos="fade-up" data-aos-delay="150">
    <h2>Deskripsi</h2>
    <p>
      Toko Onderdil Bang Hong Liong (Hotel Siswa) berada di Kecamatan Ujung Kelurahan Ujung Sabbang tepatnya di Jl. Baso Daeng Patompo. 
      Toko Onderdil Bang Hong Lion (Hotel Siswa)ini berwarna putih dan sedikit coklat berlantai tiga yang lantai kedua  dan ketiga terbuat dari kayu dan lantai pertama dari semen. 
      Lantai pertama dipergunakan sebagai repesionis dan dapur, lantai kedua sebagai kamar tamu dan terdapat 10 kamar, 
      sedangkan lantai ketiga terdapat dua kamar dan tidak dipergunakan lagi.
    </p>
    <p>
      Toko Onderdil Bang Hong Liong (Hotel Siswa) secara arsitektural mewakili langgam gaya tertentu yang berkembang pada periode 1930-1950an yang dikenal dengan gaya ekletisisme (gaya campuran). 
      Pada masa tersebut muncul arsitektur Hindia Belanda. Mereka ini menggunakan kebudayaan arsitektur tradisional Indonesia sebagai sumber pengembangannya. Selain itu, secara kesejarahan, Toko Onderdil Bang Hong Liong (Hotel Siswa) ini menjadi penanda Kota Parepare sebagai kota Niaga, 
      di mana salah satu sarana penunjang sebuah bandar niaga adalah penginapan atau hotel.
    </p>
    <p>
      Hotel Siswa sebagai bangunan yang dibangun pada tahun 1940an, secara jelas bawa usia bangunan lebih dari 50 tahun sebagai kriteria utama dalam penetapan suatu obyek menjadi cagar budaya. Selain itu, dalam perjalanannya,  
      Hotel Siswa telah mengalami beberap kali perubahan fungsi yakni took onderdil, 
      bioskop, hingga hotel yang menggambarkan bagaimana perkembangan dan aktivitas kota Parepare.
      Hotel Siswa merupakan bukti perjalanan sejarah Kota parepare sebagai kota niaga. Hotel Siswa merupakan satu-satunya hotel yang tersisa dari periode pra kemerdekaan dan menjadi pengingat kita bersama sejarah Parepare sebagai kota pelabuhan yang identik dengan aktivitas niaga.
    </p>
    <p>
      Toko Onderdil Bagn Hong (Hotel Siswa) merupakan bangunan tua yang terdapat di Kota Parepare. Bangunan ini merupakan bangunan yang dibangun oleh orang Cina yang dulunya digunakan sebagai toko alat motor Bang Hong Lion merupakan terkaya di Parepare, 
      kemudian tokoh tersebut terkena Bom pada saat itu sehingga bagian tengah bangunan menyisahkan lubang kemudian dijual pada tahun 1970an. Toko Onderdil Bang Hng Liong (Hotel Siswa) ini juga pernah digunakan sebagai Bioskop kemudian dijadikan Hotel. Bangunan ini dibangun sekitar tahun 1940an. 
      Pemilik pertama merupakan orang Tionghoa yang bernama Bang Hong Lion, Kemudian dibeli oleh orang pribumi yang berasal dari Polmas yang bernama Andi Siswaka, 
      itulah mengapa hotel ini dinamakan Hotel Siswa. Adapun pemilik yang sekarang yaitu Ibu Yeni yang tinggal di Jl. Andi Makkasau.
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
  height: 450px;
  background: url('../img_objek_budaya/hotel-siswa.png') center/cover no-repeat;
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
