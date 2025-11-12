<?php 
include('../include/header.php'); 
include '../include/config.php'; // koneksi database
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<main class="container mt-4 mb-5">
  
  <!-- Tombol Kembali di pojok kiri -->
  <div class="mb-4">
    <a href="javascript:history.back()" class="btn btn-outline-secondary shadow-sm">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>

  <h2 class="text-center text-primary fw-bold mb-1">DATA SATUAN PENDIDIKAN TK, PAUD & DIKMAS</h2>
  <p class="text-center text-muted mb-4">Kota Parepare</p>

  <!-- =============================== -->
  <!-- BAGIAN 1: DATA TK -->
  <!-- =============================== -->
  <h4 class="fw-bold text-success mt-4 mb-3 text-center">Data Taman Kanak-Kanak (TK)</h4>
  <div class="row g-2 mb-3">
    <div class="col-md-4">
      <input id="searchTK" class="form-control shadow-sm" placeholder="Cari nama sekolah / alamat...">
    </div>
    <div class="col-md-3">
      <select id="kecTK" class="form-select shadow-sm">
        <option value="">Semua Kecamatan</option>
        <option value="BACUKIKI">BACUKIKI</option>
        <option value="BACUKIKI BARAT">BACUKIKI BARAT</option>
        <option value="SOREANG">SOREANG</option>
        <option value="UJUNG">UJUNG</option>
      </select>
    </div>
    <div class="col-md-3">
      <select id="statusTK" class="form-select shadow-sm">
        <option value="">Semua Status</option>
        <option value="Negeri">Negeri</option>
        <option value="Swasta">Swasta</option>
      </select>
    </div>
    <div class="col-md-2">
      <button id="resetTK" class="btn btn-outline-secondary shadow-sm w-100">Reset</button>
    </div>
  </div>

  <?php
  $tk_query = mysqli_query($conn, "SELECT * FROM tk ORDER BY nama_sekolah ASC");
  $tk = mysqli_fetch_all($tk_query, MYSQLI_ASSOC);
  $total_tk = count($tk);
  ?>
  <div class="alert alert-info text-center fw-bold shadow-sm mb-3">
    Total TK: <?= $total_tk ?> Sekolah
  </div>

  <div class="table-responsive shadow-sm rounded">
    <table id="tableTK" class="table table-bordered table-striped mb-0 align-middle table-hover">
      <thead class="table-success text-center align-middle">
        <tr>
          <th title="Nomor urut">No</th>
          <th title="Nama Sekolah TK">Nama Sekolah</th>
          <th title="Status sekolah: Negeri/Swasta">Status</th>
          <th title="Alamat lengkap">Alamat</th>
          <th title="Nama Desa">Desa</th>
          <th title="Nama Kecamatan">Kecamatan</th>
          <th title="Jumlah TKA Laki-laki">TKA L</th>
          <th title="Jumlah TKA Perempuan">TKA P</th>
          <th title="Jumlah TKB Laki-laki">TKB L</th>
          <th title="Jumlah TKB Perempuan">TKB P</th>
          <th title="Lokasi di Google Maps">Lokasi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach($tk as $t): 
          $alamat = urlencode($t['alamat'] . ', ' . $t['kecamatan'] . ', Parepare');
          $maps = "https://www.google.com/maps/search/?api=1&query=$alamat";
        ?>
        <tr>
          <td class="text-center"><?= $no ?></td>
          <td><?= $t['nama_sekolah'] ?></td>
          <td class="text-center"><?= $t['status'] ?></td>
          <td><?= $t['alamat'] ?></td>
          <td class="text-center"><?= $t['desa'] ?></td>
          <td class="text-center"><?= $t['kecamatan'] ?></td>
          <td class="text-center"><?= $t['tka_l'] ?></td>
          <td class="text-center"><?= $t['tka_p'] ?></td>
          <td class="text-center"><?= $t['tkb_l'] ?></td>
          <td class="text-center"><?= $t['tkb_p'] ?></td>
          <td class="text-center">
            <a href="<?= $maps ?>" target="_blank" class="btn btn-sm btn-outline-success" title="Lihat di Google Maps">
              <i class="bi bi-geo-alt-fill"></i>
            </a>
          </td>
        </tr>
        <?php $no++; endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- =============================== -->
  <!-- BAGIAN 2: DATA PAUD & DIKMAS -->
  <!-- =============================== -->
  <h4 class="fw-bold text-primary mt-5 mb-3 text-center">Data PAUD, KB, PKBM, dan SKB</h4>
  <div class="row g-2 mb-3">
    <div class="col-md-3">
      <input id="searchPD" class="form-control shadow-sm" placeholder="Cari nama lembaga / alamat...">
    </div>
    <div class="col-md-3">
      <select id="kecPD" class="form-select shadow-sm">
        <option value="">Semua Kecamatan</option>
        <option value="BACUKIKI">BACUKIKI</option>
        <option value="BACUKIKI BARAT">BACUKIKI BARAT</option>
        <option value="SOREANG">SOREANG</option>
        <option value="UJUNG">UJUNG</option>
      </select>
    </div>
    <div class="col-md-3">
      <select id="bentukPD" class="form-select shadow-sm">
        <option value="">Semua Bentuk</option>
        <option value="KB">KB</option>
        <option value="PKBM">PKBM</option>
        <option value="TPA">TPA</option>
        <option value="SKB">SKB</option>
      </select>
    </div>
    <div class="col-md-3">
      <button id="resetPD" class="btn btn-outline-secondary shadow-sm w-100">Reset</button>
    </div>
  </div>

  <?php
  $pd_query = mysqli_query($conn, "SELECT * FROM paud_dikmas ORDER BY nama_lembaga ASC");
  $paud = mysqli_fetch_all($pd_query, MYSQLI_ASSOC);
  $total_pd = count($paud);
  ?>
  <div class="alert alert-info text-center fw-bold shadow-sm mb-3">
    Total PAUD & DIKMAS: <?= $total_pd ?> Lembaga
  </div>

  <div class="table-responsive shadow-sm rounded">
    <table id="tablePD" class="table table-bordered table-striped mb-0 align-middle table-hover">
      <thead class="table-primary text-center align-middle">
        <tr>
          <th title="Nomor urut">No</th>
          <th title="Nama lembaga">Nama Lembaga</th>
          <th title="Bentuk lembaga (KB/PKBM/TPA/SKB)">Bentuk</th>
          <th title="Status lembaga: Negeri/Swasta">Status</th>
          <th title="Alamat lengkap">Alamat</th>
          <th title="Nama Desa">Desa</th>
          <th title="Nama Kecamatan">Kecamatan</th>
          <th title="Jumlah Paket A Laki-laki">Paket A L</th>
          <th title="Jumlah Paket A Perempuan">Paket A P</th>
          <th title="Jumlah Paket B Laki-laki">Paket B L</th>
          <th title="Jumlah Paket B Perempuan">Paket B P</th>
          <th title="Jumlah Paket C Laki-laki">Paket C L</th>
          <th title="Jumlah Paket C Perempuan">Paket C P</th>
          <th title="Lokasi di Google Maps">Lokasi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach($paud as $p): 
          $alamat = urlencode($p['alamat'] . ', ' . $p['kecamatan'] . ', Parepare');
          $maps = "https://www.google.com/maps/search/?api=1&query=$alamat";
        ?>
        <tr>
          <td class="text-center"><?= $no ?></td>
          <td><?= $p['nama_lembaga'] ?></td>
          <td class="text-center"><?= $p['bentuk'] ?></td>
          <td class="text-center"><?= $p['status'] ?></td>
          <td><?= $p['alamat'] ?></td>
          <td class="text-center"><?= $p['desa'] ?></td>
          <td class="text-center"><?= $p['kecamatan'] ?></td>
          <td class="text-center"><?= $p['paket_a_l'] ?></td>
          <td class="text-center"><?= $p['paket_a_p'] ?></td>
          <td class="text-center"><?= $p['paket_b_l'] ?></td>
          <td class="text-center"><?= $p['paket_b_p'] ?></td>
          <td class="text-center"><?= $p['paket_c_l'] ?></td>
          <td class="text-center"><?= $p['paket_c_p'] ?></td>
          <td class="text-center">
            <a href="<?= $maps ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Lihat di Google Maps">
              <i class="bi bi-geo-alt-fill"></i>
            </a>
          </td>
        </tr>
        <?php $no++; endforeach; ?>
      </tbody>
    </table>
  </div>
