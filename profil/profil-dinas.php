<?php include('../include/header.php'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Profil Gedung Dinas Pendidikan | Kota Parepare</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --primary: #0d6efd;
      --muted: #6c757d;
      --card-shadow: 0 8px 24px rgba(13,110,253,0.06);
    }

    body {
      font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: linear-gradient(180deg, #f6f9ff 0%, #fbfdff 100%);
      color: #222;
      overflow-x: hidden;
    }

    /* === HERO PROFIL (lebih keren dan responsif) === */
    .hero-profil {
      position: relative;
      background: url('../img/gedung-dinas.jpg') center/cover no-repeat fixed;
      color: #fff;
      padding: 120px 20px 100px;
      text-align: center;
      text-shadow: 0 6px 18px rgba(0,0,0,0.4);
      overflow: hidden;
    }

    .hero-profil::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(0, 0, 60, 0.55), rgba(0, 50, 120, 0.7));
      z-index: 0;
      animation: gradientMove 8s ease-in-out infinite alternate;
    }

    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      100% { background-position: 100% 50%; }
    }

    .hero-profil .container {
      position: relative;
      z-index: 1;
    }

    .hero-profil h1 {
      font-weight: 700;
      font-size: 2.6rem;
      letter-spacing: 0.5px;
      animation: fadeDown 1.2s ease-in-out;
    }

    .hero-profil p {
      font-size: 1.1rem;
      max-width: 700px;
      margin: 0 auto;
      opacity: 0.9;
      animation: fadeUp 1.4s ease-in-out;
    }

    /* animasi */
    @keyframes fadeDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* kontrol dan layout */
    .controls {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 20px;
    }

    .controls .left { display: flex; gap: 10px; flex-wrap: wrap; flex: 1; }
    .search-input { min-width: 220px; flex: 1; }
    .badge-total {
      background: #e9f2ff;
      color: var(--primary);
      border-radius: 999px;
      padding: .5rem .9rem;
      font-weight: 600;
      box-shadow: var(--card-shadow);
    }

    .denah-wrapper { text-align: center; margin-bottom: 28px; }
    .denah-wrapper img {
      width: 100%;
      max-width: 700px;
      height: auto;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(10,40,100,0.08);
    }

    /* Kartu ruangan */
    .card-ruang {
      border: 0;
      border-radius: 14px;
      overflow: hidden;
      transition: transform .28s ease, box-shadow .28s ease;
      background: linear-gradient(180deg, #fff, #fbfdff);
      box-shadow: 0 8px 18px rgba(20,30,60,0.05);
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .card-ruang:hover {
      transform: translateY(-5px);
      box-shadow: 0 14px 30px rgba(8,40,120,0.08);
    }

    .card-ruang .thumb {
      height: 170px;
      overflow: hidden;
      background: #f4f6f9;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card-ruang .thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .6s ease;
    }

    .card-ruang:hover .thumb img { transform: scale(1.05); }

    .card-ruang .body {
      padding: 16px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      flex: 1;
    }

    .number-badge {
      background: linear-gradient(180deg, #0d6efd, #0b5ed7);
      color: #fff;
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      box-shadow: 0 6px 18px rgba(13,110,253,0.18);
      font-size: .95rem;
    }

    .title {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 600;
      color: var(--primary);
      font-size: 1.05rem;
    }

    .desc {
      font-size: .95rem;
      color: #444;
      line-height: 1.45;
      flex: 1;
    }

    /* Responsif */
    @media(max-width: 992px) {
      .hero-profil { padding: 100px 20px 80px; background-attachment: scroll; }
      .hero-profil h1 { font-size: 2rem; }
      .hero-profil p { font-size: 1rem; }
    }

    @media(max-width: 768px) {
      .controls { flex-direction: column; align-items: stretch; }
      .controls .left { width: 100%; }
      .search-input { min-width: 100%; }
      .denah-wrapper img { max-width: 100%; }
    }

    @media(max-width: 480px) {
      .hero-profil { padding: 80px 15px 60px; }
      .hero-profil h1 { font-size: 1.6rem; }
      .hero-profil p { font-size: .95rem; }
      .card-ruang .thumb { height: 150px; }
    }
  </style>
</head>

<body>
  <!-- HERO SECTION -->
  <section class="hero-profil d-flex align-items-center justify-content-center">
    <div class="container">
      <h1>Profil Gedung Dinas Pendidikan dan Kebudayaan — Kota Parepare</h1>
      <p class="mt-3">Mengenal denah, ruang, dan fasilitas gedung — lengkap dengan foto dan informasi singkat.</p>
    </div>
  </section>

      <div class="col-12 denah-wrapper">
        <h4 class="text-primary fw-bold mb-3">Denah Gedung</h4>
        <img src="../img/denah_cleaned.png" alt="Denah Gedung Dinas Pendidikan" class="img-fluid">
        <p class="text-muted mt-2 mb-0">Klik angka pada denah untuk melihat ruang terkait. (Penomoran sesuai daftar di bawah.)</p>
      </div>

      <div class="col-12">
        <div class="controls">
          <div class="left">
            <input id="searchBox" class="form-control search-input shadow-sm" placeholder="Cari nomor / nama / deskripsi... (mis. '1', 'Aula', 'parkir')">
            <button id="resetBtn" class="btn btn-outline-secondary">Reset</button>
          </div>
          <div class="right">
            <div class="badge-total" id="totalBadge">Total: 28</div>
          </div>
        </div>
      </div>
    </div>

    <section class="mt-3">
      <div class="row g-4" id="ruangGrid">
        <?php
        $ruangan = [
          [1,"Aula","img gedung/aula.jpg","Tempat kegiatan besar, rapat, pelatihan, serta acara resmi dinas. Aula juga disewakan untuk umum, seperti acara festival, seminar, atau kegiatan komunitas."],
          [2,"Unit Pelayanan Terpadu","img gedung/pelayanan 2.jpg","Melayani administrasi umum dan pelayanan publik bidang pendidikan."],
          [3,"Bidang PAUD DIKMAS","img/ruangan3.jpg","Menangani pembinaan dan pengawasan lembaga PAUD dan pendidikan masyarakat."],
          [4,"Bidang DIKDAS","img/ruangan4.jpg","Mengelola pendidikan dasar meliputi SD dan SMP."],
          [5,"Bidang PMGTK","img gedung/pmgtk.jpg","Mengembangkan kompetensi guru dan tenaga kependidikan."],
          [6,"Masjid Mahabbatul Ilmi","img gedung/masjid.jpg","Tempat ibadah bagi seluruh pegawai dan tamu dinas."],
          [7,"Pengawas TK","img/ruangan7.jpg","Koordinasi dan pembinaan pengawas pendidikan taman kanak-kanak."],
          [8,"Pengawas SD & SMP","img/ruangan8.jpg","Tempat kerja pengawas sekolah jenjang SD dan SMP."],
          [9,"Penilik","img/ruangan9.jpg","Membina lembaga non-formal di bawah bidang PAUD dan Dikmas."],
          [10,"Koperasi Handayani","img/ruangan10.jpg","Fasilitas kesejahteraan pegawai dinas."],
          [11,"Taman Kebudayaan","img/ruangan11.jpg","Ruang terbuka untuk kegiatan dan pementasan seni daerah."],
          [12,"Toilet","img/ruangan12.jpg","Fasilitas umum bagi pegawai dan tamu."],
          [13,"Bidang Kebudayaan","img/ruangan13.jpg","Mengelola program pelestarian dan promosi budaya daerah."],
          [14,"Sekretaris Dinas","img/ruangan14.jpg","Koordinasi administrasi antar bidang dan perencanaan program kerja."],
          [15,"Kepegawaian","img/ruangan15.jpg","Mengelola data dan administrasi kepegawaian dinas."],
          [16,"Gudang","img/ruangan16.jpg","Penyimpanan arsip, peralatan, dan logistik kantor."],
          [17,"Perencanaan & Pelaporan","img/ruangan17.jpg","Menyusun rencana kegiatan dan laporan kinerja dinas."],
          [18,"Kepala Dinas","img/ruangan kadis.jpg","Tempat pimpinan mengkoordinasikan seluruh kegiatan dinas."],
          [19,"Parkir Motor","img gedung/parkiran.jpg","Area parkir kendaraan roda dua."],
          [20,"Gerbang Keluar","img gedung/keluar.jpg","Akses keluar kendaraan dan tamu."],
          [21,"Gerbang Masuk","img gedung/gerbang masuk.jpg","Pintu utama menuju area kantor."],
          [22,"Tiang Bendera","img/ruangan22.jpg","Area upacara dan penghormatan bendera."],
          [23,"Gazebo Tunggu 1","img/ruangan23.jpg","Tempat tunggu tamu di area luar."],
          [24,"Gazebo Tunggu 2","img/ruangan24.jpg","Tempat tunggu pegawai atau tamu."],
          [25,"Titik Kumpul Evakuasi","img/ruangan25.jpg","Tempat berkumpul saat keadaan darurat."],
          [26,"Taman Pengawas","img/ruangan26.jpg","Area hijau di sekitar ruang pengawas."],
          [27,"Parkir Pimpinan","img gedung/parkiran kadis dan sekre.jpg","Area parkir khusus kepala dinas dan pejabat."],
          [28,"Gerbang Utama","img/grbang.jpg","Pintu utama menuju kompleks dinas."],
        ];

        foreach($ruangan as $r){
          [$no,$nama,$img,$desc]=$r;
          $imgPath="../$img";
          echo "
          <div class='col-12 col-sm-6 col-lg-4 ruangan-card' data-no='$no' data-nama='".strtolower($nama)."' data-desc='".strtolower($desc)."'>
            <div class='card-ruang'>
              <div class='thumb'>
                <img src='$imgPath' alt='Foto $nama' onerror=\"this.onerror=null;this.src='../img/placeholder-ruang.jpg';\" />
              </div>
              <div class='body'>
                <div class='title'><span class='number-badge'>$no</span> $nama</div>
                <p class='desc'>$desc</p>
              </div>
            </div>
          </div>";
        }
        ?>
      </div>
    </section>
  </main>

  <script>
    const searchBox = document.getElementById('searchBox');
    const resetBtn = document.getElementById('resetBtn');
    const cards = [...document.querySelectorAll('.ruangan-card')];
    const totalBadge = document.getElementById('totalBadge');

    function normalize(s){ return (s||'').toString().toLowerCase().trim(); }
    function applyFilter(){
      const q = normalize(searchBox.value);
      let visible = 0;
      cards.forEach(c=>{
        const no = c.dataset.no||'';
        const nama = normalize(c.dataset.nama);
        const desc = normalize(c.dataset.desc);
        const match = q===''||no.includes(q)||nama.includes(q)||desc.includes(q);
        c.style.display = match ? '' : 'none';
        if(match) visible++;
      });
      totalBadge.textContent = `Total: ${visible}`;
    }
    searchBox.addEventListener('input',applyFilter);
    resetBtn.addEventListener('click',()=>{searchBox.value='';applyFilter();});
    document.addEventListener('DOMContentLoaded',applyFilter);
  </script>
</body>
</html>

<?php include('../include/footer.php'); ?>
