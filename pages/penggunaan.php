<?php
include '../config/koneksi.php';
include '../templates/header.php';
include '../templates/sidebar.php';

$edit_mode = false;
$form = [
    'id_penggunaan' => '',
    'id_pelanggan' => '',
    'bulan' => '',
    'tahun' => '',
    'meter_awal' => '',
    'meter_akhir' => ''
];

// Ambil daftar pelanggan
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");

// Jika edit
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id_edit = $_GET['edit'];
    $get = mysqli_query($conn, "SELECT * FROM penggunaan WHERE id_penggunaan = $id_edit");
    if ($get && mysqli_num_rows($get) > 0) {
        $form = mysqli_fetch_assoc($get);
    }
}

// Update data penggunaan
if (isset($_POST['update'])) {
    $id_penggunaan = $_POST['id_penggunaan'];
    $id_pelanggan  = $_POST['id_pelanggan'];
    $bulan         = $_POST['bulan'];
    $tahun         = $_POST['tahun'];
    $awal          = $_POST['awal'];
    $akhir         = $_POST['akhir'];

    mysqli_query($conn, "UPDATE penggunaan 
                         SET id_pelanggan='$id_pelanggan', bulan='$bulan', tahun='$tahun', 
                             meter_awal='$awal', meter_akhir='$akhir' 
                         WHERE id_penggunaan=$id_penggunaan");
    header("Location: penggunaan.php");
    exit;
}

// Tambah data penggunaan
if (isset($_POST['tambah'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $bulan        = $_POST['bulan'];
    $tahun        = $_POST['tahun'];
    $awal         = $_POST['awal'];
    $akhir        = $_POST['akhir'];

    mysqli_query($conn, "INSERT INTO penggunaan (id_pelanggan, bulan, tahun, meter_awal, meter_akhir) 
                         VALUES ('$id_pelanggan', '$bulan', '$tahun', '$awal', '$akhir')");
    header("Location: penggunaan.php");
    exit;
}

// Hapus data penggunaan dan tagihan terkait
if (isset($_GET['hapus'])) {
    $id_penggunaan = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tagihan WHERE id_penggunaan=$id_penggunaan");
    mysqli_query($conn, "DELETE FROM penggunaan WHERE id_penggunaan=$id_penggunaan");
    header("Location: penggunaan.php");
    exit;
}

// Ambil data penggunaan + nama pelanggan
$data = mysqli_query($conn, "
    SELECT p.*, pl.nama 
    FROM penggunaan p 
    JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
");
?>

<div class="container-fluid">
    <h3 class="mb-4">⚡ Data Penggunaan Listrik</h3>

    <!-- Form Input/Edit -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <?= $edit_mode ? 'Edit Penggunaan' : 'Tambah Penggunaan' ?>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="id_penggunaan" value="<?= $form['id_penggunaan'] ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label>Pelanggan</label>
                    <select name="id_pelanggan" class="form-select" required>
                        <?php while ($row = mysqli_fetch_assoc($pelanggan)) { ?>
                            <option value="<?= $row['id_pelanggan'] ?>" 
                                <?= $row['id_pelanggan'] == $form['id_pelanggan'] ? 'selected' : '' ?>>
                                <?= $row['nama'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>Bulan</label>
                        <input type="text" name="bulan" class="form-control" value="<?= $form['bulan'] ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="<?= $form['tahun'] ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Meter Awal</label>
                        <input type="number" name="awal" class="form-control" value="<?= $form['meter_awal'] ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Meter Akhir</label>
                        <input type="number" name="akhir" class="form-control" value="<?= $form['meter_akhir'] ?>" required>
                    </div>
                </div>
                <button name="<?= $edit_mode ? 'update' : 'tambah' ?>" class="btn btn-<?= $edit_mode ? 'warning' : 'success' ?>">
                    <?= $edit_mode ? '💾 Simpan Perubahan' : '+ Tambah' ?>
                </button>
                <?php if ($edit_mode): ?>
                    <a href="penggunaan.php" class="btn btn-secondary ms-2">Batal</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-header bg-secondary text-white">Daftar Penggunaan</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th><th>Pelanggan</th><th>Bulan</th><th>Tahun</th>
                        <th>Awal</th><th>Akhir</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while ($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['bulan'] ?></td>
                        <td><?= $row['tahun'] ?></td>
                        <td><?= $row['meter_awal'] ?></td>
                        <td><?= $row['meter_akhir'] ?></td>
                        <td>
                            <a href="?edit=<?= $row['id_penggunaan'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="?hapus=<?= $row['id_penggunaan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>
