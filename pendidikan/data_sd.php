<?php
include '../include/header.php';
include '../include/config.php'; // koneksi database

// Ambil data dari tabel sd
$data_sd = [];
$query = mysqli_query($conn, "SELECT * FROM sd ORDER BY nama_sekolah ASC");
if($query){
    while($row = mysqli_fetch_assoc($query)){
        $data_sd[] = $row;
    }
} else {
    echo "Query Error: " . mysqli_error($conn);
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background: #f8faff;
  font-family: 'Poppins', sans-serif;
}

.container {
  margin-top: 80px;
  max-width: 98%;
}

h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #0056b3;
  font-weight: 600;
}

.back-btn {
  margin-bottom: 20px;
}

.filter-bar {
  background: #fff;
  padding: 15px 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  margin-bottom: 20px;
}

.filter-bar .form-control, 
.filter-bar .form-select {
  border-radius: 10px;
}

.table thead {
  background-color: #0056b3;
  color: white;
  text-align: center;
}

.table tbody tr:nth-child(even) {
  background-color: #f3f7ff;
}

.table tbody tr:hover {
  background-color: #dce6ff;
  transition: 0.3s;
}

.table td, .table th {
  text-align: center;
  vertical-align: middle;
}

.map-icon {
  color: #0056b3;
  font-size: 18px;
  transition: 0.3s;
}

.map-icon:hover {
  color: #003d80;
}

.keterangan-box {
  background: #eaf3ff;
  padding: 15px;
  border-radius: 10px;
  margin-top: 30px;
}

.keterangan-box ul li {
  margin-bottom: 5px;
}

@media (max-width: 768px) {
  .filter-bar .col-md-4, .filter-bar .col-md-3, .filter-bar .col-md-2 {
    flex: 0 0 100%;
    max-width: 100%;
  }
  .filter-bar .text-end {
    text-align: center !important;
  }
}
</style>

<div class="container">

  <!-- Tombol Kembali -->
  <div class="back-btn">
    <a href="javascript:history.back()" class="btn btn-outline-secondary shadow-sm">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>

  <h2>Data Sekolah Dasar (SD) Kota Parepare</h2>

  <!-- Filter -->
  <div class="filter-bar row g-3 align-items-center">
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
        <option value="Bacukiki">Bacukiki</option>
        <option value="Bacukiki Barat">Bacukiki Barat</option>
        <option value="Soreang">Soreang</option>
        <option value="Ujung">Ujung</option>
      </select>
    </div>
    <div class="col-md-2 text-end">
      <button class="btn btn-outline-primary w-100" id="resetFilter">Reset</button>
    </div>
  </div>

  <!-- Tabel Data -->
  <div class="table-responsive shadow-sm rounded">
    <table class="table table-bordered align-middle table-hover" id="dataTable">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Sekolah</th>
          <th>NPSN</th>
          <th>Bentuk Pendidikan</th>
          <th>Status Sekolah</th>
          <th>Alamat</th>
          <th>Desa/Kelurahan</th>
          <th>Kecamatan</th>
          <th>T1 L</th>
          <th>T1 P</th>
          <th>T2 L</th>
          <th>T2 P</th>
          <th>T3 L</th>
          <th>T3 P</th>
          <th>T4 L</th>
          <th>T4 P</th>
          <th>T5 L</th>
          <th>T5 P</th>
          <th>T6 L</th>
          <th>T6 P</th>
          <th>Lokasi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        foreach ($data_sd as $sd) {
            echo "<tr>";
            echo "<td>{$no}</td>";
            echo "<td>{$sd['nama_sekolah']}</td>";
            echo "<td>{$sd['npsn']}</td>";
            echo "<td>{$sd['bentuk_pendidikan']}</td>";
            echo "<td>{$sd['status_sekolah']}</td>";
            echo "<td>{$sd['alamat']}</td>";
            echo "<td>{$sd['desa_kelurahan']}</td>";
            echo "<td>{$sd['kecamatan']}</td>";

            for ($i = 1; $i <= 6; $i++) {
                echo "<td>{$sd['t'.$i.'_l']}</td>";
                echo "<td>{$sd['t'.$i.'_p']}</td>";
            }

            // Tampilkan ikon lokasi dengan link jika ada
            echo "<td>";
            if (!empty($sd['maps_link'])) {
                echo "<a href='{$sd['maps_link']}' target='_blank' class='map-icon' title='Lihat lokasi {$sd['nama_sekolah']}'><i class='bi bi-geo-alt-fill'></i></a>";
            } else {
                echo "<span class='text-muted'>Belum ada</span>";
            }
            echo "</td>";

            echo "</tr>";
            $no++;
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Keterangan Kolom -->
  <div class="keterangan-box">
    <h5><i class="bi bi-info-circle"></i> Keterangan Kolom:</h5>
    <ul class="mb-0">
      <li><strong>T1 L/P</strong> : Jumlah siswa kelas 1 laki-laki/perempuan</li>
      <li><strong>T2 L/P</strong> : Jumlah siswa kelas 2 laki-laki/perempuan</li>
      <li><strong>T3 L/P</strong> : Jumlah siswa kelas 3 laki-laki/perempuan</li>
      <li><strong>T4 L/P</strong> : Jumlah siswa kelas 4 laki-laki/perempuan</li>
      <li><strong>T5 L/P</strong> : Jumlah siswa kelas 5 laki-laki/perempuan</li>
      <li><strong>T6 L/P</strong> : Jumlah siswa kelas 6 laki-laki/perempuan</li>
      <li><strong>Ikon Peta</strong> : Klik untuk melihat lokasi sekolah di Google Maps</li>
    </ul>
  </div>

</div>

<script>
// Filter pencarian
document.getElementById("searchNama").addEventListener("keyup", function() {
  const filter = this.value.toLowerCase();
  const rows = document.querySelectorAll("#dataTable tbody tr");
  rows.forEach(row => {
    const nama = row.cells[1].textContent.toLowerCase();
    row.style.display = nama.includes(filter) ? "" : "none";
  });
});

document.getElementById("filterStatus").addEventListener("change", filterData);
document.getElementById("filterKecamatan").addEventListener("change", filterData);

document.getElementById("resetFilter").addEventListener("click", () => {
  document.getElementById("searchNama").value = "";
  document.getElementById("filterStatus").value = "";
  document.getElementById("filterKecamatan").value = "";
  filterData();
});

function filterData() {
  const status = document.getElementById("filterStatus").value;
  const kecamatan = document.getElementById("filterKecamatan").value;
  const rows = document.querySelectorAll("#dataTable tbody tr");

  rows.forEach(row => {
    const rowStatus = row.cells[4].textContent;
    const rowKecamatan = row.cells[7].textContent;
    const visible =
      (status === "" || rowStatus === status) &&
      (kecamatan === "" || rowKecamatan === kecamatan);
    row.style.display = visible ? "" : "none";
  });
}
</script>
