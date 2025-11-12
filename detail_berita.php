<?php
include "include/header.php";
include("include/config.php");

// Cek apakah ada id berita
if(!isset($_GET['id'])){
    header("Location: berita.php");
    exit;
}

$id = intval($_GET['id']);
$query = "SELECT * FROM berita WHERE id = $id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0){
    echo "<p class='text-center mt-5'>Berita tidak ditemukan.</p>";
    exit;
}

$berita = mysqli_fetch_assoc($result);
$kategori = htmlspecialchars($berita['kategori']);
$gambar = htmlspecialchars($berita['gambar']); // path gambar dari DB
?>

<style>
/* ===== DETAIL BERITA FULL SCREEN ===== */
.detail-berita {
    max-width: 1100px;
    margin: 100px auto 80px;
    font-family: 'Poppins', sans-serif;
}

.detail-berita .back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #fff;
    padding: 10px 22px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 500;
    background: #007bff;
    transition: 0.3s;
}
.detail-berita .back-btn:hover {
    transform: translateX(-3px);
    background: #0056b3;
}

.detail-berita h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-top: 20px;
    margin-bottom: 15px;
    text-align: center;
    line-height: 1.3;
}

.detail-berita .category-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 0.85rem;
    color: #fff;
    margin-bottom: 20px;
    text-transform: uppercase;
    font-weight: 600;
}
.badge-TK { background: #007bff; }
.badge-SD { background: #17a2b8; }
.badge-SMP { background: #ffc107; color: #212529; }
.badge-Umum { background: #dc3545; }

.detail-berita img {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
    border-radius: 15px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    margin-bottom: 25px;
}

.detail-berita .date-text {
    text-align: center;
    color: #777;
    font-size: 0.95rem;
    margin-bottom: 30px;
}

.detail-berita p {
    color: #444;
    font-size: 1.1rem;
    line-height: 1.8;
    text-align: justify;
}
</style>

<main class="detail-berita container">
    <a href="berita.php" class="back-btn">&larr; Kembali ke Berita</a>

    <?php if(!empty($kategori)): ?>
        <div class="text-center">
            <span class="category-badge badge-<?= $kategori ?>">
                <?= $kategori ?>
            </span>
        </div>
    <?php endif; ?>

    <h1><?= htmlspecialchars($berita['judul']) ?></h1>

    <?php if(!empty($gambar)): ?>
        <img src="<?= $gambar ?>" alt="<?= htmlspecialchars($berita['judul']) ?>">
    <?php endif; ?>

    <p class="date-text">
        Dipublikasikan pada: <?= date('d M Y', strtotime($berita['tanggal_upload'])) ?>
    </p>

    <p><?= nl2br(htmlspecialchars($berita['deskripsi'])) ?></p>
</main>

<?php include "include/footer.php"; ?>
