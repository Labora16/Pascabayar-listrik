<?php
session_start();
include '../config/koneksi.php';

// Cek apakah yang login pelanggan
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'pelanggan') {
    header("Location: ../index.php");
    exit;
}

// Ambil data pelanggan berdasarkan session user login
$id_user = $_SESSION['id_user'];
$pelanggan = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM pelanggan WHERE id_pengguna = $id_user
"));

// Proses bayar
if (isset($_GET['bayar'])) {
    $id_penggunaan = $_GET['bayar'];
    mysqli_query($conn, "UPDATE tagihan SET status='Lunas' WHERE id_penggunaan = $id_penggunaan");
    header("Location: pelanggan_dashboard.php");
    exit;
}

// Ambil data penggunaan & tagihan untuk pelanggan tersebut
$data = mysqli_query($conn, "
    SELECT g.id_penggunaan, g.bulan, g.tahun, g.meter_awal, g.meter_akhir, 
           (g.meter_akhir - g.meter_awal) AS jumlah_meter,
           t.total_bayar, t.status
    FROM penggunaan g
    JOIN tagihan t ON g.id_penggunaan = t.id_penggunaan
    WHERE g.id_pelanggan = " . $pelanggan['id_pelanggan'] . "
    ORDER BY g.tahun DESC, g.bulan DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pelanggan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .container {
            margin-top: 40px;
        }
        .card-header {
            background: #00cfff;
            color: white;
        }
        table th {
            background-color: #495057;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar simple -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand">Pascabayar Listrik</span>
            <div class="d-flex">
                <a class="nav-link text-white" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h3 class="mt-4"><i class="bi bi-person"></i> Selamat Datang, <?= $pelanggan['nama'] ?></h3>

        <div class="card mt-3">
            <div class="card-header">Informasi Pelanggan</div>
            <div class="card-body">
                <p><strong>Nama:</strong> <?= $pelanggan['nama'] ?></p>
                <p><strong>Alamat:</strong> <?= $pelanggan['alamat'] ?></p>
                <p><strong>No Meter:</strong> <?= $pelanggan['no_meter'] ?></p>
                <p><strong>Daya (Watt):</strong> <?= $pelanggan['daya'] ?></p>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">Riwayat Penggunaan & Tagihan</div>
            <div class="card-body p-0">
                <table class="table table-bordered table-striped m-0">
                    <thead>
                        <tr>
                            <th>Bulan</th><th>Tahun</th><th>Awal</th><th>Akhir</th>
                            <th>Meter</th><th>Total Bayar</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <td><?= $row['bulan'] ?></td>
                            <td><?= $row['tahun'] ?></td>
                            <td><?= $row['meter_awal'] ?></td>
                            <td><?= $row['meter_akhir'] ?></td>
                            <td><?= $row['jumlah_meter'] ?> kWh</td>
                            <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($row['status'] == 'Lunas') { ?>
                                    <span class="badge bg-success">Lunas</span>
                                <?php } else { ?>
                                    <a href="?bayar=<?= $row['id_penggunaan'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Bayar tagihan ini?')">Bayar</a>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if (mysqli_num_rows($data) == 0) { ?>
                        <tr><td colspan="7" class="text-center">Belum ada data tagihan</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
