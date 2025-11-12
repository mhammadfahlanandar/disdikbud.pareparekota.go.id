<?php include "include/header.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Pengaduan | Disdikbud Parepare</title>

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: #f0f4ff;
  margin: 0;
  padding: 0;
  color: #333;
}

/* ===== JARAK DARI HEADER ===== */
header {
  margin-bottom: 80px;
}

/* ===== SECTION ===== */
.pengaduan-section {
  width: 100%;
  max-width: 700px;
  margin: 80px auto 60px auto; /* margin-top ditambah */
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 6px 25px rgba(0,0,0,0.08);
  padding: 60px 40px 40px 40px;
}

/* ===== JUDUL HALAMAN ===== */
.page-title {
  text-align: center;
  font-size: 32px;
  font-weight: bold;
  color: #004aad;
  margin-bottom: 10px;
}

p.subtext {
  text-align: center;
  color: #555;
  font-size: 15px;
  margin-bottom: 30px;
}

/* ===== FORM ===== */
form {
  display: flex;
  flex-direction: column;
  gap: 18px;
}

label {
  font-weight: 600;
  color: #004aad;
}

input, textarea {
  width: 100%;
  padding: 14px;
  border: 1.5px solid #cfd6e1;
  border-radius: 8px;
  font-size: 15px;
  transition: border 0.2s, box-shadow 0.2s;
}

input:focus, textarea:focus {
  border-color: #004aad;
  box-shadow: 0 0 6px rgba(0, 74, 173, 0.3);
  outline: none;
}

textarea {
  min-height: 140px;
  resize: vertical;
}

/* ===== BUTTON ===== */
button {
  background: #004aad;
  color: #fff;
  padding: 14px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #003a88;
  transform: translateY(-2px);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 600px) {
  .pengaduan-section {
    padding: 25px;
    margin-top: 60px;
  }

  .page-title {
    font-size: 28px;
  }
}
</style>
</head>

<body>

<main class="pengaduan-section">
  <div class="page-title">Form Pengaduan Masyarakat</div>
  <p class="subtext">Silakan isi formulir di bawah ini untuk menyampaikan saran, keluhan, atau masukan Anda.</p>

  <form id="formPengaduan">
    <label for="nama">Nama Lengkap</label>
    <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="Masukkan email aktif" required>

    <label for="pesan">Isi Pengaduan</label>
    <textarea id="pesan" name="pesan" placeholder="Tulis pengaduan Anda di sini..." required></textarea>

    <button type="submit">📩 Kirim ke WhatsApp</button>
  </form>
</main>

<script>
// === Kirim Form ke WhatsApp ===
document.getElementById("formPengaduan").addEventListener("submit", function(e) {
  e.preventDefault();

  const nama = document.getElementById("nama").value.trim();
  const email = document.getElementById("email").value.trim();
  const pesan = document.getElementById("pesan").value.trim();

  // Nomor WhatsApp tujuan (format internasional tanpa +)
  const nomor = "6285796348159";

  // Format pesan WhatsApp lebih rapi
  const text = `*Form Pengaduan Disdikbud Parepare*\n\n` +
               `👤 *Nama:* ${nama}\n` +
               `📧 *Email:* ${email}\n` +
               `💬 *Pesan:*\n${pesan}`;

  const url = `https://wa.me/${nomor}?text=${encodeURIComponent(text)}`;
  window.open(url, "_blank");
});
</script>

<?php include "include/footer.php"; ?>

</body>
</html>
