<?php
// edit_asn.php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

include '../include/config.php'; // koneksi database

// Cek apakah id ada di URL
if(!isset($_GET['id'])){
    header("Location: admin_data_asn.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data ASN/Guru dari database
$sql = "SELECT * FROM data_asn WHERE id = $id";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){
    echo "Data tidak ditemukan!";
    exit;
}

$data = mysqli_fetch_assoc($result);

// Proses update data
if(isset($_POST['update'])){
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $tk = intval($_POST['tk']);
    $sd = intval($_POST['sd']);
    $smp = intval($_POST['smp']);
    $jumlah = $tk + $sd + $smp;

    $update_sql = "UPDATE data_asn SET 
        status='$status', tk=$tk, sd=$sd, smp=$smp, jumlah=$jumlah
        WHERE id=$id";

    if(mysqli_query($conn, $update_sql)){
        header("Location: admin_data_asn.php?success=1");
        exit;
    } else {
        $error = "Gagal update data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Data ASN/Guru</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Edit Data ASN/Guru</h2>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form action="" method="POST">
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <input type="text" name="status" id="status" class="form-control" value="<?= htmlspecialchars($data['status']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="tk" class="form-label">TK</label>
            <input type="number" name="tk" id="tk" class="form-control" value="<?= $data['tk'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="sd" class="form-label">SD</label>
            <input type="number" name="sd" id="sd" class="form-control" value="<?= $data['sd'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="smp" class="form-label">SMP</label>
            <input type="number" name="smp" id="smp" class="form-control" value="<?= $data['smp'] ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
        <a href="admin_data_asn.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
