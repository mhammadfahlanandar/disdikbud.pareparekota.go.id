<?php
ob_start();
include '../include/admin_header.php';
include("../include/config.php");

// ====== INSERT / UPDATE DATA ======
if(isset($_POST['submit'])) {
    $id_edit = $_POST['id_edit'];
    $nama_smp = $_POST['nama_smp'];
    $npsn = $_POST['npsn'];
    $status = $_POST['status'];
    $alamat = $_POST['alamat'];
    $kelurahan = $_POST['kelurahan'];
    $kecamatan = $_POST['kecamatan'];
    $link_map = $_POST['link_map'];
    $t7_l = $_POST['t7_l'];
    $t7_p = $_POST['t7_p'];
    $t8_l = $_POST['t8_l'];
    $t8_p = $_POST['t8_p'];
    $t9_l = $_POST['t9_l'];
    $t9_p = $_POST['t9_p'];

    if(!empty($id_edit)) {
        // Update data
        $sql = "UPDATE smp SET 
            nama_smp='$nama_smp', npsn='$npsn', status='$status', alamat='$alamat',
            kelurahan='$kelurahan', kecamatan='$kecamatan', link_map='$link_map',
            t7_l=$t7_l, t7_p=$t7_p, t8_l=$t8_l, t8_p=$t8_p, t9_l=$t9_l, t9_p=$t9_p
            WHERE id=$id_edit";
    } else {
        // Insert baru
        $sql = "INSERT INTO smp (nama_smp, npsn, status, alamat, kelurahan, kecamatan, link_map, t7_l, t7_p, t8_l, t8_p, t9_l, t9_p)
            VALUES ('$nama_smp', '$npsn', '$status', '$alamat', '$kelurahan', '$kecamatan', '$link_map', $t7_l, $t7_p, $t8_l, $t8_p, $t9_l, $t9_p)";
    }
    mysqli_query($conn, $sql);
    header("Location: admin_smp.php");
    exit();
}

// ====== DELETE DATA ======
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM smp WHERE id=$id");
    header("Location: admin_smp.php");
    exit();
}

// ====== FETCH DATA ======
$result = mysqli_query($conn, "SELECT * FROM smp ORDER BY nama_smp ASC");
?>

