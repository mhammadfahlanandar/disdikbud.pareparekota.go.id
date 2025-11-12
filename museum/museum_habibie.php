<?php include('../include/header.php'); ?>

<style>
  body {
    background-color: #f8faff;
    font-family: 'Poppins', sans-serif;
    padding-top: 100px; /* untuk navbar fixed */
  }

  /* HERO MUSEUM */
  .museum-header {
    background: linear-gradient(rgba(0,0,50,0.6), rgba(0,0,70,0.6)), url('img/museum.jpg') center/cover no-repeat;
    color: white;
    text-align: center;
    padding: 120px 20px;
    border-radius: 0 0 40px 40px;
    position: relative;
    overflow: hidden;
  }

  .museum-header::after {
    content: '';
    position: absolute;
    bottom: -20px;
    left: 0;
    width: 100%;
    height: 50px;
    background: #f8faff;
    border-radius: 50% 50% 0 0;
  }

  .museum-header h1 {
    font-weight: 700;
    font-size: 3rem;
    margin-bottom: 10px;
    position: relative;
    z-index: 1;
  }

  .museum-header p {
    font-size: 1.2rem;
    color: #e2e2e2;
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
  }

  /* MUSEUM CONTENT */
  .museum-content {
    max-width: 1000px;
    margin: -40px auto 60px auto;
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  }

  .museum-content h2 {
    color: #004aad;
    font-weight: 700;
    margin-bottom: 20px;
    border-left: 5px solid #004aad;
    padding-left: 10px;
  }

  .museum-content p {
    line-height: 1.8;
    color: #444;
    margin-bottom: 20px;
    text-align: justify;
  }

  .museum-content img.img-fluid {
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

  /* GOOGLE MAPS */
  .museum-location iframe {
    width: 100%;
    height: 400px;
    border: 0;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    transition: transform 0.3s ease;
  }

  .museum-location iframe:hover {
    transform: scale(1.02);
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
    .museum-header h1 {
      font-size: 2rem;
    }
    .museum-content {
      padding: 25px;
      margin-top: 20px;
    }
    .gallery img {
      width: 100%;
      height: auto;
    }
  }
</style>

<!-- HERO -->
<section class="museum-header">
  <h1>Museum BJ Habibie atau Rumah Kelahiran B.J Habibie</h1>
  <p>Mengenang perjalanan hidup dan karya besar B.J. Habibie — putra terbaik bangsa yang lahir di Kota Parepare, Sulawesi Selatan.</p>
</section>

<!-- CONTENT -->
<section class="museum-content container">
  <div class="row align-items-center">
    <!-- Teks -->
    <div class="col-lg-6 mb-4 mb-lg-0">
      <h2>Tentang Museum BJ Habibie</h2>
      <p>
        Museum B.J Habibie atau Rumah Kelahiran B.J Habibie merupakan salah satu ikon penting di Kota Parepare, Sulawesi Selatan. Museum ini dibangun untuk mengenang jasa dan perjalanan hidup Prof. Dr. Ing. Bacharuddin Jusuf Habibie — Presiden ke-3 Republik Indonesia yang lahir di Parepare pada tahun 1936.
      </p>
      <p>
        Di dalam museum ini, pengunjung dapat melihat koleksi foto, replika pesawat, dokumentasi, hingga benda-benda pribadi beliau yang menggambarkan dedikasi Habibie dalam dunia teknologi dan pendidikan.
      </p>
      <p>
        Selain itu, bangunan museum juga dirancang dengan arsitektur modern yang tetap mempertahankan nilai-nilai budaya lokal. Museum BJ Habibie bukan hanya tempat bersejarah, tetapi juga menjadi pusat inspirasi dan pembelajaran.
      </p>
    </div>

    <!-- Foto -->
    <div class="col-lg-6 text-center">
      <img src="../img/museum.jpg" alt="Museum BJ Habibie" class="img-fluid rounded shadow">
    </div>
  </div>

  <!-- Lokasi Museum -->
  <h2 class="mt-5">Lokasi Museum</h2>
  <div class="museum-location text-center mb-4">
    <p>Museum BJ Habibie terletak di Jalan BJ Habibie, Kelurahan Ujung Sabbang, Kecamatan Ujung, Kota Parepare, Sulawesi Selatan.</p>

    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.934900761158!2d119.62901757446947!3d-4.008273496457111!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d8bda1d92ef3f1b%3A0x1234567890abcdef!2sMuseum%20BJ%20Habibie!5e0!3m2!1sid!2sid!4v1699999999999!5m2!1sid!2sid" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

    <a href="https://maps.app.goo.gl/Eop2wN3G8Mx74zmK6" target="_blank" class="btn-maps mt-3">Buka di Google Maps</a>
  </div>

  <!-- Galeri Foto -->
  <h2>Galeri Foto</h2>
  <div class="gallery">
    <img src="../img museum/tampilan gedung.jpg" alt="Tampak Depan Museum BJ Habibie">
    <img src="../img/museum2.jpeg" alt="Interior Museum BJ Habibie">
    <img src="../img/museum3.jpg" alt="Koleksi Museum BJ Habibie">
    <img src="../img museum/WhatsApp Image 2025-11-10 at 10.12.11_01ff65f9.jpg" alt="Miniatur Pesawat dan Dokumen">
    <img src="../img museum/WhatsApp Image 2025-11-10 at 10.12.11_225c0743.jpg" alt="Miniatur Pesawat dan Dokumen">
    <img src="../img museum/WhatsApp Image 2025-11-10 at 10.12.12_514e5b8d.jpg" alt="Miniatur Pesawat dan Dokumen">
    <img src="../img museum/museum4.jpg" alt="Miniatur Pesawat dan Dokumen">  
  </div>

  <div class="text-center mt-4">
    <a href="../index.php" class="back-btn">← Kembali ke Beranda</a>
  </div>
</section>

<?php include("../include/footer.php"); ?>
