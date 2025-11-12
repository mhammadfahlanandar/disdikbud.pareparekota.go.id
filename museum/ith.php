<?php include('../include/header.php'); ?>

<style>
  body {
    background-color: #f8faff;
    font-family: 'Poppins', sans-serif;
    padding-top: 100px; /* untuk navbar fixed */
  }

  /* HERO ITH */
  .ith-header {
    background: linear-gradient(rgba(0,0,50,0.6), rgba(0,0,70,0.6)), url('img/ith.jpg') center/cover no-repeat;
    color: white;
    text-align: center;
    padding: 120px 20px;
    border-radius: 0 0 40px 40px;
    position: relative;
    overflow: hidden;
  }

  .ith-header::after {
    content: '';
    position: absolute;
    bottom: -20px;
    left: 0;
    width: 100%;
    height: 50px;
    background: #f8faff;
    border-radius: 50% 50% 0 0;
  }

  .ith-header h1 {
    font-weight: 700;
    font-size: 3rem;
    margin-bottom: 10px;
    position: relative;
    z-index: 1;
  }

  .ith-header p {
    font-size: 1.2rem;
    color: #e2e2e2;
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
  }

  /* CONTENT ITH */
  .ith-content {
    max-width: 1100px;
    margin: -40px auto 60px auto;
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  }

  .ith-content h2 {
    color: #004aad;
    font-weight: 700;
    margin-bottom: 20px;
    border-left: 5px solid #004aad;
    padding-left: 10px;
  }

  .ith-content p {
    line-height: 1.8;
    color: #444;
    margin-bottom: 20px;
    text-align: justify;
  }

  /* LAYOUT DUA KOLOM */
  .ith-row {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    align-items: flex-start;
  }

  .ith-row .text-col {
    flex: 1.2;
    min-width: 300px;
  }

  .ith-row .image-col {
    flex: 1;
    min-width: 280px;
    text-align: center; /* tombol website di bawah gambar */
  }

  .ith-row .image-col img {
    width: 100%;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    margin-bottom: 15px;
  }

  /* CARD LOKASI */
  .location-cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    margin-top: 20px;
  }

  .location-card {
    background: #f4f8ff;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    padding: 20px;
    max-width: 500px;
    flex: 1;
  }

  .location-card h3 {
    color: #004aad;
    margin-bottom: 10px;
  }

  .location-card p {
    color: #333;
    margin-bottom: 10px;
  }

  .location-card a {
    display: inline-block;
    background: #007bff;
    color: #fff;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
  }

  .location-card a:hover {
    background: #0056b3;
  }

  /* GALERI FOTO */
  .gallery {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 30px;
  }

  .gallery img {
    width: 300px;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
  }

  .gallery img:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
  }

  /* BUTTON WEBSITE */
  .btn-website {
    display: inline-block;
    background: #fcac00ff;
    color: white;
    padding: 12px 25px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s ease, transform 0.3s ease;
  }

  .btn-website:hover {
    background: #1e7e34;
    transform: translateY(-2px);
  }

  /* BUTTON BACK */
  .back-btn {
    display: inline-block;
    margin-top: 40px;
    background: #004aad;
    color: white;
    padding: 12px 25px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s ease, transform 0.3s ease;
  }

  .back-btn:hover {
    background: #00357a;
    color: #fff;
    transform: translateY(-2px);
  }

  @media (max-width: 992px) {
    .ith-row {
      flex-direction: column;
    }
    .location-cards {
      flex-direction: column;
    }
  }
</style>

<!-- HERO -->
<section class="ith-header">
  <h1>Institut Teknologi B.J. Habibie (ITH)</h1>
  <p>Institut yang melanjutkan visi B.J. Habibie dalam pendidikan, teknologi, dan inovasi di Kota Parepare.</p>
</section>

<!-- CONTENT -->
<section class="ith-content container">
  <h2>Tentang Institut Teknologi B.J. Habibie</h2>
  <div class="ith-row">
    <div class="text-col">
      <p>
        Institut Teknologi B.J. Habibie (ITH) adalah perguruan tinggi yang fokus pada ilmu pengetahuan, teknologi, dan inovasi. ITH bertujuan mencetak generasi muda Indonesia yang kompeten sesuai semangat B.J. Habibie sebagai bapak teknologi Indonesia.
      </p>
      <p>
        Kampus ini memiliki fasilitas modern, laboratorium canggih, dan program pendidikan teknik serta manajemen yang mendukung riset dan inovasi. Mahasiswa diajarkan berpikir kritis, kreatif, dan siap menghadapi tantangan global.
      </p>
    </div>
    <div class="image-col">
      <img src="../img/kampus.jpg" alt="Gedung Utama ITH">
      <a href="https://ith.ac.id" target="_blank" class="btn-website">Kunjungi Website Resmi ITH</a>
    </div>
  </div>

  <h2>Lokasi Kampus</h2>
  <div class="location-cards">
    <!-- Kampus 1 -->
    <div class="location-card">
      <h3>Kampus 1 ITH</h3>
      <p>Jalan Hertasning, Kota Parepare, Sulawesi Selatan.</p>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.123456789!2d119.6307588!3d-4.0287652!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d95bbb762bcd13d%3A0x95845218a1ae2419!2sInstitut%20Teknologi%20Bacharuddin%20Jusuf%20Habibie%20Kampus%201!5e0!3m2!1sid!2sid!4v1699999999999!5m2!1sid!2sid" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      <a href="https://www.google.com/maps/place/Institut+Teknologi+Bacharuddin+Jusuf+Habibie+(+ITH+)+Kampus+1+Rektorat/@-4.0287652,119.6307588,17z" target="_blank">Buka di Google Maps</a>
    </div>

    <!-- Kampus 2 -->
    <div class="location-card">
      <h3>Kampus 2 ITH</h3>
      <p>Jalan BJ Habibie, Kota Parepare, Sulawesi Selatan.</p>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.934900761158!2d119.6273601!3d-4.0275475!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d95bb39073b33f3%3A0x9c734d39dc115087!2sInstitut%20Teknologi%20BJ%20Habibie%20Kampus%202!5e0!3m2!1sid!2sid!4v1699999999999!5m2!1sid!2sid" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      <a href="https://www.google.com/maps/place/Institut+Teknologi+Bacharuddin+Jusuf+Habibie+-+Kampus+2/@-4.0275475,119.6273601,17z" target="_blank">Buka di Google Maps</a>
    </div>
  </div>
  
  <div class="text-center">
    <a href="../index.php" class="back-btn">← Kembali ke Beranda</a>
  </div>
</section>

<?php include("../include/footer.php"); ?>
