<?php 
include("include/header.php");
include("include/config.php"); // pastikan config.php sesuai struktur
?>

<style>
  body {
    background-color: #f8faff;
    font-family: 'Poppins', sans-serif;
  }
  h2, h4 { font-weight: 700; }
  .table { border-radius: 8px; overflow: hidden; }
  .table-striped > tbody > tr:nth-of-type(odd) { background-color: #f2f7ff; }
  .table-striped > tbody > tr:hover { background-color: #e8f1ff; cursor: pointer; }
  #pdfViewer {
    width: 100%; height: 600px; border: 2px solid #007bff;
    border-radius: 10px; margin-top: 25px; display: none;
  }
  #pdfTitle { font-weight: 600; color: #0056b3; margin-top: 10px; }
</style>

<main class="container mt-5 mb-5">
  <h2 class="text-center text-primary mb-4 fw-bold">Sekretariat Dinas Pendidikan dan Kebudayaan</h2>
  <p class="text-center text-muted mb-5">
    Halaman ini menampilkan berkas resmi Dinas Pendidikan dan Kebudayaan Kota Parepare lengkap dengan pratinjau dokumen.
  </p>

  <div class="card shadow-sm mb-5">
    <div class="card-body">
      <h5 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle"></i> Tentang Sekretariat</h5>
      <p>Sekretariat bertugas dalam pengelolaan administrasi, surat-menyurat, dokumentasi, serta pelayanan publik.</p>
      <p>Semua berkas dapat diunduh atau dibaca langsung melalui fitur pratinjau di bawah tabel.</p>
    </div>
  </div>

  <section id="daftar-berkas">
    <h4 class="fw-bold text-primary mb-4"><i class="bi bi-folder2-open"></i> Daftar Berkas Resmi</h4>

    <div class="table-responsive">
      <table class="table table-striped align-middle shadow-sm">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Nama Berkas</th>
            <th>Kategori</th>
            <th>Tanggal Upload</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = mysqli_query($conn, "SELECT * FROM sekretariat ORDER BY id DESC");
          $no = 1;
          if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {

              // bersihkan path file agar aman
              $file_path = trim($row['file_path']); 
              $file_path = str_replace(' ', '_', $file_path); 
          ?>
              <tr onclick="showPDF('admin/<?= $file_path ?>', '<?= htmlspecialchars($row['nama_berkas']) ?>')">
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_berkas']) ?></td>
                <td><?= htmlspecialchars($row['kategori']) ?></td>
                <td><?= $row['tanggal_upload'] ?></td>
                <td>
                  <button class="btn btn-sm btn-outline-primary" onclick="event.stopPropagation(); showPDF('admin/<?= $file_path ?>', '<?= htmlspecialchars($row['nama_berkas']) ?>')">
                    <i class="bi bi-eye"></i> Baca
                  </button>
                  <a href="admin/<?= $file_path ?>" class="btn btn-sm btn-success" download>
                    <i class="bi bi-download"></i> Unduh
                  </a>
                </td>
              </tr>
          <?php
            }
          } else {
            echo '<tr><td colspan="5" class="text-center text-muted">Belum ada berkas diunggah.</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>

    <div id="pdfContainer" class="fade-in">
      <h5 id="pdfTitle" class="text-center"></h5>
      <iframe id="pdfViewer" src="" title="Pratinjau Dokumen"></iframe>
    </div>
  </section>
</main>

<script>
function showPDF(filePath, title) {
  const viewer = document.getElementById('pdfViewer');
  const titleEl = document.getElementById('pdfTitle');
  const container = document.getElementById('pdfContainer');
  viewer.src = filePath;
  viewer.style.display = 'block';
  titleEl.textContent = title;
  container.scrollIntoView({ behavior: 'smooth' });
}
</script>

<?php include("include/footer.php"); ?>
