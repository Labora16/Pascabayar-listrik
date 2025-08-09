<?php
include '../config/koneksi.php';
include '../templates/header.php';
include '../templates/sidebar.php';

// Ambil data pelanggan + akun login
$data = mysqli_query($conn, "
    SELECT p.*, u.username 
    FROM pelanggan p 
    LEFT JOIN pengguna u ON p.id_pengguna = u.id_pengguna
");

// Tambah pelanggan + akun login
if (isset($_POST['tambah'])) {
    $nama     = $_POST['nama'];
    $alamat   = $_POST['alamat'];
    $no_meter = $_POST['no_meter'];
    $daya     = $_POST['daya'];
    $password = $_POST['password'];

    // Simpan akun login (username = nama, password = dari input)
    mysqli_query($conn, "INSERT INTO pengguna (username, password, level) 
                         VALUES ('$nama', '$password', 'pelanggan')");
    $id_pengguna = mysqli_insert_id($conn);

    // Simpan ke tabel pelanggan
    mysqli_query($conn, "INSERT INTO pelanggan (id_pengguna, nama, alamat, no_meter, daya) 
                         VALUES ('$id_pengguna','$nama','$alamat','$no_meter','$daya')");

    header("Location: pelanggan.php");
    exit;
}

// Hapus pelanggan & akun login
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $get = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_pengguna FROM pelanggan WHERE id_pelanggan=$id"));

    if ($get) {
        mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan=$id");
        mysqli_query($conn, "DELETE FROM pengguna WHERE id_pengguna=" . $get['id_pengguna']);
    }

    header("Location: pelanggan.php");
    exit;
}
?>

<div class="container-fluid">
    <h3 class="mb-4">📋 Data Pelanggan</h3>

    <!-- Form Input -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Tambah Pelanggan</div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="text" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>No Meter</label>
                    <input type="text" name="no_meter" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Daya (Watt)</label>
                    <select name="daya" class="form-select" required>
                        <?php
                        $tarif = mysqli_query($conn, "SELECT daya FROM tarif");
                        while ($t = mysqli_fetch_assoc($tarif)) {
                            echo "<option value='{$t['daya']}'>{$t['daya']} Watt</option>";
                        }
                        ?>
                    </select>
                </div>
                <button name="tambah" class="btn btn-success">+ Tambah</button>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-header bg-secondary text-white">Daftar Pelanggan</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th><th>Nama</th><th>Alamat</th><th>No Meter</th><th>Daya</th><th>Akun Login</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while ($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['alamat'] ?></td>
                        <td><?= $row['no_meter'] ?></td>
                        <td><?= $row['daya'] ?></td>
                        <td><?= $row['username'] ?? '-' ?></td>
                        <td>
                            <a href="?hapus=<?= $row['id_pelanggan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>
