<?php
include '../db.php';

$id = $_POST['id'];
$nama = mysqli_real_escape_string($conn, $_POST['nama']);

if (!empty($_FILES['foto']['name'])) {
  $targetDir = "../img/";
  $fileName = time() . "_" . basename($_FILES["foto"]["name"]);
  $targetFile = $targetDir . $fileName;

  if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
    $fotoPath = "img/" . $fileName;
    $query = "UPDATE struktur_organisasi SET nama='$nama', foto='$fotoPath' WHERE id=$id";
  }
} else {
  $query = "UPDATE struktur_organisasi SET nama='$nama' WHERE id=$id";
}

if (mysqli_query($conn, $query)) {
  echo "<script>alert('Data berhasil diperbarui!'); window.location.href='admin_struktur.php';</script>";
} else {
  echo "Error: " . mysqli_error($conn);
}
?>
