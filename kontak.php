<?php include "include/header.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak | Dinas Pendidikan dan Kebudayaan Kota Parepare</title>

<style>
/* ===== GLOBAL ===== */
body {
  font-family: 'Segoe UI', sans-serif;
  background: #f8faff;
  margin: 0;
  padding: 0;
  color: #333;
}

/* ===== FIX NAVBAR OVERLAP ===== */
header {
  margin-bottom: 130px; /* JARAK DARI HEADER DIPERBESAR */
}

/* ===== TITLE ===== */
h2 {
  text-align: center;
  color: #004aad;
  font-size: 32px;
  margin-top: 60px;
  margin-bottom: 8px;
}

p.subtext {
  text-align: center;
  color: #555;
  font-size: 15px;
  margin-bottom: 35px;
}

/* ===== SECTION ===== */
.kontak-section {
  width: 100%;
  max-width: 1100px;
  margin: 0 auto;
  padding: 40px 20px; /* padding lebih luas */
}

/* ===== CONTAINER ===== */
.kontak-container {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.07);
  padding: 50px 60px;
  width: 100%;
}

/* ===== BAGIAN ISI ===== */
.kontak-left {
  width: 100%;
  text-align: center;
}

.gedung-img {
  width: 100%;
  max-width: 600px;
  height: auto;
  border-radius: 12px;
  margin-bottom: 15px;
  box-shadow: 0 3px 12px rgba(0,0,0,0.1);
}

.kontak-left h3 {
  font-size: 24px;
  color: #004aad;
  font-weight: bold;
  margin-bottom: 8px;
}

.divider {
  width: 100%;
  height: 2px;
  background: #e7e9f0;
  margin: 15px 0 20px 0;
  border-radius: 4px;
}

/* ===== CONTACT INFO ===== */
.contact-info {
  max-width: 700px;
  margin: 0 auto 25px auto;
  text-align: left; /* RATA KIRI */
  line-height: 1.8;
  font-size: 15px;
}

.contact-info p {
  margin: 6px 0;
}

.contact-info strong {
  color: #004aad;
}

.contact-info a {
  color: #0077ff;
  font-weight: 600;
  text-decoration: none;
  transition: 0.2s;
}

.contact-info a:hover {
  text-decoration: underline;
  color: #004aad;
}

/* ===== JAM KERJA ===== */
.jam-kerja {
  max-width: 700px;
  margin: 0 auto 40px auto;
  background: #f3f7ff;
  padding: 18px;
  border-radius: 10px;
  text-align: left;
}

.jam-kerja h4 {
  color: #004aad;
  margin-bottom: 10px;
  text-align: center; /* JUDUL JAM KERJA DI TENGAH */
}

.jam-kerja table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

.jam-kerja td {
  padding: 5px 0;
}

.tutup {
  font-weight: bold;
  color: #d63232;
}

/* ===== MAP ===== */
.map-section {
  text-align: center;
  margin-top: 50px;
  margin-bottom: 20px;
}

.map-section h4 {
  color: #004aad;
  font-size: 20px;
  margin-bottom: 18px;
}

.kontak-map {
  width: 100%;
  max-width: 900px;
  margin: 0 auto;
}

.kontak-map iframe {
  width: 100%;
  height: 420px;
  border: none;
  border-radius: 12px;
  box-shadow: 0 3px 12px rgba(0,0,0,0.1);
}

/* ===== BUTTONS ===== */
.btn-lokasi, .btn-pengaduan {
  display: inline-block;
  padding: 12px 25px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
  margin: 20px 10px 0 10px;
}

.btn-lokasi {
  background: #004aad;
  color: #fff;
}

.btn-lokasi:hover {
  background: #003a88;
  transform: translateY(-2px);
}

.btn-pengaduan {
  background: #25d366;
  color: #fff;
}

.btn-pengaduan:hover {
  background: #1ebe5d;
  transform: translateY(-2px);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 600px) {
  .kontak-container {
    padding: 25px;
  }

  .gedung-img {
    width: 100%;
  }

  .btn-lokasi, .btn-pengaduan {
    display: block;
    margin: 10px auto;
  }
}
</style>
</head>

<body>

<main class="kontak-section">
  <h2>Hubungi Kami</h2>
  <p class="subtext">Temukan lokasi dan informasi kontak Dinas Pendidikan dan Kebudayaan Kota Parepare.</p>

  <div class="kontak-container">
    <div class="kontak-left">
      <img src="img/disdikbud.jpg" alt="Gedung Dinas Pendidikan" class="gedung-img" />
      <h3>Dinas Pendidikan dan Kebudayaan Kota Parepare</h3>

      <div class="divider"></div>

      <div class="contact-info">
        <p>📍 <strong>Alamat:</strong> Jl. Pettana Rajeng No. 1, Kota Parepare</p>
        <p>☎️ <strong>Telp./Fax:</strong> (0421) 21166</p>
        <p>📧 <strong>Email:</strong> <a href="mailto:dinaspendidikan@pareparekota.go.id">dinaspendidikan@pareparekota.go.id</a></p>
        <p>📷 <strong>Instagram:</strong> <a href="https://www.instagram.com/disdikbudkotaparepare/" target="_blank">@disdikbudkotaparepare</a></p>
        <p>▶️ <strong>YouTube:</strong> <a href="https://www.youtube.com/@disdikbudkotaparepare2827" target="_blank">Disdikbud Kota Parepare</a></p>
      </div>

      <div class="jam-kerja">
        <h4>Jam Kerja</h4>
        <table>
          <tr><td>Senin - Kamis</td><td>08.00 - 16.00 WITA</td></tr>
          <tr><td>Jumat</td><td>08.00 - 16.30 WITA</td></tr>
          <tr><td>Sabtu - Minggu</td><td><span class="tutup">Tutup</span></td></tr>
        </table>
      </div>

      <!-- BAGIAN MAP DENGAN JUDUL -->
      <div class="map-section">
        <h4>📍 Lokasi Kami</h4>
        <div class="kontak-map">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.2798892341687!2d119.6228035!3d-4.0087942!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d95bb0046119e93%3A0x492f45147283381!2sDinas%20Pendidikan%20dan%20Kebudayaan%20Kota%20Parepare!5e0!3m2!1sid!2sid!4v1730090000000!5m2!1sid!2sid"
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>

      <a href="https://www.google.com/maps?q=-4.0087942,119.6228035" target="_blank" rel="noopener noreferrer" class="btn-lokasi">
        📍 Lihat Lokasi di Google Maps
      </a>

      <a href="form_pengaduan.php" class="btn-pengaduan">📩 Buka Form Pengaduan</a>
    </div>
  </div>
</main>

<?php include "include/footer.php"; ?>

</body>
</html>
