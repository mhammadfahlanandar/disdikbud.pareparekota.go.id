<?php
include '../include/header.php';
include '../db.php'; // koneksi database
?>

<style>
/* ===== STRUKTUR ORGANISASI ===== */
.struktur-wrapper {
  background: linear-gradient(#f8faff, #eef3ff);
  padding: 60px 20px;
  font-family: 'Poppins', sans-serif;
}

.struktur-wrapper h2 {
  font-weight: 700;
  color: #002b5b;
  margin-bottom: 50px;
  text-transform: uppercase;
  text-align: center;
  line-height: 1.5;
}

/* ===== LEVEL (Setiap Tingkatan) ===== */
.level {
  display: flex;
  justify-content: center;
  align-items: stretch;
  gap: 40px;
  flex-wrap: wrap;
  margin-bottom: 50px;
  position: relative;
}

/* ===== BOX (Setiap Orang/Jabatan) ===== */
.box {
  background: #fff;
  border-radius: 15px;
  padding: 20px;
  text-align: center;
  width: 240px;
  transition: all 0.3s ease;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
  border: 1px solid #e0e7ff;
  overflow: hidden;
  word-wrap: break-word;
}

.box:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

/* Foto */
.box img {
  width: 120px;
  height: 120px;
  object-fit: contain;
  background: #f0f4ff;
  border-radius: 10px;
  margin: 15px 0;
  border: 3px solid #ccd9ff;
  padding: 3px;
}

/* Teks dalam box */
.box h5 {
  color: #003366;
  font-weight: 700;
  font-size: 1rem;
  margin-bottom: 8px;
  min-height: 45px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.box h4 {
  color: #002b5b;
  font-weight: 600;
  font-size: 1rem;
  margin-bottom: 5px;
  min-height: 30px;
}

.box p {
  font-size: 0.9rem;
  color: #555;
  margin: 0;
  line-height: 1.4;
  min-height: 25px;
}

.no-photo {
  background: #f0f4ff;
  color: #003366;
  font-style: italic;
}

/* ===== GARIS PENGHUBUNG ANTAR LEVEL ===== */
.connector {
  width: 3px;
  height: 50px;
  background: #003366;
  margin: 0 auto 50px;
  border-radius: 2px;
}

/* ===== TOMBOL UNDUH EXCEL ===== */
.excel-link-bottom {
  margin-top: 50px;
}

.btn-excel {
  display: inline-block;
  background: #006400;
  color: white;
  padding: 12px 28px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  font-size: 0.95rem;
  transition: background 0.3s ease;
}

.btn-excel:hover {
  background: #004d00;
}

.excel-desc {
  color: #333;
  margin-top: 15px;
  font-size: 0.95rem;
  font-style: italic;
}

/* ===== RESPONSIVE DESIGN ===== */

/* Tablet */
@media (max-width: 992px) {
  .level {
    gap: 25px;
  }
  .box {
    width: 200px;
    padding: 15px;
  }
  .box img {
    width: 100px;
    height: 100px;
  }
}

/* Mobile */
@media (max-width: 600px) {
  .struktur-wrapper {
    padding: 40px 10px;
  }
  .struktur-wrapper h2 {
    font-size: 1.3rem;
    margin-bottom: 35px;
  }
  .level {
    flex-direction: column;
    align-items: center;
    gap: 20px;
    margin-bottom: 40px;
  }
  .box {
    width: 90%;
    max-width: 320px;
    padding: 15px;
  }
  .connector {
    width: 2px;
    height: 35px;
  }
}
</style>

<section class="struktur-wrapper">
  <div class="container text-center" data-aos="fade-up">
    <h2>
      STRUKTUR ORGANISASI<br>
      DINAS PENDIDIKAN DAN KEBUDAYAAN<br>
      KOTA PAREPARE
    </h2>

    <?php
    // Ambil semua level secara berurutan
    $get_levels = $conn->query("SELECT DISTINCT level FROM struktur_organisasi ORDER BY level ASC");

    while ($level_row = $get_levels->fetch_assoc()) {
        $level = $level_row['level'];
        echo "<div class='level level-$level'>";

        $get_people = $conn->query("SELECT * FROM struktur_organisasi WHERE level = '$level' ORDER BY id ASC");
        while ($person = $get_people->fetch_assoc()) {
            $nama = htmlspecialchars($person['nama'] ?? '');
            $jabatan = htmlspecialchars($person['jabatan'] ?? '');
            $pangkat = htmlspecialchars($person['pangkat'] ?? '');
            $foto = htmlspecialchars($person['foto'] ?? '');
            $keterangan = htmlspecialchars($person['keterangan'] ?? '');

            // Cek path foto
            if ($foto) {
                if (strpos($foto, 'img/') === 0) {
                    $foto_path = '../' . $foto;
                } else {
                    $foto_path = '../img/' . $foto;
                }

                echo "
                <div class='box shadow'>
                    <h5>$jabatan</h5>
                    <img src='$foto_path' alt='$jabatan'>
                    <h4>$nama</h4>
                    <p>$pangkat</p>
                </div>
                ";
            } else {
                echo "
                <div class='box no-photo shadow'>
                    <h5>$jabatan</h5>
                    <p>$keterangan</p>
                </div>
                ";
            }
        }

        echo "</div><div class='connector'></div>";
    }
    ?>

    <!-- ===== TOMBOL UNDUH EXCEL ===== -->
    <div class='excel-link-bottom mt-4' data-aos='fade-up'>
      <?php
      // cek dua kemungkinan lokasi file
      $file_paths = ['../file/STRUKTUR_2024.xlsx', '../admin/file/STRUKTUR_2024.xlsx'];
      $found = false;

      foreach ($file_paths as $path) {
          if (file_exists($path)) {
              echo "<a href='$path' class='btn-excel' download>📂 Unduh Data Struktur (Excel)</a>";
              echo "<p class='excel-desc'>
              Untuk melihat struktur organisasi secara lengkap dan rinci,
              silakan unduh file struktur dalam format Excel melalui tautan di atas.
              </p>";
              $found = true;
              break;
          }
      }

      if (!$found) {
          echo "<p class='text-danger fw-semibold mt-3'>
          ⚠️ File struktur Excel belum tersedia atau belum diunggah. Silakan hubungi administrator untuk memperbaruinya.
          </p>";
      }
      ?>
    </div>
  </div>
</section>

<?php include '../include/footer.php'; ?>
