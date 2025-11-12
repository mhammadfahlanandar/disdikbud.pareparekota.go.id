<?php 
include "include/admin_header.php"; 
include("../include/config.php");
?>

<style>
body { 
    font-family: 'Poppins', sans-serif; 
    margin-top: 40px; /* ↓ Dikecilkan agar isi lebih dekat dengan header */
    background: linear-gradient(135deg, #eef3ff, #f8faff); 
}

/* ==== HEADER DASHBOARD ==== */
.dashboard-header {
    text-align: center;
    margin-bottom: 30px;
    position: relative;
}
.dashboard-header img.logo {
    position: absolute;
    left: 20px;
    top: 5px;
    width: 65px;
    height: auto;
}
.dashboard-header h1 {
    font-weight: 700;
    font-size: 2.2rem;
    color: #003366;
}
.dashboard-header p {
    color: #666;
    font-size: 0.95rem;
}

/* ==== CARD STATISTIK ==== */
.dashboard-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    padding: 25px 15px;
    transition: all 0.3s ease;
    background: #fff;
}
.dashboard-card:hover { 
    transform: translateY(-5px); 
    box-shadow: 0 10px 25px rgba(0,0,0,0.15); 
}
.dashboard-card i { 
    font-size: 2.5rem; 
    color: #007bff; 
    margin-bottom: 8px;
}
.dashboard-card h3 { 
    font-weight: 700;
}
.dashboard-card p { 
    font-size: 0.95rem; 
    color: #555; 
}

/* ==== SECTION UMUM ==== */
.section-container {
    background: #fff;
    padding: 35px 25px;
    border-radius: 16px;
    margin-bottom: 30px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.05);
}
.section-container h2 {
    font-weight: 700;
    color: #003366;
    text-align: center;
    margin-bottom: 20px;
}

/* ==== BERITA TERBARU ==== */
.berita-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px;
}
.card-berita {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    background: #fff;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.card-berita:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 24px rgba(0,0,0,0.15);
}
.card-berita img {
    width: 100%;
    height: 160px;
    object-fit: cover;
}
.card-berita .card-body {
    padding: 15px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.card-berita h5 {
    font-size: 1.05rem;
    font-weight: 600;
    color: #003366;
}
.card-berita p {
    font-size: 0.9rem;
    color: #666;
}
.card-berita small {
    color: #999;
}

/* ==== LIST BERKAS ==== */
.list-group-item { 
    font-weight: 500; 
    color: #0056b3; 
}

/* ==== RESPONSIVE ==== */
@media (max-width: 768px) {
    .dashboard-header img.logo {
        position: static;
        display: block;
        margin: 0 auto 10px auto;
    }
    .dashboard-header h1 { font-size: 1.7rem; }
    .section-container { padding: 25px 20px; }
}
</style>

<main class="container">

    <!-- HEADER DASHBOARD -->
    <div class="dashboard-header">
        <h1><i class="bi bi-speedometer2 text-primary me-2"></i> Dashboard Admin</h1>
        <p>Panel Admin Dinas Pendidikan dan Kebudayaan Kota Parepare</p>
    </div>

    <!-- STATISTIK -->
    <div class="section-container">
        <div class="row text-center g-4 justify-content-center">
            <?php
            $total_sekolah = 169;
            $total_guru = 2093;
            $total_berita = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM berita"));
            $result_berkas = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sekretariat");
            $total_berkas = mysqli_fetch_assoc($result_berkas)['total'];

            $stats = [
                ["bi-building", $total_sekolah, "Sekolah"],
                ["bi-person-badge", $total_guru, "Guru ASN & Non-ASN"],
                ["bi-newspaper", $total_berita, "Berita"],
                ["bi-folder2-open", $total_berkas, "Berkas Sekretariat"]
            ];

            foreach ($stats as $item) {
                echo "
                <div class='col-6 col-md-3'>
                    <div class='dashboard-card'>
                        <i class='bi {$item[0]}'></i>
                        <h3>{$item[1]}</h3>
                        <p>{$item[2]}</p>
                    </div>
                </div>";
            }
            ?>
        </div>
    </div>

    <!-- BERITA TERBARU -->
    <div class="section-container">
        <h2>Berita Terbaru</h2>
        <div class="text-center mb-3">
            <a href="admin_berita.php" class="btn btn-success btn-sm">
                <i class="bi bi-pencil-square"></i> Kelola Berita
            </a>
        </div>

        <div class="berita-grid">
            <?php
            $result_berita = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal_upload DESC LIMIT 8");
            if (mysqli_num_rows($result_berita) > 0) {
                while ($item = mysqli_fetch_assoc($result_berita)) {
                    $judul = htmlspecialchars($item['judul']);
                    $deskripsi = htmlspecialchars(substr($item['deskripsi'], 0, 100));
                    $gambar = !empty($item['gambar']) ? "../{$item['gambar']}" : "../img/default.png";
                    $tanggal = date("d M Y", strtotime($item['tanggal_upload']));
                    echo "
                    <div class='card-berita'>
                        <img src='{$gambar}' alt='{$judul}'>
                        <div class='card-body'>
                            <h5>{$judul}</h5>
                            <p>{$deskripsi}...</p>
                            <small><i class='bi bi-calendar3 me-1'></i>{$tanggal}</small>
                        </div>
                    </div>";
                }
            } else {
                echo "<p class='text-center w-100 text-muted'>Belum ada berita tersedia.</p>";
            }
            ?>
        </div>
    </div>

    <!-- BERKAS SEKRETARIAT -->
    <div class="section-container">
        <?php
        $berkas_list = mysqli_query($conn, "SELECT nama_berkas FROM sekretariat ORDER BY id DESC LIMIT 5");
        $total_berkas = mysqli_num_rows($berkas_list);
        ?>
        <h2>Berkas Sekretariat</h2>

        <ul class="list-group mb-4" style="max-width:500px; width:100%; margin:auto;">
            <?php 
            if ($total_berkas > 0) {
                while ($row = mysqli_fetch_assoc($berkas_list)) {
                    echo "<li class='list-group-item'>
                            <i class='bi bi-file-earmark-text me-2 text-primary'></i>" . htmlspecialchars($row['nama_berkas']) . "
                          </li>";
                }
            } else {
                echo "<li class='list-group-item text-center text-muted'>Belum ada berkas</li>";
            }
            ?>
        </ul>

        <div class="text-center">
            <a href="admin_sekretariat.php" class="btn btn-primary btn-sm">
                <i class="bi bi-folder2-open"></i> Kelola Berkas
            </a>
        </div>
    </div>

</main>

<?php include "include/admin_footer.php"; ?>
