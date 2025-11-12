<?php
// === Konfigurasi dasar ===
$targetDir = "../file/";
$fileName = "STRUKTUR_2024.xlsx"; // Nama file tetap agar mudah diakses dari halaman tampilan
$targetFile = $targetDir . $fileName;

// === Pastikan folder "file/" tersedia ===
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// === Pastikan file dikirim ===
if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] != UPLOAD_ERR_OK) {
    echo "<script>alert('⚠️ Tidak ada file yang dipilih atau terjadi kesalahan upload!'); window.history.back();</script>";
    exit;
}

// === Validasi ekstensi file ===
$fileType = strtolower(pathinfo($_FILES['excel_file']['name'], PATHINFO_EXTENSION));
if ($fileType !== "xlsx") {
    echo "<script>alert('❌ Hanya file Excel dengan format .xlsx yang diperbolehkan!'); window.history.back();</script>";
    exit;
}

// === Validasi ukuran maksimal (opsional: 5MB) ===
if ($_FILES['excel_file']['size'] > 5 * 1024 * 1024) {
    echo "<script>alert('⚠️ Ukuran file terlalu besar! Maksimal 5 MB.'); window.history.back();</script>";
    exit;
}

// === Upload file ===
if (move_uploaded_file($_FILES['excel_file']['tmp_name'], $targetFile)) {
    echo "<script>alert('✅ File Excel berhasil diperbarui!'); window.location.href='admin_struktur.php';</script>";
} else {
    echo "<script>alert('❌ Gagal mengunggah file! Pastikan folder \"file/\" dapat ditulisi.'); window.history.back();</script>";
}
?>
