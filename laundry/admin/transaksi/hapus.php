<?php
include '../../koneksi.php';
session_start();

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM transaksi WHERE id='$id'");
header("location: index.php");
exit;
?>
