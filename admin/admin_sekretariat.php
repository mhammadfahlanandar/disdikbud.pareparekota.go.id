<?php 
include("include/admin_header.php"); 
include("../include/config.php");

// ================== PROSES TAMBAH / UPDATE ==================
if (isset($_POST['simpan'])) {
    $id = $_POST['id'] ?? '';
    $nama_berkas = mysqli_real_escape_string($conn, $_POST['nama_berkas']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $tanggal = date('Y-m-d');

    // ======= PROSES UPLOAD FILE =======
    if (!empty($_FILES['file']['name'])) {
        $fileTmp = $_FILES['file']['tmp_name'];
        $fileName = basename($_FILES['file']['name']);
        $fileName = trim($fileName);
        $fileName = str_replace(' ', '_', $fileName);
        $fileName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $fileName);
        $targetPath = "berkas/" . $fileName;
        if (!move_uploaded_file($fileTmp, $targetPath)) {
            $targetPath = $_POST['file_lama'] ?? '';
        }
    } else {
        $targetPath = $_POST['file_lama'] ?? '';
    }

    if ($id) {
        $query = "UPDATE sekretariat SET nama_berkas='$nama_berkas', kategori='$kategori', file_path='$targetPath' WHERE id=$id";
        mysqli_query($conn, $query);
    } else {
        $query = "INSERT INTO sekretariat (nama_berkas, kategori, file_path, tanggal_upload) 
                  VALUES ('$nama_berkas','$kategori','$targetPath','$tanggal')";
        mysqli_query($conn, $query);
    }

    header("Location: admin_sekretariat.php");
    exit;
}

// ================== PROSES HAPUS ==================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $getFile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT file_path FROM sekretariat WHERE id=$id"));
    $fileToDelete = 'admin/' . $getFile['file_path'];
    if (file_exists($fileToDelete)) unlink($fileToDelete);
    mysqli_query($conn, "DELETE FROM sekretariat WHERE id=$id");
    header("Location: admin_sekretariat.php");
    exit;
}

// ================== TAMPILKAN DATA ==================
$data = mysqli_query($conn, "SELECT * FROM sekretariat ORDER BY id DESC");
?>

<!-- ===== CSS MODERN ===== -->
<style>
body { 
    background: #f5f7fa; 
    font-family: 'Poppins', sans-serif;
    margin: 0;
}

/* Wrapper utama */
.container {
    margin-top: 15px; 
    margin-bottom: 50px;
}

/* Card form & daftar berkas */
.card {
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    padding: 25px;
    background: #fff;
    transition: 0.3s;
}
.card:hover { box-shadow: 0 6px 25px rgba(0,0,0,0.12); }

/* Heading */
h2, h4 {
    font-weight: 700;
    color: #2b3d8f;
    margin-bottom: 20px;
    text-align: center;
}

/* Form input */
form .form-control {
    border-radius: 10px;
    border: 1px solid #ccd4ee;
    transition: 0.3s;
}
form .form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0,123,255,0.3);
}

/* Tombol */
.btn {
    border-radius: 10px;
    font-weight: 500;
    transition: 0.3s;
}
.btn:hover { opacity: 0.9; }

/* Tabel modern */
.table-responsive {
    margin-top: 25px;
}
.table {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
.table thead {
    background: linear-gradient(90deg, #2b3d8f, #007bff);
    color: #fff;
}
.table tbody tr:hover {
    background: #f1f4ff;
    transition: 0.3s;
}

/* PDF Viewer */
#pdfViewer {
    width: 100%;
    height: 600px;
    border: 2px solid #007bff;
    border-radius: 12px;
    margin-top: 20px;
    display: none;
}

/* Responsive */
@media(max-width:768px){
    .row > .col-md-4, .row > .col-md-3, .row > .col-md-2 { margin-bottom: 15px; }
    #pdfViewer { height: 400px; }
}
</style>

<main class="container">
  <section id="sekretariat">
    <h2>Sekretariat Dinas Pendidikan & Kebudayaan</h2>

    <!-- Form Tambah/Edit -->
    <div class="card mb-4 shadow-sm">
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="id">
        <input type="hidden" name="file_lama" id="file_lama">

        <div class="row">
          <div class="col-md-4">
            <label>Nama Berkas</label>
            <input type="text" class="form-control" name="nama_berkas" id="nama_berkas" required>
          </div>
          <div class="col-md-3">
            <label>Kategori</label>
            <input type="text" class="form-control" name="kategori" id="kategori">
          </div>
          <div class="col-md-3">
            <label>File (PDF)</label>
            <input type="file" class="form-control" name="file" accept=".pdf">
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="simpan" class="btn btn-primary w-100"><i class="bi bi-save"></i> Simpan</button>
          </div>
        </div>
      </form>
    </div>

    <!-- Daftar Berkas -->
    <h4 class="fw-bold text-primary mb-3"><i class="bi bi-folder2-open"></i> Daftar Berkas Resmi</h4>
    <div class="table-responsive">
      <table class="table table-striped align-middle shadow-sm">
        <thead>
          <tr>
            <th>#</th><th>Nama Berkas</th><th>Kategori</th><th>Tanggal Upload</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_berkas']) ?></td>
            <td><?= htmlspecialchars($row['kategori']) ?></td>
            <td><?= $row['tanggal_upload'] ?></td>
            <td>
              <button class="btn btn-sm btn-outline-success" 
                      onclick="editData(<?= $row['id'] ?>,'<?= htmlspecialchars($row['nama_berkas']) ?>','<?= htmlspecialchars($row['kategori']) ?>','<?= htmlspecialchars($row['file_path']) ?>')">
                <i class="bi bi-pencil"></i> Edit
              </button>
              <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus berkas ini?')">
                <i class="bi bi-trash"></i> Hapus
              </a>
              <button class="btn btn-sm btn-outline-primary" onclick="showPDF('admin/<?= $row['file_path'] ?>','<?= htmlspecialchars($row['nama_berkas']) ?>')">
                <i class="bi bi-eye"></i> Lihat
              </button>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <!-- Pratinjau PDF -->
    <h5 id="pdfTitle" class="text-center mt-4"></h5>
    <iframe id="pdfViewer"></iframe>
  </section>
</main>

<script>
function showPDF(filePath, title) {
  const viewer = document.getElementById('pdfViewer');
  const titleEl = document.getElementById('pdfTitle');
  viewer.src = filePath;
  viewer.style.display = 'block';
  titleEl.textContent = title;
  viewer.scrollIntoView({ behavior: 'smooth' });
}

function editData(id, nama, kategori, file) {
  document.getElementById('id').value = id;
  document.getElementById('nama_berkas').value = nama;
  document.getElementById('kategori').value = kategori;
  document.getElementById('file_lama').value = file;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?php include("include/admin_footer.php"); ?>
