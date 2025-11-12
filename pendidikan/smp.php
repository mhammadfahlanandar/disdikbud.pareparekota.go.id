<?php 
include('../include/header.php'); 
include '../include/config.php'; // koneksi database
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: #f8faff;
    font-family: 'Poppins', sans-serif;
}
.container-main {
    max-width: 95%;
    margin: 80px auto;
}
h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #0056b3;
    font-weight: 600;
}
.table thead {
    background-color: #0056b3;
    color: white;
    text-align: center;
}
.table tbody tr:nth-child(even) {
    background-color: #f2f6ff;
}
.table tbody tr:hover {
    background-color: #dce7ff;
    transition: 0.2s;
}
.btn-eye {
    color: #0056b3;
    font-size: 1.2rem;
    margin-right: 5px;
    transition: 0.2s;
}
.btn-eye:hover {
    color: #003d80;
    text-decoration: none;
}
.status-negeri {
    background-color: #cfe2ff !important;
}
.status-swasta {
    background-color: #fff3cd !important;
}
.filter-box {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 25px;
}
.filter-box input, .filter-box select {
    height: 45px;
}
</style>

<div class="container-main">
    <h2>Data Sekolah SMP Kota Parepare</h2>

    <!-- FILTER -->
    <div class="filter-box">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <input type="text" id="searchNama" class="form-control" placeholder="Cari nama sekolah...">
            </div>
            <div class="col-md-3">
                <select id="filterStatus" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Negeri">Negeri</option>
                    <option value="Swasta">Swasta</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="filterKecamatan" class="form-select">
                    <option value="">Semua Kecamatan</option>
                    <option value="Ujung">Ujung</option>
                    <option value="Soreang">Soreang</option>
                    <option value="Bacukiki">Bacukiki</option>
                    <option value="Bacukiki Barat">Bacukiki Barat</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button id="resetFilter" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</button>
            </div>
        </div>
    </div>

    <!-- Tombol Kembali -->
    <div class="mb-3">
        <a href="javascript:history.back()" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- TABEL DATA -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama SMP</th>
                    <th>NPSN</th>
                    <th>Status</th>
                    <th>Alamat</th>
                    <th>Kelurahan</th>
                    <th>Kecamatan</th>
                    <th>Lokasi</th>
                    <th>T7 L</th>
                    <th>T7 P</th>
                    <th>T8 L</th>
                    <th>T8 P</th>
                    <th>T9 L</th>
                    <th>T9 P</th>
                </tr>
            </thead>
            <tbody id="tabelData">
                <?php
                $no = 1;
                $result = mysqli_query($conn, "SELECT * FROM smp ORDER BY status DESC, nama_smp ASC");
                while($row = mysqli_fetch_assoc($result)) {
                    $statusClass = ($row['status'] == 'Negeri') ? 'status-negeri' : 'status-swasta';
                    echo "<tr class='{$statusClass}'>";
                    echo "<td>{$no}</td>";
                    echo "<td>{$row['nama_smp']}</td>";
                    echo "<td>{$row['npsn']}</td>";
                    echo "<td>{$row['status']}</td>";
                    echo "<td>{$row['alamat']}</td>";
                    echo "<td>{$row['kelurahan']}</td>";
                    echo "<td>{$row['kecamatan']}</td>";
                    if(!empty($row['link_map'])) {
                        echo "<td>
                                <a href='{$row['link_map']}' target='_blank' class='btn-eye'><i class='bi bi-eye-fill'></i></a>
                              </td>";
                    } else {
                        echo "<td>-</td>";
                    }
                    echo "<td>{$row['t7_l']}</td>";
                    echo "<td>{$row['t7_p']}</td>";
                    echo "<td>{$row['t8_l']}</td>";
                    echo "<td>{$row['t8_p']}</td>";
                    echo "<td>{$row['t9_l']}</td>";
                    echo "<td>{$row['t9_p']}</td>";
                    echo "</tr>";
                    $no++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Keterangan Kolom -->
<div class="keterangan-box" style="background:#e8f1ff; border-left:5px solid #0056b3; border-radius:10px; padding:20px; margin-top:30px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
    <h5 style="color:#0056b3; font-weight:600; margin-bottom:15px;"><i class="bi bi-info-circle"></i> Keterangan Kolom</h5>
    <ul class="mb-0" style="list-style-type: disc; padding-left: 20px; line-height:1.8;">
        <li><strong>T7 L/P</strong> : Jumlah siswa kelas 7 laki-laki/perempuan</li>
        <li><strong>T8 L/P</strong> : Jumlah siswa kelas 8 laki-laki/perempuan</li>
        <li><strong>T9 L/P</strong> : Jumlah siswa kelas 9 laki-laki/perempuan</li>
        <li><strong>Ikon Mata</strong> : Klik untuk melihat lokasi sekolah di Google Maps</li>
    </ul>
</div>

<footer class="text-center mt-5 mb-3">
    © 2025 Dinas Pendidikan & Kebudayaan Kota Parepare
</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchNama = document.getElementById('searchNama');
    const filterStatus = document.getElementById('filterStatus');
    const filterKecamatan = document.getElementById('filterKecamatan');
    const resetFilter = document.getElementById('resetFilter');
    const rows = document.querySelectorAll('#tabelData tr');

    function filterTable() {
        const namaVal = searchNama.value.toLowerCase();
        const statusVal = filterStatus.value;
        const kecVal = filterKecamatan.value;

        rows.forEach(row => {
            const nama = row.children[1].textContent.toLowerCase();
            const status = row.children[3].textContent;
            const kec = row.children[6].textContent;
            const show =
                (nama.includes(namaVal)) &&
                (statusVal === "" || status === statusVal) &&
                (kecVal === "" || kec === kecVal);
            row.style.display = show ? "" : "none";
        });
    }

    searchNama.addEventListener('keyup', filterTable);
    filterStatus.addEventListener('change', filterTable);
    filterKecamatan.addEventListener('change', filterTable);

    resetFilter.addEventListener('click', () => {
        searchNama.value = "";
        filterStatus.value = "";
        filterKecamatan.value = "";
        filterTable();
    });
});
</script>
