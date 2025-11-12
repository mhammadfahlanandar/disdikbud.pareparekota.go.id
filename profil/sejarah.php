<?php include("../include/header.php"); ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sejarah | Disdikbud Parepare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9fafc;
      color: #333;
      padding-top: 70px;
    }

    /* HERO */
    .hero {
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('../img/disdikbud.jpg') center/cover no-repeat;
      color: #fff;
      text-align: center;
      padding: 80px 20px 60px;
    }

    .hero h1 {
      font-weight: 700;
      font-size: 2.5rem;
      text-shadow: 0 3px 15px rgba(0,0,0,0.3);
    }

    .hero p {
      font-size: 1.1rem;
      margin-top: 15px;
      max-width: 650px;
      margin-left: auto;
      margin-right: auto;
      opacity: 0.9;
    }

    /* TIMELINE */
    .timeline {
      padding: 60px 0;
      max-width: 1000px;
      margin: 0 auto;
    }

    .timeline img.timeline-main {
      width: 100%;
      border-radius: 12px;
      margin-bottom: 40px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .timeline-item {
      background: #fff;
      border-radius: 12px;
      padding: 25px 30px;
      margin-bottom: 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
    }

    .timeline-item:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .timeline-content h3 {
      color: #0d6efd;
      font-weight: 600;
      margin-bottom: 10px;
      font-size: 1.4rem;
    }

    .timeline-content p {
      color: #555;
      line-height: 1.7;
      margin-bottom: 0;
    }

    /* SIMPEL BULLET */
    .timeline-item::before {
      content: '';
      position: absolute;
      left: -12px;
      top: 25px;
      width: 16px;
      height: 16px;
      background: #0d6efd;
      border-radius: 50%;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .hero h1 { font-size: 1.9rem; }
      .hero p { font-size: 0.95rem; }
      .timeline-item { padding: 20px 20px 20px 40px; position: relative; }
      .timeline-item::before { left: 15px; top: 20px; }
    }

    @media (max-width: 480px) {
      .hero h1 { font-size: 1.6rem; }
      .hero p { font-size: 0.85rem; }
      .timeline-item { padding: 15px 15px 15px 40px; }
    }
  </style>
</head>
<body>

  <!-- HERO -->
  <section class="hero">
    <div class="container">
      <h1>Sejarah Dinas Pendidikan & Kebudayaan Kota Parepare</h1>
      <p>Menapaki perjalanan panjang dalam membangun generasi cerdas dan melestarikan nilai-nilai budaya di Kota Parepare.</p>
    </div>
  </section>

  <!-- TIMELINE -->
  <section class="timeline">
    <div class="container">

      <!-- GAMBAR UTAMA -->
      <img src="../img/aula.jpg" class="timeline-main" alt="Sejarah Disdikbud Parepare">

      <!-- ITEM TIMELINE -->
      <div class="timeline-item" data-aos>
        <div class="timeline-content">
          <h3>Asal Mula: Sekolah Cina “Kuomintang”</h3>
          <p>
            Sejarah pendidikan di Kota Parepare bermula dari berdirinya Sekolah Cina yang dikenal dengan nama <strong>Kuomintang</strong>.
            Sekolah ini didirikan oleh komunitas Tionghoa yang telah lama menetap di Parepare dan membuka akses pendidikan modern bagi masyarakat setempat.
          </p>
        </div>
      </div>

      <div class="timeline-item" data-aos>
        <div class="timeline-content">
          <h3>Awal Berdirinya Dinas Pendidikan & Kebudayaan</h3>
          <p>
            Dinas Pendidikan dan Kebudayaan Kota Parepare resmi dibentuk sebagai lembaga pelaksana urusan pemerintahan daerah
            di bidang pendidikan dan kebudayaan, menjadi ujung tombak dalam membangun sumber daya manusia berilmu, berkarakter, dan berbudaya.
          </p>
        </div>
      </div>

      <div class="timeline-item" data-aos>
        <div class="timeline-content">
          <h3>Perkembangan dan Transformasi</h3>
          <p>
            Dalam menghadapi perubahan zaman, Dinas Pendidikan dan Kebudayaan terus beradaptasi dengan kemajuan teknologi.
            Inovasi digital diterapkan untuk mendukung proses belajar mengajar, sistem informasi pendidikan, serta pengelolaan kegiatan budaya.
          </p>
        </div>
      </div>

      <div class="timeline-item" data-aos>
        <div class="timeline-content">
          <h3>Komitmen dan Prestasi</h3>
          <p>
            Melalui kolaborasi dengan berbagai lembaga pendidikan, komunitas, dan instansi lainnya, dinas ini berhasil menyelenggarakan
            program unggulan dan meraih prestasi di tingkat daerah maupun nasional, mencerminkan dedikasi terhadap kemajuan pendidikan
            dan kebudayaan di Parepare.
          </p>
        </div>
      </div>

    </div>
  </section>

  <script>
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('aos-animate');
      });
    }, { threshold: 0.2 });

    document.querySelectorAll('[data-aos]').forEach(el => observer.observe(el));
  </script>

</body>
</html>

<?php include("../include/footer.php"); ?>
