<?php
include "include/admin_header.php";
include("../include/config.php");

// ================= PROSES SIMPAN / UPDATE =================
if(isset($_POST['submit'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $kategori = $_POST['kategori'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tanggal_upload = date('Y-m-d');

    // Upload gambar
    $gambar = "";
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error']==0){
        $filename = time() . "_" . $_FILES['gambar']['name'];
        $target = "../img/" . $filename;
        if(move_uploaded_file($_FILES['gambar']['tmp_name'], $target)){
            $gambar = "img/" . $filename;
        }
    }

    // Jika ada id → update, jika tidak → insert
    if(!empty($_POST['id'])){
        $id = $_POST['id'];
        $query = "UPDATE berita SET judul='$judul', kategori='$kategori', deskripsi='$deskripsi' ".($gambar!=""?", gambar='$gambar'":"")." WHERE id=$id";
    } else {
        $query = "INSERT INTO berita (judul,kategori,deskripsi,gambar,tanggal_upload) VALUES ('$judul','$kategori','$deskripsi','$gambar','$tanggal_upload')";
    }

    mysqli_query($conn, $query);
    header("Location: admin_berita.php");
    exit;
}

// ================= PROSES HAPUS =================
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM berita WHERE id=$id");
    header("Location: admin_berita.php");
    exit;
}

// Ambil data berita untuk ditampilkan di tabel
$berita_list = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal_upload DESC");

// Ambil data berita jika edit
$edit_berita = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM berita WHERE id=$id");
    $edit_berita = mysqli_fetch_assoc($res);
}
?>

<style>
body { 
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #edf2fb, #f8f9ff);
}

/* ====== WRAPPER UTAMA ====== */
.container-berita {
    margin-top: 15px;
    background: #fff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    max-width: 1100px;
}

/* ====== HEADING ====== */
.page-title {
    text-align: center;
    font-size: 2rem;
    font-weight: 700;
    color: #2b3d8f;
    position: relative;
    margin-bottom: 10px;
}

.page-title::after {
    content: "";
    display: block;
    width: 80px;
    height: 4px;
    background: #2b3d8f;
    margin: 10px auto 0;
    border-radius: 2px;
}

.page-desc {
    text-align: center;
    color: #555;
    font-size: 15.5px;
    max-width: 750px;
    margin: 0 auto 35px;
}

/* ====== FORM BERITA ====== */
form {
    background: #f9fbff;
    border: 1px solid #e2e6f0;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.04);
    transition: 0.3s ease;
}
form:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.07);
}

form label {
    font-weight: 600;
    color: #2b3d8f;
}

form .form-control {
    border-radius: 10px;
    border: 1px solid #ccd4ee;
}

form .btn {
    border-radius: 10px;
    font-weight: 500;
    padding: 8px 20px;
}

/* ====== TABEL BERITA ====== */
.table-container {
    background: #f9fbff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.04);
}

.table {
    border-radius: 10px;
    overflow: hidden;
}

.table thead {
    background: #2b3d8f;
    color: white;
}

.table tbody tr:hover {
    background-color: #f1f4ff;
    transition: 0.3s;
}

.btn-warning {
    background-color: #ffc107;
    border: none;
}

.btn-danger {
    background-color: #e63946;
    border: none;
}

.btn-success {
    background-color: #3cb371;
    border: none;
}

.btn:hover {
    opacity: 0.9;
}
</style>

<main class="container container-berita">
    <h2 class="page-title">Manajemen Berita</h2>

    <!-- FORM TAMBAH / EDIT -->
    <form method="POST" enctype="multipart/form-data" class="mb-5">
        <input type="hidden" name="id" value="<?= $edit_berita['id'] ?? '' ?>">

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="<?= $edit_berita['judul'] ?? '' ?>" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <?php foreach(['TK','SD','SMP','Umum'] as $kat): ?>
                    <option value="<?= $kat ?>" <?= ($edit_berita && $edit_berita['kategori']==$kat)?'selected':'' ?>><?= $kat ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="5" required><?= $edit_berita['deskripsi'] ?? '' ?></textarea>
        </div>

        <div class="mb-3">
            <label>Gambar (opsional)</label>
            <input type="file" name="gambar" class="form-control">
            <?php if($edit_berita && $edit_berita['gambar']): ?>
                <p class="mt-2">Gambar saat ini:<br><img src="../<?= $edit_berita['gambar'] ?>" width="120" class="rounded"></p>
            <?php endif; ?>
        </div>

        <button type="submit" name="submit" class="btn btn-success"><?= $edit_berita ? 'Update' : 'Tambah' ?> Berita</button>
        <?php if($edit_berita): ?>
            <a href="admin_berita.php" class="btn btn-secondary ms-2">Batal</a>
        <?php endif; ?>
    </form>

    <!-- DAFTAR BERITA -->
    <div class="table-container">
        <h4 class="text-primary fw-semibold mb-3">Daftar Berita</h4>
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr class="text-center">
                    <th>Thumbnail</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal Upload</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($berita_list)): ?>
                    <tr>
                        <td class="text-center">
                            <?php if($row['gambar']): ?>
                                <img src="../<?= $row['gambar'] ?>" width="100" class="rounded">
                            <?php else: ?>
                                <span class="text-muted">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><?= $row['kategori'] ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal_upload'])) ?></td>
                        <td class="text-center">
                            <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus berita ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include "include/admin_footer.php"; ?>