<div class="container mt-5">
    <h2 id="formTitle">Tambah Data SMP</h2>

    <!-- FORM TAMBAH / EDIT DATA -->
    <form method="POST" class="mb-4">
        <input type="hidden" name="id_edit" id="id_edit">
        <div class="row g-3">
            <div class="col-md-4"><input type="text" name="nama_smp" id="nama_smp" placeholder="Nama SMP" class="form-control" required></div>
            <div class="col-md-2"><input type="text" name="npsn" id="npsn" placeholder="NPSN" class="form-control"></div>
            <div class="col-md-2">
                <select name="status" id="status" class="form-select">
                    <option value="Negeri">Negeri</option>
                    <option value="Swasta">Swasta</option>
                </select>
            </div>
            <div class="col-md-4"><input type="text" name="alamat" id="alamat" placeholder="Alamat" class="form-control"></div>
            <div class="col-md-3"><input type="text" name="kelurahan" id="kelurahan" placeholder="Kelurahan" class="form-control"></div>
            <div class="col-md-3"><input type="text" name="kecamatan" id="kecamatan" placeholder="Kecamatan" class="form-control"></div>
            <div class="col-md-4"><input type="text" name="link_map" id="link_map" placeholder="Link Google Maps" class="form-control"></div>
        </div>
        <div class="row g-3 mt-2">
            <div class="col-md-1"><input type="number" name="t7_l" id="t7_l" placeholder="T7 L" class="form-control" value="0"></div>
            <div class="col-md-1"><input type="number" name="t7_p" id="t7_p" placeholder="T7 P" class="form-control" value="0"></div>
            <div class="col-md-1"><input type="number" name="t8_l" id="t8_l" placeholder="T8 L" class="form-control" value="0"></div>
            <div class="col-md-1"><input type="number" name="t8_p" id="t8_p" placeholder="T8 P" class="form-control" value="0"></div>
            <div class="col-md-1"><input type="number" name="t9_l" id="t9_l" placeholder="T9 L" class="form-control" value="0"></div>
            <div class="col-md-1"><input type="number" name="t9_p" id="t9_p" placeholder="T9 P" class="form-control" value="0"></div>
            <div class="col-md-2 d-grid">
                <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
            </div>
            <div class="col-md-2 d-grid">
                <button type="button" id="cancelEdit" class="btn btn-secondary">Batal</button>
            </div>
        </div>
    </form>

    <!-- TABEL DATA -->
    <table class="table table-bordered table-striped text-center">
        <thead class="table-primary">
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
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while($row=mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama_smp']; ?></td>
                <td><?= $row['npsn']; ?></td>
                <td><?= $row['status']; ?></td>
                <td><?= $row['alamat']; ?></td>
                <td><?= $row['kelurahan']; ?></td>
                <td><?= $row['kecamatan']; ?></td>
                <td>
                    <?php if(!empty($row['link_map'])): ?>
                    <a href="<?= $row['link_map']; ?>" target="_blank"><i class="bi bi-eye-fill"></i></a>
                    <?php else: ?>
                    -
                    <?php endif; ?>
                </td>
                <td><?= $row['t7_l']; ?></td>
                <td><?= $row['t7_p']; ?></td>
                <td><?= $row['t8_l']; ?></td>
                <td><?= $row['t8_p']; ?></td>
                <td><?= $row['t9_l']; ?></td>
                <td><?= $row['t9_p']; ?></td>
                <td>
                    <button type="button" 
                        class="btn btn-warning btn-sm edit-btn"
                        data-id="<?= $row['id']; ?>"
                        data-nama="<?= $row['nama_smp']; ?>"
                        data-npsn="<?= $row['npsn']; ?>"
                        data-status="<?= $row['status']; ?>"
                        data-alamat="<?= $row['alamat']; ?>"
                        data-kelurahan="<?= $row['kelurahan']; ?>"
                        data-kecamatan="<?= $row['kecamatan']; ?>"
                        data-link="<?= $row['link_map']; ?>"
                        data-t7l="<?= $row['t7_l']; ?>"
                        data-t7p="<?= $row['t7_p']; ?>"
                        data-t8l="<?= $row['t8_l']; ?>"
                        data-t8p="<?= $row['t8_p']; ?>"
                        data-t9l="<?= $row['t9_l']; ?>"
                        data-t9p="<?= $row['t9_p']; ?>"
                    >Edit</button>
                    <a href="admin_smp.php?delete=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
    // tombol edit
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('id_edit').value = btn.dataset.id;
            document.getElementById('nama_smp').value = btn.dataset.nama;
            document.getElementById('npsn').value = btn.dataset.npsn;
            document.getElementById('status').value = btn.dataset.status;
            document.getElementById('alamat').value = btn.dataset.alamat;
            document.getElementById('kelurahan').value = btn.dataset.kelurahan;
            document.getElementById('kecamatan').value = btn.dataset.kecamatan;
            document.getElementById('link_map').value = btn.dataset.link;
            document.getElementById('t7_l').value = btn.dataset.t7l;
            document.getElementById('t7_p').value = btn.dataset.t7p;
            document.getElementById('t8_l').value = btn.dataset.t8l;
            document.getElementById('t8_p').value = btn.dataset.t8p;
            document.getElementById('t9_l').value = btn.dataset.t9l;
            document.getElementById('t9_p').value = btn.dataset.t9p;
            document.getElementById('formTitle').textContent = 'Edit Data SMP';
            window.scrollTo({top:0, behavior:'smooth'});
        });
    });

    // tombol batal
    document.getElementById('cancelEdit').addEventListener('click', () => {
        document.getElementById('id_edit').value = '';
        document.getElementById('nama_smp').value = '';
        document.getElementById('npsn').value = '';
        document.getElementById('status').value = 'Negeri';
        document.getElementById('alamat').value = '';
        document.getElementById('kelurahan').value = '';
        document.getElementById('kecamatan').value = '';
        document.getElementById('link_map').value = '';
        document.getElementById('t7_l').value = 0;
        document.getElementById('t7_p').value = 0;
        document.getElementById('t8_l').value = 0;
        document.getElementById('t8_p').value = 0;
        document.getElementById('t9_l').value = 0;
        document.getElementById('t9_p').value = 0;
        document.getElementById('formTitle').textContent = 'Tambah Data SMP';
    });
</script>
