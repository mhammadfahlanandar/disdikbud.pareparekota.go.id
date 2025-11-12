<?php
include('include/header.php'); // pastikan header sudah memuat navbar
?>

<link rel="stylesheet" href="../css/sop.css">

<!-- ======= HERO / JUDUL HALAMAN ======= -->
<section class="hero-sop d-flex align-items-center justify-content-center text-center text-white">
  <div class="container">
    <h1 class="fw-bold">Standar Operasional Prosedur (SOP)</h1>
    <p class="lead mt-3">Pedoman pelaksanaan layanan administrasi Dinas Pendidikan dan Kebudayaan Kota Parepare</p>
  </div>
</section>

<!-- ======= DAFTAR SOP ======= -->
<main class="container my-5">
  <h2 class="text-center text-primary fw-bold mb-4">📘 Daftar SOP Layanan Administrasi</h2>
  <p class="text-center text-muted mb-4">
    Berikut ini adalah daftar Standar Operasional Prosedur (SOP) yang berlaku di lingkungan Dinas Pendidikan dan Kebudayaan Kota Parepare.
  </p>

  <!-- 🔍 Filter Pencarian -->
  <div class="mb-5 text-center">
    <div class="d-flex justify-content-center gap-2 flex-wrap">
      <input type="text" id="searchInput" class="form-control w-50 shadow-sm"
        placeholder="🔍 Cari SOP berdasarkan nama..." onkeyup="filterSOP()">
      <button class="btn btn-outline-secondary" onclick="resetFilter()">Reset</button>
    </div>
  </div>

  <!-- ====== GRID 2 KOLOM ====== -->
  <div class="sop-grid" id="sopList">
    <?php
    $daftar_sop = [
      ["SOP PENERBITAN IZIN OPERASIONAL SATUAN PENDIDIKAN ANAK USIA DINI (PAUD)", "SOP PENERBITAN IZIN OPERASIONAL SATUAN PENDIDIKAN ANAK USIA DINI (PAUD).pdf", "Panduan penerbitan izin operasional PAUD di Kota Parepare."],
      ["SOP PENERBITAN IZIN OPERASIONAL SATUAN PENDIDIKAN NON FORMAL", "SOP PENERBITAN IZIN OPERASIONAL SATUAN PENDIDIKAN NON FORMAL PUSAT KEGIATAN BELAJAR MASYARAKAT (PKBM).pdf", "Langkah-langkah penerbitan izin satuan pendidikan non formal."],
      ["SOP PELAYANAN MUTASI SISWA", "SOP PELAYANAN MUTASI SISWA.pdf", "Proses pelayanan mutasi siswa antar sekolah."],
      ["SOP PELAYANAN USULAN IZIN BELAJAR DAN TUGAS BELAJAR", "SOP PELAYANAN USULAN IZIN BELAJAR DAN TUGAS BELAJAR.pdf", "Prosedur pengajuan izin dan tugas belajar bagi ASN."],
      ["SOP PENYELENGGARA BIMTEK PENDIDIK PAUD, SD DAN SMP", "SOP PENYELENGGARAAN BIMTEK PENDIDIK PAUD, SD dan SMP.pdf", "Alur pelaksanaan bimbingan teknis untuk tenaga pendidik."],
      ["SOP PELAYANAN TAMU", "SOP PELAYANAN TAMU.pdf", "Prosedur penerimaan dan penanganan tamu di lingkungan dinas."],
      ["SOP PELAYANAN PENERBITAN SURAT KEPUTUSAN KENAIKAN GAJI BERKALA", "SOP PELAYANAN PENERBITAN SURAT KEPUTUSAN KENAIKAN GAJI BERKALA.pdf", "Panduan penerbitan SK kenaikan gaji berkala pegawai."],
      ["SOP PENGUSULAN SK PENERIMA INSENTIF GURU PAUD", "SOP PENGUSULAN SK PENERIMA INSENTIF GURU PAUD.pdf", "Prosedur pengusulan dan penetapan penerima insentif guru PAUD."],
      ["SOP PELAYANAN PENGAJUAN NOMOR POKOK SATUAN PENDIDIKAN NASIONAL (NPSN)", "SOP PELAYANAN PENGAJUAN NOMOR POKOK SATUAN PENDIDIKAN NASIONAL (NPSN).pdf", "Alur pengajuan dan penerbitan NPSN bagi sekolah."],
      ["SOP PELAYANAN IJAZAH (TANDA TANGAN KEPALA DINAS)", "SOP PELAYANAN LEGALISIR IJAZAH (TANDA TANGAN KEPALA DINAS).pdf", "Proses pengesahan ijazah oleh Kepala Dinas."],
      ["SOP HUKUMAN DISIPLIN PNS", "SOP HUKUMAN DISIPLIN PNS .pdf", "Langkah penanganan pelanggaran disiplin oleh ASN."],
      ["SOP PENANGANAN SURAT MASUK", "SOP_PENANGANAN_SURAT_MASUK.pdf", "Tata cara penerimaan, pencatatan, dan distribusi surat masuk."],
      ["SOP PENYELENGGARA PPG", "SOP PENYELENGGARAAN PPG.pdf", "Prosedur penyelenggaraan Pendidikan Profesi Guru (PPG)."],
      ["SOP SURAT KETERANGAN TERDAFTAR (SKT) KOMUNITAS BUDAYA", "SOP SURAT KETERANGAN TERDAFTAR (SKT) KOMUNITAS BUDAYA.pdf", "Alur penerbitan SKT untuk komunitas budaya di Parepare."],
      ["SOP PELAKSANAAN UPDATING DATA DALAM PROFIL PENDIDIKAN", "PELAKSANAAN UPDATING DATA DALAM PROFIL PENDIDIKAN.pdf", "Langkah pembaruan data dalam sistem profil pendidikan."],
      ["SOP PENANGANAN SURAT KELUAR", "SOP PENANGANAN SURAT KELUAR.pdf", "Panduan penyusunan dan pengiriman surat keluar dinas."],
      ["SOP PELAYANAN DANA BOS", "SOP PELAYANAN DANA BOS.pdf", "Proses pengelolaan dan pencairan Dana BOS sekolah."],
      ["SOP PELAYANAN PENERBITAN SURAT CUTI PEGAWAI NEGERI SIPIL", "SOP PELAYANAN PENERBITAN SURAT CUTI PEGAWAI NEGERI SIPIL.pdf", "Prosedur pengajuan dan penerbitan surat cuti ASN."],
      ["SOP ALUR PENDAFTARAN CAGAR BUDAYA", "SOP ALUR PENDAFTARAN CAGAR BUDAYA.pdf", "Tahapan pendaftaran dan penetapan objek cagar budaya."],
      ["SOP PELAYANAN MUTASI PINDAH ANTAR SEKOLAH ATAS PERMINTAAN SENDIRI", "SOP PELAYANAN MUTASI PINDAH ANTAR SEKOLAH ATAS PERMINTAAN SENDIRI.pdf", "Proses mutasi siswa antar sekolah berdasarkan permintaan pribadi."],
      ["SOP PENERBITAN IZIN OPERASIONAL LEMBAGA KURSUS DAN PELATIHAN", "SOP PENERBITAN IZIN OPERASIONAL LEMBAGA KURSUS DAN PELATIHAN.pdf", "Langkah-langkah penerbitan izin operasional lembaga kursus dan pelatihan."],
    ];

    $i = 1;
    foreach ($daftar_sop as $sop) {
      echo "
      <div class='sop-item'>
        <div class='card sop-card shadow-sm border-0'>
          <div class='card-body'>
            <h5 class='fw-bold text-primary mb-2'>
              <i class=\"bi bi-file-earmark-text\"></i> {$i}. {$sop[0]}
            </h5>
            <p class='text-muted small mb-3'>{$sop[2]}</p>
            <div class='pdf-container mb-3'>
              <iframe src='file_sop/{$sop[1]}#toolbar=0&navpanes=0&scrollbar=0&view=FitH' title='SOP {$sop[0]}'></iframe>
            </div>
            <div class='text-center'>
              <a href='file_sop/{$sop[1]}' download class='btn btn-sm btn-primary'>
                <i class=\"bi bi-download\"></i> Unduh PDF
              </a>
            </div>
          </div>
        </div>
      </div>";
      $i++;
    }
    ?>
  </div>
