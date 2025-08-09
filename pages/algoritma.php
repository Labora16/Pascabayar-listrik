<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit;
}

$angka = [];
$hasil_sort = [];
$hasil_search = null;

if (isset($_POST['proses'])) {
    $angka = explode(",", $_POST['angka']); // input: 70,90,50
    $angka = array_map('intval', $angka);
    sort($angka);
    $hasil_sort = $angka;

    if (!empty($_POST['cari'])) {
        $dicari = intval($_POST['cari']);
        $hasil_search = in_array($dicari, $angka) ? "Angka ditemukan" : "Angka tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Algoritma Sorting & Searching</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<h2>Algoritma Sorting & Searching</h2>
<a href="dashboard.php">Kembali</a>

<form method="POST">
    <label>Masukkan Angka (pisahkan dengan koma):</label>
    <input type="text" name="angka" required>

    <label>Angka yang Dicari:</label>
    <input type="text" name="cari">

    <button name="proses">Proses</button>
</form>

<?php if (!empty($hasil_sort)) { ?>
    <h4>Hasil Sorting:</h4>
    <?= implode(", ", $hasil_sort) ?>
<?php } ?>

<?php if ($hasil_search !== null) { ?>
    <h4>Hasil Pencarian:</h4>
    <?= $hasil_search ?>
<?php } ?>
</body>
</html>
