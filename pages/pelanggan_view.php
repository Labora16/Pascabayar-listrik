<?php
session_start();
include '../config/koneksi.php';
if ($_SESSION['level'] != 'pelanggan') {
    header("Location: ../index.php");
    exit;
}

// Ambil data pelanggan dari user yang login
$id_user = $_SESSION['id_user'];
$pelanggan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_user = $id_user"));

// Ambil tagihan berdasarkan id_pelanggan
$tagihan = mysqli_query($conn, "
    SELECT t.*, p.bulan, p.tahun 
    FROM tagihan t 
    JOIN penggunaan p ON t.id_penggunaan = p.id_penggunaan 
    WHERE p.id_pelanggan = ".$pelanggan['id_pelanggan']."
");
?>
<link rel="stylesheet" href="../assets/css/style.css">
<h2>Selamat Datang, <?= $pelanggan['nama'] ?>!</h2>
<p><a href="../logout.php">Logout</a></p>

<h3>Daftar Tagihan Listrik Anda</h3>
<table border="1">
    <tr>
        <th>No</th><th>Bulan</th><th>Tahun</th>
        <th>Jumlah Meter</th><th>Total Bayar</th><th>Status</th>
    </tr>
    <?php $no=1; while ($row = mysqli_fetch_assoc($tagihan)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['bulan'] ?></td>
        <td><?= $row['tahun'] ?></td>
        <td><?= $row['jumlah_meter'] ?></td>
        <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
        <td><?= $row['status'] ?></td>
    </tr>
    <?php } ?>
</table>
