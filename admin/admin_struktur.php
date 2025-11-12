<?php 
include 'include/admin_header.php'; 
include '../include/config.php'; 
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.struktur-wrapper {
  background: linear-gradient(#f8faff, #eef3ff);
  padding: 60px 20px;
}
.struktur-wrapper h2 {
  font-weight: 700;
  color: #002b5b;
  margin-bottom: 50px;
  text-transform: uppercase;
  text-align: center;
}
.level {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 30px;
  margin-bottom: 40px;
}
.box {
  background: white;
  border-radius: 15px;
  padding: 15px;
  text-align: center;
  width: 220px;
  transition: 0.3s;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}
.box img {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 50%;
  margin-bottom: 10px;
}
.box h5 {
  color: #002b5b;
  font-weight: 600;
  margin-bottom: 5px;
}
.box p {
  font-size: 0.9rem;
  color: #444;
  margin: 0;
}
.edit-btn {
  background: #0d6efd;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 5px 10px;
  font-size: 0.85rem;
  margin-top: 8px;
  cursor: pointer;
}
.edit-btn:hover { background: #084298; }

.file-upload-form {
  background: #fff;
  padding: 15px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.modal-header {
  background: #002b5b;
  color: white;
}
</style>

<section class="struktur-wrapper">
  <div class="container text-center">
    <h2>ADMINISTRASI STRUKTUR ORGANISASI<br>DINAS PENDIDIKAN DAN KEBUDAYAAN</h2>

    <!-- 🔧 UPLOAD FILE EXCEL -->
    <div class="file-upload-form mb-5 text-start">
      <h5>📂 Ganti File Struktur Excel</h5>
      <form action="update_excel.php" method="post" enctype="multipart/form-data">
        <input type="file" name="excel_file" accept=".xlsx" class="form-control mb-2" required>
        <button type="submit" class="btn btn-success">Upload File</button>
      </form>

      <?php
      $file_path = '../file/STRUKTUR_2024.xlsx';
      if (file_exists($file_path)) {
          // Ambil tanggal terakhir file diubah
          $lastModified = filemtime($file_path);
          $formattedDate = date("d M Y H:i:s", $lastModified);
          echo "<p class='small text-success mt-2'>📅 Terakhir diperbarui: $formattedDate</p>";
      } else {
          echo "<p class='small text-danger mt-2'>⚠️ File belum tersedia.</p>";
      }
      ?>
    </div>

    <!-- 🔧 STRUKTUR ORGANISASI -->
    <?php
    $query = mysqli_query($conn, "SELECT * FROM struktur_organisasi ORDER BY level, id ASC");
    $currentLevel = 0;

    while ($row = mysqli_fetch_assoc($query)) {
        if ($row['level'] != $currentLevel) {
            if ($currentLevel != 0) echo "</div>"; // tutup level sebelumnya
            echo "<div class='level level-{$row['level']}'>";
            $currentLevel = $row['level'];
        }

        $foto = !empty($row['foto']) ? "../{$row['foto']}" : "../img/no-photo.png";
        $jabatan = htmlspecialchars($row['jabatan']);
        $nama = htmlspecialchars($row['nama']);
        $nonEditable = in_array($jabatan, ['Kelompok Jabatan Fungsional', 'UPTD Pendidikan Formal']);

        echo "<div class='box'>";
        echo "<img src='$foto' alt='$jabatan'>";
        echo "<h5>$jabatan</h5>";
        echo "<p>$nama</p>";

        if (!$nonEditable) {
          echo "<button class='edit-btn' data-id='{$row['id']}' data-nama='$nama' data-bs-toggle='modal' data-bs-target='#editModal'>Edit</button>";
        }

        echo "</div>";
    }
    echo "</div>"; // tutup level terakhir
    ?>
  </div>
</section>

<!-- MODAL EDIT -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="update_struktur.php" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Data Struktur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-start">
        <input type="hidden" name="id" id="edit-id">
        <div class="mb-3">
          <label for="edit-nama" class="form-label">Nama</label>
          <input type="text" name="nama" id="edit-nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="edit-foto" class="form-label">Foto (opsional)</label>
          <input type="file" name="foto" id="edit-foto" class="form-control" accept="image/*">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const editModal = document.getElementById('editModal');
editModal.addEventListener('show.bs.modal', e => {
  const button = e.relatedTarget;
  document.getElementById('edit-id').value = button.getAttribute('data-id');
  document.getElementById('edit-nama').value = button.getAttribute('data-nama');
});
</script>

<?php include '../include/footer.php'; ?>
