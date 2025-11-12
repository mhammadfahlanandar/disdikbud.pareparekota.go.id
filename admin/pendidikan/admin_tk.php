<?php
ob_start();
include('../include/admin_header.php');
include '../include/config.php';

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

// ===== HANDLE POST =====
if(isset($_POST['save_tk'])){
    $nama = $_POST['nama_sekolah'];
    $npsn = $_POST['npsn'];
    $status = $_POST['status'];
    $alamat = $_POST['alamat'];
    $desa = $_POST['desa'];
    $kecamatan = $_POST['kecamatan'];
    $tka_l = $_POST['tka_l'];
    $tka_p = $_POST['tka_p'];
    $tkb_l = $_POST['tkb_l'];
    $tkb_p = $_POST['tkb_p'];
    $tk_id = $_POST['id'];

    if($tk_id){
        mysqli_query($conn, "UPDATE tk SET 
            nama_sekolah='$nama', npsn='$npsn', status='$status', alamat='$alamat',
            desa='$desa', kecamatan='$kecamatan', tka_l='$tka_l', tka_p='$tka_p', tkb_l='$tkb_l', tkb_p='$tkb_p'
            WHERE id='$tk_id'");
    } else {
        mysqli_query($conn, "INSERT INTO tk (nama_sekolah,npsn,status,alamat,desa,kecamatan,tka_l,tka_p,tkb_l,tkb_p)
            VALUES ('$nama','$npsn','$status','$alamat','$desa','$kecamatan','$tka_l','$tka_p','$tkb_l','$tkb_p')");
    }
    header('Location: admin_tk.php');
    exit;
}

if(isset($_POST['save_pd'])){
    $nama = $_POST['nama_lembaga'];
    $bentuk = $_POST['bentuk'];
    $status = $_POST['status'];
    $alamat = $_POST['alamat'];
    $desa = $_POST['desa'];
    $kecamatan = $_POST['kecamatan'];
    $paket_a_l = $_POST['paket_a_l'];
    $paket_a_p = $_POST['paket_a_p'];
    $paket_b_l = $_POST['paket_b_l'];
    $paket_b_p = $_POST['paket_b_p'];
    $paket_c_l = $_POST['paket_c_l'];
    $paket_c_p = $_POST['paket_c_p'];
    $pd_id = $_POST['id'];

    if($pd_id){
        mysqli_query($conn, "UPDATE paud_dikmas SET 
            nama_lembaga='$nama', bentuk='$bentuk', status='$status', alamat='$alamat',
            desa='$desa', kecamatan='$kecamatan', paket_a_l='$paket_a_l', paket_a_p='$paket_a_p',
            paket_b_l='$paket_b_l', paket_b_p='$paket_b_p', paket_c_l='$paket_c_l', paket_c_p='$paket_c_p'
            WHERE id='$pd_id'");
    } else {
        mysqli_query($conn, "INSERT INTO paud_dikmas 
            (nama_lembaga,bentuk,status,alamat,desa,kecamatan,paket_a_l,paket_a_p,paket_b_l,paket_b_p,paket_c_l,paket_c_p)
            VALUES ('$nama','$bentuk','$status','$alamat','$desa','$kecamatan','$paket_a_l','$paket_a_p','$paket_b_l','$paket_b_p','$paket_c_l','$paket_c_p')");
    }
    header('Location: admin_tk.php');
    exit;
}

// ===== HANDLE DELETE =====
if($action=='delete_tk' && $id){
    mysqli_query($conn, "DELETE FROM tk WHERE id='$id'");
    header('Location: admin_tk.php');
    exit;
}

if($action=='delete_pd' && $id){
    mysqli_query($conn, "DELETE FROM paud_dikmas WHERE id='$id'");
    header('Location: admin_tk.php');
    exit;
}
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<main class="container mt-5 mb-5">
<h2 class="text-center text-primary fw-bold mb-3">DATA SATUAN PENDIDIKAN TK, PAUD & DIKMAS</h2>

<?php
// ===== FORM TAMBAH / EDIT TK =====
if(in_array($action,['add_tk','edit_tk'])){
    $t = ['id'=>'','nama_sekolah'=>'','npsn'=>'','status'=>'','alamat'=>'','desa'=>'','kecamatan'=>'','tka_l'=>0,'tka_p'=>0,'tkb_l'=>0,'tkb_p'=>0];
    if($action=='edit_tk' && $id){
        $q = mysqli_query($conn,"SELECT * FROM tk WHERE id='$id'");
        if(mysqli_num_rows($q)) $t = mysqli_fetch_assoc($q);
    }
?>
<h4><?= $action=='add_tk'?'Tambah':'Edit' ?> TK</h4>
<form method="POST" class="mb-5">
<input type="hidden" name="id" value="<?= $t['id'] ?>">
<div class="mb-3"><label>Nama Sekolah</label><input type="text" name="nama_sekolah" class="form-control" value="<?= $t['nama_sekolah'] ?>" required></div>
<div class="mb-3"><label>NPSN</label><input type="text" name="npsn" class="form-control" value="<?= $t['npsn'] ?>"></div>
<div class="mb-3"><label>Status</label><select name="status" class="form-select">
<option value="Negeri" <?= $t['status']=='Negeri'?'selected':'' ?>>Negeri</option>
<option value="Swasta" <?= $t['status']=='Swasta'?'selected':'' ?>>Swasta</option>
</select></div>
<div class="mb-3"><label>Alamat</label><input type="text" name="alamat" class="form-control" value="<?= $t['alamat'] ?>"></div>
<div class="mb-3"><label>Desa</label><input type="text" name="desa" class="form-control" value="<?= $t['desa'] ?>"></div>
<div class="mb-3"><label>Kecamatan</label><input type="text" name="kecamatan" class="form-control" value="<?= $t['kecamatan'] ?>"></div>
<div class="row">
<div class="col mb-3"><label>TKA L</label><input type="number" name="tka_l" class="form-control" value="<?= $t['tka_l'] ?>"></div>
<div class="col mb-3"><label>TKA P</label><input type="number" name="tka_p" class="form-control" value="<?= $t['tka_p'] ?>"></div>
<div class="col mb-3"><label>TKB L</label><input type="number" name="tkb_l" class="form-control" value="<?= $t['tkb_l'] ?>"></div>
<div class="col mb-3"><label>TKB P</label><input type="number" name="tkb_p" class="form-control" value="<?= $t['tkb_p'] ?>"></div>
</div>
<button type="submit" name="save_tk" class="btn btn-success">Simpan</button>
<a href="admin_tk.php" class="btn btn-secondary">Kembali</a>
</form>
<?php } ?>

<?php
// ===== FORM TAMBAH / EDIT PAUD/DIKMAS =====
if(in_array($action,['add_pd','edit_pd'])){
    $p = ['id'=>'','nama_lembaga'=>'','bentuk'=>'','status'=>'','alamat'=>'','desa'=>'','kecamatan'=>'','paket_a_l'=>0,'paket_a_p'=>0,'paket_b_l'=>0,'paket_b_p'=>0,'paket_c_l'=>0,'paket_c_p'=>0];
    if($action=='edit_pd' && $id){
        $q = mysqli_query($conn,"SELECT * FROM paud_dikmas WHERE id='$id'");
        if(mysqli_num_rows($q)) $p = mysqli_fetch_assoc($q);
    }
?>
<h4><?= $action=='add_pd'?'Tambah':'Edit' ?> PAUD/DIKMAS</h4>
<form method="POST" class="mb-5">
<input type="hidden" name="id" value="<?= $p['id'] ?>">
<div class="mb-3"><label>Nama Lembaga</label><input type="text" name="nama_lembaga" class="form-control" value="<?= $p['nama_lembaga'] ?>" required></div>
<div class="mb-3"><label>Bentuk</label>
<select name="bentuk" class="form-select">
<option value="KB" <?= $p['bentuk']=='KB'?'selected':'' ?>>KB</option>
<option value="PKBM" <?= $p['bentuk']=='PKBM'?'selected':'' ?>>PKBM</option>
<option value="TPA" <?= $p['bentuk']=='TPA'?'selected':'' ?>>TPA</option>
<option value="SKB" <?= $p['bentuk']=='SKB'?'selected':'' ?>>SKB</option>
</select></div>
<div class="mb-3"><label>Status</label>
<select name="status" class="form-select">
<option value="Negeri" <?= $p['status']=='Negeri'?'selected':'' ?>>Negeri</option>
<option value="Swasta" <?= $p['status']=='Swasta'?'selected':'' ?>>Swasta</option>
</select></div>
<div class="mb-3"><label>Alamat</label><input type="text" name="alamat" class="form-control" value="<?= $p['alamat'] ?>"></div>
<div class="mb-3"><label>Desa</label><input type="text" name="desa" class="form-control" value="<?= $p['desa'] ?>"></div>
<div class="mb-3"><label>Kecamatan</label><input type="text" name="kecamatan" class="form-control" value="<?= $p['kecamatan'] ?>"></div>
<div class="row">
<div class="col mb-3"><label>Paket A L</label><input type="number" name="paket_a_l" class="form-control" value="<?= $p['paket_a_l'] ?>"></div>
<div class="col mb-3"><label>Paket A P</label><input type="number" name="paket_a_p" class="form-control" value="<?= $p['paket_a_p'] ?>"></div>
<div class="col mb-3"><label>Paket B L</label><input type="number" name="paket_b_l" class="form-control" value="<?= $p['paket_b_l'] ?>"></div>
<div class="col mb-3"><label>Paket B P</label><input type="number" name="paket_b_p" class="form-control" value="<?= $p['paket_b_p'] ?>"></div>
<div class="col mb-3"><label>Paket C L</label><input type="number" name="paket_c_l" class="form-control" value="<?= $p['paket_c_l'] ?>"></div>
<div class="col mb-3"><label>Paket C P</label><input type="number" name="paket_c_p" class="form-control" value="<?= $p['paket_c_p'] ?>"></div>
</div>
<button type="submit" name="save_pd" class="btn btn-primary">Simpan</button>
<a href="admin_tk.php" class="btn btn-secondary">Kembali</a>
</form>
<?php } ?>

<!-- ===== LIST DATA ===== -->
<?php if(!$action){ ?>

<h4 class="fw-bold text-success mt-4 mb-3">Data Taman Kanak-Kanak (TK)</h4>
<a href="?action=add_tk" class="btn btn-success mb-2">Tambah TK</a>
<div class="table-responsive">
<table class="table table-bordered table-striped align-middle">
<thead class="table-success text-center">
<tr>
<th>No</th><th>Nama Sekolah</th><th>Status</th><th>Alamat</th><th>Desa</th><th>Kecamatan</th><th>TKA L</th><th>TKA P</th><th>TKB L</th><th>TKB P</th><th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$tk = mysqli_query($conn, "SELECT * FROM tk ORDER BY nama_sekolah ASC");
$no=1;
while($t=mysqli_fetch_assoc($tk)){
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
<a href="?action=edit_tk&id=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?action=delete_tk&id=<?= $t['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
</td>
</tr>
<?php $no++; } ?>
</tbody>
</table>
</div>

<h4 class="fw-bold text-primary mt-5 mb-3">Data PAUD/DIKMAS</h4>
<a href="?action=add_pd" class="btn btn-primary mb-2">Tambah PAUD/DIKMAS</a>
<div class="table-responsive">
<table class="table table-bordered table-striped align-middle">
<thead class="table-primary text-center">
<tr>
<th>No</th><th>Nama Lembaga</th><th>Bentuk</th><th>Status</th><th>Alamat</th><th>Desa</th><th>Kecamatan</th><th>Paket A L</th><th>Paket A P</th><th>Paket B L</th><th>Paket B P</th><th>Paket C L</th><th>Paket C P</th><th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$pd = mysqli_query($conn, "SELECT * FROM paud_dikmas ORDER BY nama_lembaga ASC");
$no=1;
while($p=mysqli_fetch_assoc($pd)){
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
<a href="?action=edit_pd&id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?action=delete_pd&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
</td>
</tr>
<?php $no++; } ?>
</tbody>
</table>
</div>
<?php } ?>

</main>
<?php include('../include/admin_footer.php'); ?>
