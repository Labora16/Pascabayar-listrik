<?php
session_start();
include '../config/koneksi.php';
include '../templates/header.php';
include '../templates/sidebar.php';

// Ambil semua tagihan
$data = mysqli_query($conn, "
    SELECT t.*, p.nama, g.bulan, g.tahun 
    FROM tagihan t 
    JOIN penggunaan g ON t.id_penggunaan = g.id_penggunaan 
    JOIN pelanggan p ON g.id_pelanggan = p.id_pelanggan
");

// Penggunaan yang belum ada tagihan
$belum = mysqli_query($conn, "
    SELECT g.*, p.nama 
    FROM penggunaan g 
    JOIN pelanggan p ON g.id_pelanggan = p.id_pelanggan
    WHERE g.id_penggunaan NOT IN (SELECT id_penggunaan FROM tagihan)
");
?>

<div class="container-fluid">
    <h3 class="mb-4">💰 Data Tagihan Listrik</h3>

    <!-- Penggunaan belum ditagihkan -->
    <div class="card mb-4">
        <div class="card-header bg-warning">Belum Ditagihkan</div>
        <div class="card-body">
            <ul>
                <?php while ($g = mysqli_fetch_assoc($belum)) { ?>
                    <li>
                        <?= $g['nama'] ?> - <?= $g['bulan'].' '.$g['tahun'] ?>
                        <a href="?generate=<?= $g['id_penggunaan'] ?>" class="btn btn-sm btn-outline-primary ms-2" onclick="return confirm('Generate tagihan?')">
                            Generate Tagihan
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>

    <!-- Tabel Tagihan -->
    <div class="card">
        <div class="card-header bg-secondary text-white">Daftar Tagihan</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th><th>Nama</th><th>Bulan</th><th>Tahun</th>
                        <th>Meter</th><th>Total Bayar</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while ($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['bulan'] ?></td>
                        <td><?= $row['tahun'] ?></td>
                        <td><?= $row['jumlah_meter'] ?> kWh</td>
                        <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                        <td>
                            <?php if ($row['status'] == 'Lunas') {
                                echo "<span class='badge bg-success'>Lunas</span>";
                            } else {
                                echo "<span class='badge bg-danger'>Belum Bayar</span>";
                            } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>
