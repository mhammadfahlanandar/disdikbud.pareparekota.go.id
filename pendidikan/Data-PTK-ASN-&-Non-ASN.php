<?php
include('../include/header.php'); // Header umum
include('../include/config.php'); // Koneksi database
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Guru ASN dan Non ASN Kota Parepare 2025</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to bottom right, #e3f2fd, #f8faff);
      font-family: 'Poppins', sans-serif;
      padding-top: 90px;
    }

    h2 {
      color: #004aad;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    h5 {
      color: #555;
      font-weight: 500;
    }

    /* Card utama */
    .data-card {
      background: #fff;
      border-radius: 15px;
      padding: 30px 40px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Tabel */
    table {
      border-collapse: collapse;
      border-radius: 10px;
      overflow: hidden;
      background: white;
    }

    th {
      background: linear-gradient(90deg, #007bff, #00bcd4);
      color: white;
      text-align: center;
      font-weight: 600;
      vertical-align: middle;
    }

    td {
      text-align: center;
      vertical-align: middle;
    }

    tr:hover {
      background-color: #f1f7ff;
      transition: 0.3s;
    }

    .total-row {
      background-color: #e8f5e9;
      font-weight: bold;
    }

    /* Deskripsi */
    .desc {
      color: #444;
      font-size: 1rem;
      margin-top: 10px;
      margin-bottom: 35px;
      line-height: 1.6;
    }

    /* Tombol kembali */
    .btn-back {
      background: linear-gradient(135deg, #007bff, #00bcd4);
      color: #fff;
      border-radius: 30px;
      padding: 10px 25px;
      font-weight: 600;
      transition: all 0.3s ease;
      border: none;
    }

    .btn-back i {
      margin-right: 6px;
    }

    .btn-back:hover {
      background: linear-gradient(135deg, #00bcd4, #007bff);
      transform: scale(1.05);
      color: #fff;
    }

    /* Responsif */
    @media (max-width: 768px) {
      .data-card {
        padding: 20px;
      }

      h2 {
        font-size: 1.5rem;
      }

      table {
        font-size: 0.9rem;
      }
    }
  </style>
</head>

<body>
  <main class="container mb-5">
    <div class="data-card">
      <h2 class="text-center">DATA GURU ASN DAN NON ASN</h2>
      <h5 class="text-center mb-4">KOTA PAREPARE - TAHUN 2025</h5>

      <p class="desc text-center">
        Halaman ini menampilkan data rekapitulasi jumlah tenaga pendidik (Guru ASN dan Non ASN)
        di seluruh jenjang pendidikan di Kota Parepare, meliputi jenjang TK, SD, dan SMP.
        Data ini digunakan sebagai dasar perencanaan dan evaluasi terhadap pemerataan tenaga pendidik
        di lingkungan Dinas Pendidikan dan Kebudayaan Kota Parepare.
      </p>

      <div class="table-responsive mt-4">
        <table class="table table-bordered align-middle">
          <thead>
            <tr>
              <th rowspan="2">NO</th>
              <th rowspan="2">STATUS</th>
              <th colspan="3">JENJANG SEKOLAH</th>
              <th rowspan="2">JUMLAH</th>
            </tr>
            <tr>
              <th>TK</th>
              <th>SD</th>
              <th>SMP</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM data_asn ORDER BY id ASC");
            $no = 1;

            $total_tk = $total_sd = $total_smp = $total_all = 0;

            while ($row = mysqli_fetch_assoc($query)) {
                $jumlah = $row['tk'] + $row['sd'] + $row['smp'];
                $total_tk += $row['tk'];
                $total_sd += $row['sd'];
                $total_smp += $row['smp'];
                $total_all += $jumlah;

                echo "<tr>
                        <td>{$no}</td>
                        <td>" . htmlspecialchars($row['status']) . "</td>
                        <td>{$row['tk']}</td>
                        <td>{$row['sd']}</td>
                        <td>{$row['smp']}</td>
                        <td>{$jumlah}</td>
                      </tr>";
                $no++;
            }
            ?>
            <tr class="total-row">
              <td colspan="2">JUMLAH</td>
              <td><?= $total_tk ?></td>
              <td><?= $total_sd ?></td>
              <td><?= $total_smp ?></td>
              <td><?= $total_all ?></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="text-center mt-4">
        <a href="/DISDIKBUD/pendidikan/data-sekolah.php" class="btn-back">
          <i class="bi bi-arrow-left-circle"></i> Kembali ke Beranda
        </a>
      </div>
    </div>
  </main>

</body>
</html>

<?php include('../include/footer.php'); ?>
