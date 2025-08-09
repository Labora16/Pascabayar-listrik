<?php
include '../config/koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "UPDATE tagihan SET status='Lunas' WHERE id_tagihan=$id");
header("Location: tagihan.php");
?>
<link rel="stylesheet" href="../assets/css/style.css">