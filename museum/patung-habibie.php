<?php include('../include/header.php'); ?>

<style>
  body {
    background-color: #f8faff;
    font-family: 'Poppins', sans-serif;
    padding-top: 100px;
  }

  /* HERO / HEADER PATUNG HABIBIE & AINUN */
  .patung-header {
    background: linear-gradient(rgba(0,0,50,0.6), rgba(0,0,70,0.6)), url('img/patung-habibie-ainun.jpg') center/cover no-repeat;
    color: white;
    text-align: center;
    padding: 120px 20px;
    border-radius: 0 0 40px 40px;
    position: relative;
    overflow: hidden;
  }

  .patung-header::after {
    content: '';
    position: absolute;
    bottom: -20px;
    left: 0;
    width: 100%;
    height: 50px;
    background: #f8faff;
    border-radius: 50% 50% 0 0;
  }

  .patung-header h1 {
    font-weight: 700;
    font-size: 3rem;
    margin-bottom: 10px;
    z-index: 1;
    position: relative;
  }

  .patung-header p {
    font-size: 1.2rem;
    color: #e2e2e2;
    max-width: 800px;
    margin: 0 auto;
    z-index: 1;
    position: relative;
  }

  /* CONTENT SECTION */
  .patung-content {
    max-width: 1000px;
    margin: -40px auto 60px auto;
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  }

  .patung-content h2 {
    color: #004aad;
    font-weight: 700;
    margin-bottom: 20px;
    border-left: 5px solid #004aad;
    padding-left: 10px;
  }

  .patung-content p {
    line-height: 1.8;
    color: #444;
    margin-bottom: 20px;
    text-align: justify;
  }

  .patung-content img.img-fluid {
    max-height: 350px;
    object-fit: cover;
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

  /* BUTTON */
  .btn-maps {
    display: inline-block;
    margin-top: 15px;
    background: #007bff;
    color: white;
    padding: 12px 25px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s ease, transform 0.3s ease;
  }

  .btn-maps:hover {
    background: #0056b3;
    transform: translateY(-2px);
  }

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

  @media (max-width: 768px) {
    .patung-header h1 {
      font-size: 2rem;
    }
    .patung-content {
      padding: 25px;
      margin-top: 20px;
    }
    .gallery img {
      width: 100%;
      height: auto;
    }
  }
</style>

<!-- HERO SECTION -->
<section class="patung-header">
  <h1>monumen cinta sejati Habibie & Ainun</h1>
  <p>Monumen penghormatan bagi B.J. Habibie dan istrinya, Ainun, simbol inspirasi cinta dan dedikasi bagi bangsa.</p>
</section>

<!-- CONTENT SECTION -->
<section class="patung-content container">
  <div class="row align-items-center">
    <!-- Teks -->
    <div class="col-lg-6 mb-4 mb-lg-0">
      <h2>Monumen Cinta Sejati Habibie-Ainun</h2>
      <p>
        Monumen Cinta Sejati Habibie-Ainun dibangun sebagai simbol penghargaan terhadap pasangan legendaris yang memberi inspirasi dalam bidang teknologi, pendidikan, dan cinta sejati. Patung ini menampilkan figur Habibie berdiri berdampingan dengan Ainun, menunjukkan keharmonisan dan dedikasi mereka.
      </p>
      <p>
        Monumen ini terletak di lokasi strategis Kota Parepare dan menjadi salah satu destinasi wisata edukatif dan cagar budaya yang menarik bagi masyarakat, pelajar, dan wisatawan.
      </p>
    </div>

    <!-- Foto -->
    <div class="col-lg-6 text-center">
      <img src="../img/monum.png" alt="Patung BJ Habibie & Ainun" class="img-fluid rounded shadow">
    </div>
  </div>

  <!-- Lokasi  -->
  <h2 class="mt-5">Lokasi Monumen </h2>
  <div class="museum-location text-center mb-4">
    <p>Monumen Cinta Sejati Habibie-Ainun berada di Jalan BJ Habibie, Kota Parepare, Sulawesi Selatan.</p>
    
    <div style="width:100%; max-width:800px; margin:20px auto; border-radius:15px; overflow:hidden; box-shadow:0 5px 20px rgba(0,0,0,0.2);">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.9283515982037!2d119.6194273!3d-4.012583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d95bb232bf5cf11%3A0x3a80ffefd0a13f1f!2sMonumen%20Cinta%20Sejati%20Habibie-Ainun!5e0!3m2!1sid!2sid!4v1731000000000!5m2!1sid!2sid"
        width="100%" 
        height="400" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

    <a href="https://maps.app.goo.gl/Eop2wN3G8Mx74zmK6" target="_blank" class="btn-maps mt-3">
      Buka di Google Maps
    </a>
  </div>

  <div class="text-center mt-4">
    <a href="../index.php" class="back-btn">← Kembali ke Beranda</a>
  </div>
</section>

<?php include("../include/footer.php"); ?>
