<?php
include("../include/header.php"); 
?>

<style>
/* ================== GAYA HALAMAN CAGAR BUDAYA ================== */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(to bottom right, #f8faff, #eef3fb);
  margin: 0;
  padding: 0;
  color: #333;
}

/* ======== CONTAINER ======== */
.cagar-container {
  max-width: 1300px;
  margin: 100px auto 60px;
  padding: 20px;
}

.cagar-container h1 {
  text-align: center;
  font-size: 2.4rem;
  color: #0d47a1;
  margin-bottom: 15px;
  text-transform: uppercase;
  font-weight: 700;
  letter-spacing: 1px;
}

.cagar-intro {
  text-align: center;
  max-width: 850px;
  margin: 0 auto 50px;
  color: #555;
  font-size: 1.05rem;
  line-height: 1.7;
}

/* ======== GRID ======== */
.cagar-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
  gap: 25px;
}

/* ======== CARD ======== */
.cagar-card {
  position: relative;
  overflow: hidden;
  border-radius: 14px;
  height: 270px;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(0,0,0,0.15);
  transition: transform 0.35s ease, box-shadow 0.35s ease;
  background-color: #fff;
}

.cagar-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

/* ======== GAMBAR ======== */
.cagar-card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.6s ease;
  filter: brightness(85%);
}

.cagar-card:hover img {
  transform: scale(1.08);
  filter: brightness(100%);
}

/* ======== OVERLAY ======== */
.cagar-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 100%;
  background: linear-gradient(to top, rgba(0,0,0,0.75), rgba(0,0,0,0.05));
  color: #fff;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  padding: 25px;
  opacity: 0;
  transition: opacity 0.4s ease;
}

.cagar-card:hover .cagar-overlay {
  opacity: 1;
}

/* ======== TEKS OVERLAY ======== */
.cagar-overlay h3 {
  margin: 0;
  font-size: 1.3rem;
  font-weight: 700;
  text-shadow: 1px 1px 4px rgba(0,0,0,0.6);
}

.cagar-overlay span {
  font-size: 0.9rem;
  opacity: 0.9;
  margin-top: 5px;
  font-style: italic;
  color: #bbdefb;
}

/* ======== RESPONSIVE ======== */
@media (max-width: 768px) {
  .cagar-container {
    margin-top: 70px;
    padding: 10px;
  }

  .cagar-container h1 {
    font-size: 1.8rem;
  }

  .cagar-intro {
    font-size: 0.95rem;
  }
}
</style>

<div class="cagar-container" data-aos="fade-up">
  <h1>Objek Cagar Budaya Kota Parepare</h1>
  <p class="cagar-intro">
    Kota Parepare memiliki berbagai situs dan bangunan bersejarah yang menjadi bagian penting dari warisan budaya dan perjalanan sejarah daerah ini.
    Setiap objek cagar budaya menyimpan nilai sejarah, arsitektur, dan kisah perjuangan yang patut dilestarikan
    sebagai identitas kebanggaan masyarakat Parepare.
  </p>

  <div class="cagar-grid">
    <?php
    $cagar_budaya = [
      ["Makam Datu Lacincing","makam_datu_lacincing.jpg","makam-datu-lacincing.php"],
      ["Makam Arung Matoa Wajo","makam_matoa_wajo.jpg","arung-matoa.php"],
      ["Rumah Jabatan Asisten Residen Pertama (Rumah Jabatan Wakil Wali Kota)","rumah-jabatan.jpg","rumah-jabatan.php"],
      ["Leang Karunrung","leang_karunru.jpg","leang-karunru.php"],
      ["Bunker Rumah Jabatan Wali Kota Parepare","bungker.png","situs_bunker_jepang.php"],
      ["Rumah Bersalin Fatima (Rumah Sakit Fatima)","rs fatima.jpg","rs_fatima.php"],
      ["Hotel Siswa","hotel_siswa.png","hotel-siswa.php"],
      ["Lapas Lama","lapas_lama.jpg","lapas-lama.php"],
      ["Kantor Pos Pertama","kantor_pos_pertama.jpg","kantor-pos-pertama.php"],
      ["Masjid Tua Bacukiki","masjid-tua-bacukiki.png","masjid_tua_bacukiki.php"],
      ["Masjid Raya Kota Parepare","masjid-raya.jpg","masjid-raya.php"],
      ["Kantor Dinas Pendidikan","kantor-dispen.jpg","kantor-dispen.php"],
      ["Rumah Kelahiran Presiden RI Ke-3 Prof. Dr. Ing. B.J. Habibie","rumah-habibie.jpg","rumah-habibie.php"],
      ["Gereja Immanuel Parepare","gbip.png","gereja-immanuel.php"],
    ];

    foreach ($cagar_budaya as $objek):
    ?>
      <div class="cagar-card" onclick="window.location.href='<?php echo $objek[2]; ?>'">
        <img src="../img_objek_budaya/<?php echo $objek[1]; ?>" alt="<?php echo htmlspecialchars($objek[0]); ?>">
        <div class="cagar-overlay">
          <h3><?php echo htmlspecialchars($objek[0]); ?></h3>
          <span>Klik untuk melihat detail →</span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include("../include/footer.php"); ?>
