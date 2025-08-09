<?php
session_start();
include '../config/koneksi.php';
include '../templates/header.php';
include '../templates/sidebar.php';

// Hitung jumlah data
$jml_pelanggan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pelanggan"));
$jml_penggunaan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM penggunaan"));
$jml_tagihan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tagihan"));
$jml_lunas = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tagihan WHERE status='Lunas'"));
$jml_belum = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tagihan WHERE status='Belum Bayar'"));
?>

<div class="container-fluid">
    <h3 class="mb-4">📊 Dashboard Admin</h3>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Pelanggan</h5>
                    <p class="card-text fs-3"><?= $jml_pelanggan ?></p>
                    <i class="bi bi-people fs-1"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Penggunaan</h5>
                    <p class="card-text fs-3"><?= $jml_penggunaan ?></p>
                    <i class="bi bi-lightning fs-1"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-secondary">
                <div class="card-body">
                    <h5 class="card-title">Total Tagihan</h5>
                    <p class="card-text fs-3"><?= $jml_tagihan ?></p>
                    <i class="bi bi-receipt fs-1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-3">
        <div class="col-md-6">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5 class="card-title">Tagihan Belum Bayar</h5>
                    <p class="card-text fs-3"><?= $jml_belum ?></p>
                    <i class="bi bi-exclamation-circle fs-1"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Tagihan Lunas</h5>
                    <p class="card-text fs-3"><?= $jml_lunas ?></p>
                    <i class="bi bi-check-circle fs-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>
