<?php include("../include/header.php"); ?>

<!-- Bootstrap & Icons sudah dipanggil di header.php -->

<style>
  body {
    background: #f4f8ff;
    font-family: 'Segoe UI', sans-serif;
    color: #333;
    overflow-x: hidden;
    padding-top: 80px; /* sesuaikan dengan tinggi navbar */
  }

  /* ===== HERO SECTION ===== */
  .hero {
    background: linear-gradient(135deg, #004aad, #007bff);
    color: #fff;
    text-align: center;
    padding: 60px 20px 90px;
    position: relative;
    overflow: hidden;
  }

  .hero h1 {
    font-weight: 700;
    font-size: 2.7rem;
    letter-spacing: 0.5px;
    animation: fadeInDown 1s ease forwards;
  }

  .hero p {
    font-size: 1.1rem;
    margin-top: 10px;
    opacity: 0.9;
    animation: fadeInUp 1.2s ease forwards;
  }

  .hero::after {
    content: "";
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 80px;
    background: linear-gradient(to bottom, #004aad, #f4f8ff);
    clip-path: polygon(0 100%, 100% 0, 100% 100%);
  }

  @keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* ===== CONTENT SECTION ===== */
  .content-section {
    background: #f4f8ff;
    padding: 70px 20px;
  }

  .content-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    padding: 50px 40px;
    max-width: 900px;
    margin: 0 auto;
    border-top: 6px solid #004aad;
    transition: all 0.4s ease;
    opacity: 0;
    transform: translateY(30px);
  }

  .content-card.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .content-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
  }

  .section-title {
    text-align: center;
    color: #004aad;
    font-weight: 700;
    font-size: 1.9rem;
    margin-bottom: 40px;
    position: relative;
  }

  .section-title::after {
    content: '';
    display: block;
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #004aad, #007bff);
    margin: 12px auto 0;
    border-radius: 5px;
  }

  /* ===== VISI ===== */
  .visi-box {
    background: linear-gradient(135deg, #eaf1ff, #f8fbff);
    border-left: 5px solid #004aad;
    border-radius: 14px;
    padding: 25px;
    font-size: 1.1rem;
    font-style: italic;
    color: #222;
    line-height: 1.7;
    margin-bottom: 40px;
    position: relative;
    transition: all 0.3s ease;
  }

  .visi-box::before {
    content: '“';
    font-size: 3rem;
    color: #004aad;
    position: absolute;
    top: -10px;
    left: 15px;
    opacity: 0.3;
  }

  .visi-box:hover {
    background: linear-gradient(135deg, #d7e4ff, #eaf1ff);
    transform: translateY(-3px);
  }

  /* ===== MISI ===== */
  .misi-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .misi-list li {
    background: #f6f9ff;
    border-left: 6px solid #004aad;
    border-radius: 14px;
    padding: 15px 20px;
    margin-bottom: 15px;
    font-size: 1.05rem;
    display: flex;
    align-items: flex-start;
    transition: all 0.35s ease, box-shadow 0.35s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    cursor: default;
    opacity: 0;
    transform: translateY(20px);
  }

  .misi-list li.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .misi-list li:hover {
    background: #e9f1ff;
    transform: translateX(6px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.08);
  }

  .misi-list i {
    font-size: 1.4rem;
    color: #004aad;
    margin-right: 12px;
    margin-top: 2px;
  }

  @media (max-width: 768px) {
    .hero h1 { font-size: 2rem; }
    .hero p { font-size: 1rem; }
    .content-card { padding: 35px 20px; }
    .visi-box { font-size: 1rem; padding: 20px; }
    .misi-list li { font-size: 0.95rem; padding: 12px 15px; }
  }
</style>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <h1>Visi & Misi</h1>
    <p>Dinas Pendidikan dan Kebudayaan Kota Parepare</p>
  </div>
</section>

<!-- CONTENT -->
<section class="content-section">
  <div class="content-card" id="content-card">
    <h2 class="section-title">Visi & Misi Dinas Pendidikan dan Kebudayaan</h2>

    <!-- VISI -->
    <h5 class="text-primary fw-bold mb-3"><i class="bi bi-lightbulb-fill me-2"></i>Visi</h5>
    <div class="visi-box">
      “Terwujudnya penyelenggaraan pendidikan dan kebudayaan yang berkualitas, inklusif, dan berbasis pelayanan publik yang unggul.”
    </div>

    <!-- MISI -->
    <h5 class="text-primary fw-bold mb-3"><i class="bi bi-check-circle-fill me-2"></i>Misi</h5>
    <ul class="misi-list" id="misi-list">
      <li><i class="bi bi-people-fill"></i> Meningkatkan akses dan pemerataan layanan pendidikan yang berkeadilan bagi seluruh lapisan masyarakat.</li>
      <li><i class="bi bi-award-fill"></i> Meningkatkan mutu dan relevansi pendidikan melalui penguatan kurikulum dan kompetensi tenaga pendidik.</li>
      <li><i class="bi bi-laptop"></i> Mengembangkan sistem pendidikan berbasis teknologi informasi dan digitalisasi layanan publik.</li>
      <li><i class="bi bi-brush-fill"></i> Melestarikan dan mengembangkan nilai-nilai budaya lokal yang berkarakter dan berdaya saing global.</li>
      <li><i class="bi bi-hand-thumbs-up-fill"></i> Meningkatkan tata kelola pemerintahan yang transparan, akuntabel, dan berorientasi pada pelayanan publik.</li>
    </ul>
  </div>
</section>

<?php include("../include/footer.php"); ?>

<script>
  // ===== Animasi scroll =====
  const contentCard = document.getElementById('content-card');
  const misiItems = document.querySelectorAll('#misi-list li');

  function revealOnScroll() {
    const windowHeight = window.innerHeight;
    const revealTop = contentCard.getBoundingClientRect().top;

    if (revealTop < windowHeight - 100) {
      contentCard.classList.add('visible');
      misiItems.forEach((item, index) => {
        setTimeout(() => item.classList.add('visible'), index * 200);
      });
    }
  }

  window.addEventListener('scroll', revealOnScroll);
  window.addEventListener('load', revealOnScroll);
</script>