</main>

<!-- =============================== -->
<!-- SCRIPT FILTER INLINE -->
<!-- =============================== -->
<script>
function normalize(str){ return (str||'').toLowerCase(); }

function applyFilter(tableId, filters){
  document.querySelectorAll(`#${tableId} tbody tr`).forEach(row=>{
    let visible = true;
    for(const key in filters){
      const val = normalize(filters[key].value);
      if(!val) continue;
      let cellText = '';
      switch(key){
        case 'search': 
          cellText = normalize(row.cells[1].innerText + ' ' + (tableId==='tableTK'? row.cells[4].innerText : row.cells[4].innerText)); 
          break;
        case 'kec': 
          cellText = normalize(tableId==='tableTK'? row.cells[5].innerText : row.cells[6].innerText);
          break;
        case 'status': 
          cellText = normalize(tableId==='tableTK'? row.cells[2].innerText : row.cells[3].innerText);
          break;
        case 'bentuk': 
          cellText = normalize(row.cells[2].innerText); 
          break;
      }
      if(!cellText.includes(val)){
        visible = false;
        break;
      }
    }
    row.style.display = visible ? '' : 'none';
  });
}

// ==== TK FILTER ====
const tkFilters = {
  search: document.getElementById('searchTK'),
  kec: document.getElementById('kecTK'),
  status: document.getElementById('statusTK')
};
Object.values(tkFilters).forEach(el=>el.addEventListener('input', ()=>applyFilter('tableTK', tkFilters)));
document.getElementById('resetTK').addEventListener('click', ()=>{
  Object.values(tkFilters).forEach(el=>el.value='');
  applyFilter('tableTK', tkFilters);
});

// ==== PAUD & DIKMAS FILTER ====
const pdFilters = {
  search: document.getElementById('searchPD'),
  kec: document.getElementById('kecPD'),
  bentuk: document.getElementById('bentukPD')
};
Object.values(pdFilters).forEach(el=>{
  el.addEventListener('input', ()=>applyFilter('tablePD', pdFilters));
  el.addEventListener('change', ()=>applyFilter('tablePD', pdFilters));
});
document.getElementById('resetPD').addEventListener('click', ()=>{
  Object.values(pdFilters).forEach(el=>el.value='');
  applyFilter('tablePD', pdFilters);
});
</script>

<?php include('../include/footer.php'); ?>
