<?php include "../include/header.php"; ?>

<!-- Tambahkan link Bootstrap Icons jika belum ada di header.php -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
main {
  margin-top: 130px;
  margin-bottom: 100px; /* Memberi jarak dengan footer */
  font-family: 'Poppins', sans-serif;
}

/* === JUDUL === */
main h2 {
  font-weight: 700;
  color: #0056b3;
  text-transform: uppercase;
  letter-spacing: 1px;
}

main p {
  color: #555;
  max-width: 700px;
  margin: 0 auto 40px auto;
  line-height: 1.6;
}

/* === WRAPPER KARTU === */
.school-levels {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 40px;
  margin-top: 40px;
}

/* === KARTU SEKOLAH === */
.school-card {
  width: 270px;
  background: #ffffff;
  border-radius: 18px;
  text-decoration: none;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
  padding: 35px 25px;
  transition: all 0.3s ease;
  color: #333;
  position: relative;
  overflow: hidden;
}

.school-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

/* === Warna tema tiap bidang === */
.school-card.tk { border-top: 6px solid #ffca28; }      /* Kuning - PAUD */
.school-card.sd { border-top: 6px solid #42a5f5; }      /* Biru - SD */
.school-card.pmgtk { border-top: 6px solid #ab47bc; }   /* Ungu - PMGTK */

/* === Ikon besar === */
.school-card i {
  font-size: 3.2rem;
  margin-bottom: 18px;
  display: block;
}

/* Warna ikon sesuai bidang */
.school-card.tk i { color: #f4b400; }       /* PAUD */
.school-card.sd i { color: #1e88e5; }       /* SD */
.school-card.pmgtk i { color: #8e24aa; }    /* PMGTK */

/* === Judul & teks === */
.school-card h5 {
  font-weight: 600;
  margin-top: 10px;
  color: #222;
  font-size: 1.15rem;
}

.school-card span {
  font-size: 0.9rem;
  color: #666;
  display: block;
  margin-top: 10px;
  line-height: 1.5;
}

/* === Efek hover warna lembut === */
.school-card.tk:hover { background: #fff8e1; }
.school-card.sd:hover { background: #e3f2fd; }
.school-card.pmgtk:hover { background: #f3e5f5; }

/* === RESPONSIVE (Mobile) === */
@media (max-width: 768px) {
  main {
    margin-top: 100px;
    margin-bottom: 80px;
  }

  .school-levels {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    justify-items: center;
    gap: 25px;
  }

  .school-card {
    width: 90%;
    padding: 25px 15px;
    border-radius: 14px;
  }

  .school-levels .school-card:nth-child(3) {
    grid-column: span 2;
    justify-self: center;
    width: 80%;
  }

  .school-card i {
    font-size: 2.6rem;
  }

  .school-card h5 {
    font-size: 1rem;
  }

  .school-card span {
    font-size: 0.85rem;
  }
}
</style>

<main class="container text-center">
  <h2 class="mb-3">Data Bidang Pendidikan</h2>
  <p>Pilih jenjang atau bidang pendidikan untuk melihat daftar sekolah dan informasi lengkap di Kota Parepare.</p>

  <div class="school-levels">

    <!-- PAUD / DIKMAS -->
    <a href="tk.php" class="school-card tk">
      <i class="bi bi-brush-fill"></i>
      <h5>PAUD & DIKMAS</h5>
      <span>Bidang Pembinaan PAUD dan Pendidikan Masyarakat (Dikmas) bertanggung jawab dalam penyelenggaraan, pembinaan, serta pengawasan pendidikan anak usia dini dan pendidikan nonformal.</span>
    </a>

    <!-- SD -->
    <a href="pendidikan_dasar.php" class="school-card sd">
      <i class="bi bi-journal-bookmark-fill"></i>
      <h5>Bidang Pendidikan Dasar</h5>
      <span>Lihat daftar dan profil lengkap Sekolah Dasar se-Kota Parepare untuk mendukung peningkatan mutu pendidikan dasar.</span>
    </a>

    <!-- PMGTK -->
    <a href="pmgtk.php" class="school-card pmgtk">
      <i class="bi bi-person-workspace"></i>
      <h5>PMGTK</h5>
      <span>Bidang Peningkatan Mutu Guru dan Tenaga Kependidikan: pengembangan, pelatihan, dan peningkatan kompetensi tenaga pendidik di Kota Parepare.</span>
    </a>

  </div>
</main>

<?php include "../include/footer.php"; ?>
