<?php
// admin_data_asn.php
include("../include/admin_header.php"); // header admin (sidebar + navbar)
include("../include/config.php");

// Ambil data ASN/Guru dari database
$query = "SELECT * FROM data_asn ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<div class="main-content container-fluid">
    <h2 class="text-center mb-1" style="color:#004aad;">DATA ASN/GURU KOTA PAREPARE</h2>
    <h5 class="text-center mb-4">TAHUN 2025</h5>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-success">
                <tr>
                    <th rowspan="2">NO</th>
                    <th rowspan="2">STATUS</th>
                    <th colspan="3">JENJANG SEKOLAH</th>
                    <th rowspan="2">JUMLAH</th>
                    <th rowspan="2">AKSI</th>
                </tr>
                <tr>
                    <th>TK</th>
                    <th>SD</th>
                    <th>SMP</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total_tk = $total_sd = $total_smp = $total_jumlah = 0;
                while($row = mysqli_fetch_assoc($result)){
                    $jumlah = $row['tk'] + $row['sd'] + $row['smp'];
                    $total_tk += $row['tk'];
                    $total_sd += $row['sd'];
                    $total_smp += $row['smp'];
                    $total_jumlah += $jumlah;
                    echo "<tr>
                        <td>{$no}</td>
                        <td>".htmlspecialchars($row['status'])."</td>
                        <td>{$row['tk']}</td>
                        <td>{$row['sd']}</td>
                        <td>{$row['smp']}</td>
                        <td>{$jumlah}</td>
                        <td>
                            <a href='edit_asn.php?id={$row['id']}' class='btn btn-primary btn-sm'><i class='bi bi-pencil'></i> Edit</a>
                            <a href='hapus_asn.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus?\")'><i class='bi bi-trash'></i> Hapus</a>
                        </td>
                    </tr>";
                    $no++;
                }
                ?>
                <tr class="table-info fw-bold">
                    <td colspan="2">JUMLAH</td>
                    <td><?= $total_tk ?></td>
                    <td><?= $total_sd ?></td>
                    <td><?= $total_smp ?></td>
                    <td><?= $total_jumlah ?></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include("../include/admin_footer.php"); ?>
