<?php 
include("../../include/config.php");
include("../include/admin_header.php");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(135deg, #f3f6ff, #e7ecff);
  font-family: 'Poppins', sans-serif;
}
.container {
  margin-top: 100px;
  margin-bottom: 60px;
}
.table th {
  background-color: #4a6cf7;
  color: white;
  text-align: center;
}
.table td {
  vertical-align: middle;
  text-align: center;
}
.btn-primary, .btn-success {
  border-radius: 8px;
}
.card {
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
  border: none;
}
.modal-header {
  background: #4a6cf7;
  color: white;
}
</style>

<div class="container">
  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold text-primary mb-0"><i class="bi bi-building"></i> Data Sekolah Dasar</h3>
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahModal">
        <i class="bi bi-plus-circle"></i> Tambah Sekolah
      </button>
    </div>

    <?php
    // === TAMBAH DATA SEKOLAH ===
    if(isset($_POST['tambah_data'])){
        $nama = $_POST['nama_sekolah'];
        $npsn = $_POST['npsn'];
        $bentuk = $_POST['bentuk_pendidikan'];
        $status = $_POST['status_sekolah'];
        $alamat = $_POST['alamat'];
        $desa = $_POST['desa_kelurahan'];
        $kecamatan = $_POST['kecamatan'];
        $maps = $_POST['maps_link'];

        $sql = "INSERT INTO sd (nama_sekolah,npsn,bentuk_pendidikan,status_sekolah,alamat,desa_kelurahan,kecamatan,maps_link)
                VALUES ('$nama','$npsn','$bentuk','$status','$alamat','$desa','$kecamatan','$maps')";
        mysqli_query($conn, $sql);
        echo "<script>alert('Sekolah berhasil ditambahkan!'); window.location='';</script>";
    }

    // === UPDATE DATA SEKOLAH ===
    if(isset($_POST['update_data'])){
        $id = $_POST['id'];
        $nama = $_POST['nama_sekolah'];
        $npsn = $_POST['npsn'];
        $bentuk = $_POST['bentuk_pendidikan'];
        $status = $_POST['status_sekolah'];
        $alamat = $_POST['alamat'];
        $desa = $_POST['desa_kelurahan'];
        $kecamatan = $_POST['kecamatan'];
        $maps = $_POST['maps_link'];

        $fields = "";
        for($i=1;$i<=6;$i++){
            $t_l = $_POST["t{$i}_l"];
            $t_p = $_POST["t{$i}_p"];
            $fields .= ", t{$i}_l='$t_l', t{$i}_p='$t_p'";
        }

        $sql = "UPDATE sd SET 
                  nama_sekolah='$nama',
                  npsn='$npsn',
                  bentuk_pendidikan='$bentuk',
                  status_sekolah='$status',
                  alamat='$alamat',
                  desa_kelurahan='$desa',
                  kecamatan='$kecamatan',
                  maps_link='$maps' $fields
                WHERE id='$id'";
        mysqli_query($conn, $sql);
        echo "<script>alert('Data sekolah berhasil diperbarui!'); window.location='';</script>";
    }

    // === HAPUS DATA SEKOLAH ===
    if(isset($_GET['hapus'])){
        $id = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM sd WHERE id='$id'");
        echo "<script>alert('Data sekolah berhasil dihapus!'); window.location='';</script>";
    }

    $result = mysqli_query($conn, "SELECT * FROM sd ORDER BY nama_sekolah ASC");
    ?>

    <div class="table-responsive mt-3">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Sekolah</th>
            <th>NPSN</th>
            <th>Bentuk</th>
            <th>Status</th>
            <th>Alamat</th>
            <th>Desa</th>
            <th>Kecamatan</th>
            <th colspan="12">Jumlah Siswa per Kelas</th>
            <th>Maps</th>
            <th>Aksi</th>
          </tr>
          <tr>
            <th colspan="8"></th>
            <?php for($i=1;$i<=6;$i++){ echo "<th>T$i L</th><th>T$i P</th>"; } ?>
            <th colspan="2"></th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no=1; 
          while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_sekolah']; ?></td>
            <td><?= $row['npsn']; ?></td>
            <td><?= $row['bentuk_pendidikan']; ?></td>
            <td><?= $row['status_sekolah']; ?></td>
            <td><?= $row['alamat']; ?></td>
            <td><?= $row['desa_kelurahan']; ?></td>
            <td><?= $row['kecamatan']; ?></td>
            <?php for($i=1;$i<=6;$i++): ?>
              <td><?= $row["t{$i}_l"]; ?></td>
              <td><?= $row["t{$i}_p"]; ?></td>
            <?php endfor; ?>
            <td>
              <?php if(!empty($row['maps_link'])): ?>
                <a href="<?= $row['maps_link']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-geo-alt"></i> Lihat
                </a>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td>
              <button class="btn btn-sm btn-warning" 
                      onclick="editData(<?= htmlspecialchars(json_encode($row)); ?>)">
                <i class="bi bi-pencil-square"></i>
              </button>
              <a href="?hapus=<?= $row['id']; ?>" class="btn btn-sm btn-danger" 
                 onclick="return confirm('Yakin ingin menghapus sekolah ini?')">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah Sekolah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Sekolah</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6"><label>Nama Sekolah</label><input type="text" name="nama_sekolah" class="form-control" required></div>
            <div class="col-md-6"><label>NPSN</label><input type="text" name="npsn" class="form-control" required></div>
            <div class="col-md-6"><label>Bentuk Pendidikan</label><input type="text" name="bentuk_pendidikan" class="form-control"></div>
            <div class="col-md-6"><label>Status Sekolah</label>
              <select name="status_sekolah" class="form-select">
                <option value="Negeri">Negeri</option>
                <option value="Swasta">Swasta</option>
              </select>
            </div>
            <div class="col-md-6"><label>Alamat</label><input type="text" name="alamat" class="form-control"></div>
            <div class="col-md-6"><label>Desa/Kelurahan</label><input type="text" name="desa_kelurahan" class="form-control"></div>
            <div class="col-md-6"><label>Kecamatan</label><input type="text" name="kecamatan" class="form-control"></div>
            <div class="col-md-6"><label>Link Maps</label><input type="text" name="maps_link" class="form-control"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="tambah_data" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Sekolah -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Edit Data Sekolah</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="editId">
          <div class="row g-3">
            <div class="col-md-6"><label>Nama Sekolah</label><input type="text" id="editNama" name="nama_sekolah" class="form-control" required></div>
            <div class="col-md-6"><label>NPSN</label><input type="text" id="editNPSN" name="npsn" class="form-control" required></div>
            <div class="col-md-6"><label>Bentuk Pendidikan</label><input type="text" id="editBentuk" name="bentuk_pendidikan" class="form-control"></div>
            <div class="col-md-6"><label>Status Sekolah</label>
              <select id="editStatus" name="status_sekolah" class="form-select">
                <option value="Negeri">Negeri</option>
                <option value="Swasta">Swasta</option>
              </select>
            </div>
            <div class="col-md-6"><label>Alamat</label><input type="text" id="editAlamat" name="alamat" class="form-control"></div>
            <div class="col-md-6"><label>Desa/Kelurahan</label><input type="text" id="editDesa" name="desa_kelurahan" class="form-control"></div>
            <div class="col-md-6"><label>Kecamatan</label><input type="text" id="editKecamatan" name="kecamatan" class="form-control"></div>
            <div class="col-md-6"><label>Link Maps</label><input type="text" id="editMaps" name="maps_link" class="form-control"></div>
          </div>

          <hr>
          <h5 class="mt-3">Jumlah Siswa per Kelas</h5>
          <div class="row g-2">
            <?php for($i=1;$i<=6;$i++): ?>
            <div class="col-md-2">
              <label>Kelas <?= $i ?> (L)</label>
              <input type="number" id="editT<?= $i ?>L" name="t<?= $i ?>_l" class="form-control" min="0">
            </div>
            <div class="col-md-2">
              <label>Kelas <?= $i ?> (P)</label>
              <input type="number" id="editT<?= $i ?>P" name="t<?= $i ?>_p" class="form-control" min="0">
            </div>
            <?php endfor; ?>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update_data" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editData(data) {
  const modal = new bootstrap.Modal(document.getElementById('editModal'));
  document.getElementById('editId').value = data.id;
  document.getElementById('editNama').value = data.nama_sekolah;
  document.getElementById('editNPSN').value = data.npsn;
  document.getElementById('editBentuk').value = data.bentuk_pendidikan;
  document.getElementById('editStatus').value = data.status_sekolah;
  document.getElementById('editAlamat').value = data.alamat;
  document.getElementById('editDesa').value = data.desa_kelurahan;
  document.getElementById('editKecamatan').value = data.kecamatan;
  document.getElementById('editMaps').value = data.maps_link;
  for (let i = 1; i <= 6; i++) {
    document.getElementById('editT' + i + 'L').value = data['t' + i + '_l'];
    document.getElementById('editT' + i + 'P').value = data['t' + i + '_p'];
  }
  modal.show();
}
</script>
