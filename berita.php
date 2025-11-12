<?php
include "include/header.php";
include("include/config.php");

$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : "Semua";

$query = "SELECT * FROM berita ORDER BY tanggal_upload DESC";
$result = mysqli_query($conn, $query);

$berita_list = [];
while($row = mysqli_fetch_assoc($result)){
    if($filter_kategori != "Semua" && $row['kategori'] != $filter_kategori){
        continue;
    }
    $berita_list[] = $row;
}
?>

<style>
/* ===== HALAMAN BERITA LIST ===== */
.page-container {
    background: #f5f7fa;
    padding: 60px 20px;
}
.container-inner { 
    max-width: 900px; 
    margin: 0 auto; 
}

/* Tombol kembali */
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 20px;
    border-radius: 50px;
    background: #007bff;
    color: #fff;
    font-weight: 500;
    text-decoration: none;
    margin-bottom: 25px;
    transition: 0.3s;
}
.back-btn:hover {
    background: #ff6600;
    transform: translateX(-3px);
}

/* ===== NEWS HEADER CONTAINER ===== */
.news-header-container {
    background: #fff;
    padding: 30px 25px;
    border-radius: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    margin-bottom: 40px;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}
.news-header-container:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}
.news-header-container h1 {
    margin-bottom: 15px;
    color: #0056b3;
    font-weight: 700;
    font-size: 2.2rem;
}
.news-header-container .page-description {
    margin-bottom: 0;
    color: #555;
    font-size: 1rem;
    line-height: 1.6;
}

/* Filter */
.filter-section { text-align: center; margin-bottom: 30px; }
.filter-dropdown {
    padding: 10px 15px;
    border-radius: 50px;
    border: 1px solid #007bff;
    font-size: 1rem;
    color: #0056b3;
    cursor: pointer;
}
.filter-dropdown:hover, .filter-dropdown:focus { border-color: #ff6600; outline: none; }

/* List berita */
.news-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.news-item {
    display: flex;
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
    text-decoration: none;
    color: inherit;
}
.news-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 28px rgba(0,0,0,0.15);
}

.news-item img {
    width: 200px;
    height: 130px;
    object-fit: cover;
    transition: transform 0.3s;
}
.news-item:hover img {
    transform: scale(1.05);
}

.news-content {
    padding: 15px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.news-content h5 {
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0 0 8px 0;
    color: #0056b3;
}

.news-content p {
    font-size: 0.9rem;
    color: #555;
    margin: 0 0 4px 0;
}

.news-meta {
    font-size: 0.8rem;
    color: #777;
}

/* Responsive */
@media (max-width: 768px){
    .news-item { flex-direction: column; }
    .news-item img { width: 100%; height: auto; }
}
</style>

<main class="page-container">
    <div class="container-inner">

        <!-- Tombol kembali -->
        <a href="index.php" class="back-btn">&larr; Kembali</a>

        <!-- CONTAINER JUDUL & DESKRIPSI -->
        <div class="news-header-container">
            <h1>Berita Terbaru</h1>
            <p class="page-description">
                Berikut adalah kumpulan berita terbaru dari Dinas Pendidikan dan Kebudayaan Kota Parepare. 
                Pilih kategori di bawah untuk menampilkan berita sesuai kebutuhan Anda.
            </p>
        </div>

        <!-- FILTER DROPDOWN -->
        <div class="filter-section">
            <form method="GET">
                <select name="kategori" class="filter-dropdown" onchange="this.form.submit()">
                    <?php
                    $kategori_list = ["Semua", "TK", "SD", "SMP", "Umum"];
                    foreach($kategori_list as $k){
                        $selected = ($filter_kategori == $k) ? "selected" : "";
                        echo "<option value='$k' $selected>$k</option>";
                    }
                    ?>
                </select>
            </form>
        </div>

        <!-- LIST BERITA -->
        <div class="news-list">
            <?php if(count($berita_list) > 0): ?>
                <?php foreach($berita_list as $row): ?>
                    <a href="detail_berita.php?id=<?= $row['id'] ?>" class="news-item">
                        <?php if(!empty($row['gambar'])): ?>
                            <img src="<?= $row['gambar'] ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
                        <?php endif; ?>
                        <div class="news-content">
                            <h5><?= htmlspecialchars($row['judul']) ?></h5>
                            <p class="news-meta"><?= $row['kategori'] ?> • <?= date('d M Y', strtotime($row['tanggal_upload'])) ?></p>
                            <p><?= htmlspecialchars(substr($row['deskripsi'],0,120)) ?>...</p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">Belum ada berita untuk kategori ini.</p>
            <?php endif; ?>
        </div>

    </div>
</main>

<?php include "include/footer.php"; ?>
