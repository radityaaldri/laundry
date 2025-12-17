<?php
include '../../koneksi.php';

$id     = $_POST['id'];
$nama   = $_POST['nama_paket'];
$harga  = $_POST['harga'];

mysqli_query($conn, "UPDATE paket SET 
    nama_paket='$nama',
    harga='$harga'
    WHERE id_paket='$id'
");

header("Location: index.php");
exit();
?>
