<?php include "../include/header.php"; ?>

<!-- Bootstrap Icons (pastikan juga ada di header.php) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
main {
  margin-top: 130px;
  font-family: 'Poppins', sans-serif;
}

/* === WRAPPER === */
.pmgtk-wrapper {
  background: linear-gradient(to bottom, #fafaff, #eef3ff);
  padding: 60px 20px 100px;
  border-radius: 0 0 40px 40px;
  position: relative;
}

/* === TOMBOL KEMBALI === */
.back-btn {
  position: absolute;
  top: 20px;
  left: 20px;
  background: #7e57c2;
  color: #fff;
  padding: 8px 16px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 5px;
  transition: background 0.3s ease;
}
.back-btn:hover {
  background: #5e35b1;
}

/* === JUDUL & DESKRIPSI === */
.pmgtk-wrapper h2 {
  text-align: center;
  color: #5e35b1;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 20px;
}

.pmgtk-wrapper p.description {
  max-width: 850px;
  margin: 0 auto 60px;
  text-align: center;
  color: #555;
  font-size: 1rem;
  line-height: 1.7;
  background: #ffffff;
  padding: 20px 25px;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* === CARD CONTAINER === */
.card-container {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 35px;
}

/* === CARD STYLE === */
.pmgtk-card {
  background: white;
  width: 280px;
  border-radius: 18px;
  text-align: center;
  padding: 30px 20px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  border-top: 6px solid #7e57c2;
}

.pmgtk-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.pmgtk-card i {
  font-size: 3rem;
  color: #7e57c2;
  margin-bottom: 15px;
}

.pmgtk-card h4 {
  font-weight: 600;
  color: #333;
  margin-bottom: 10px;
}

.pmgtk-card p {
  color: #666;
  font-size: 0.95rem;
  margin-bottom: 20px;
}

.pmgtk-card a {
  background: #7e57c2;
  color: white;
  text-decoration: none;
  padding: 10px 22px;
  border-radius: 8px;
  font-weight: 500;
  transition: background 0.3s ease;
}

.pmgtk-card a:hover {
  background: #5e35b1;
}
</style>

<main>
  <section class="pmgtk-wrapper container">

    <!-- TOMBOL KEMBALI -->
    <a href="data-sekolah.php" class="back-btn"><i class="bi bi-arrow-left"></i> Kembali</a>

    <h2 data-aos="fade-up">PMGTK</h2>

    <p class="description" data-aos="fade-up" data-aos-delay="100">
      Bidang <strong>Peningkatan Mutu Guru dan Tenaga Kependidikan (PMGTK)</strong> berperan penting dalam upaya meningkatkan kompetensi, profesionalisme, serta kinerja guru dan tenaga pendidik di Kota Parepare.
      Melalui berbagai program pelatihan, pendampingan, dan pengembangan profesional, PMGTK berkomitmen untuk menciptakan sumber daya manusia pendidikan yang unggul, berintegritas, dan siap menghadapi tantangan era digital.
    </p>

    <div class="card-container" data-aos="fade-up" data-aos-delay="200">

      <!-- CARD 1: Data GTK -->
      <div class="pmgtk-card">
        <i class="bi bi-people"></i>
        <h4>Data Guru & Tenaga Kependidikan</h4>
        <p>Informasi data lengkap tentang guru dan tenaga kependidikan di berbagai jenjang pendidikan di Kota Parepare.</p>
        <a href="Data-PTK-ASN-&-Non-ASN.php">Lihat Data</a>
      </div>

    </div>
  </section>
</main>

<?php include "../include/footer.php"; ?>