</main>

<!-- ===== FOOTER ===== -->
<?php include('include/footer.php'); ?>

<script>
// === FILTER SOP ===
function filterSOP() {
  const input = document.getElementById('searchInput').value.toLowerCase();
  const items = document.querySelectorAll('.sop-item');
  items.forEach(item => {
    const text = item.textContent.toLowerCase();
    item.style.display = text.includes(input) ? '' : 'none';
  });
}

function resetFilter() {
  document.getElementById('searchInput').value = '';
  filterSOP();
}
</script>

<style>
/* ===== HERO ===== */
.hero-sop {
  background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
              url('../img/bg-sop.jpg') center/cover;
  padding: 100px 20px;
}

/* ===== GRID 2 KOLOM ===== */
.sop-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 30px;
}

/* ===== KARTU SOP ===== */
.sop-card {
  border-radius: 15px;
  overflow: hidden;
  transition: all 0.3s ease;
  height: 100%;
}
.sop-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* ===== PDF VIEWER ===== */
.pdf-container {
  width: 100%;
  height: 450px;
  border-radius: 10px;
  overflow: hidden;
  background: #fafafa;
}
.pdf-container iframe {
  width: 100%;
  height: 100%;
  border: none;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 992px) {
  .sop-grid {
    grid-template-columns: 1fr;
  }
  .pdf-container {
    height: 380px;
  }
}
</style>
