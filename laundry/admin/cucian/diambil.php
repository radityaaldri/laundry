<?php
include '../../koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

$q = mysqli_query($conn, "
    SELECT 
        c.id,
        c.id_user,
        c.id_paket,
        c.berat,
        p.harga
    FROM cucian c
    JOIN paket p ON c.id_paket = p.id_paket
    WHERE c.id = '$id'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    header("Location: index.php");
    exit;
}

$id_user  = $data['id_user'];
$id_paket = $data['id_paket'];
$berat    = $data['berat'];
$harga    = $data['harga'];
$total    = $berat * $harga;

$qPelanggan = mysqli_query($conn, "
    SELECT id FROM pelanggan WHERE id_user = '$id_user'
");

$p = mysqli_fetch_assoc($qPelanggan);

if (!$p) {
    die("Pelanggan tidak ditemukan");
}

$id_pelanggan = $p['id'];

mysqli_query($conn, "
    UPDATE cucian 
    SET status='Diambil'
    WHERE id='$id'
");

mysqli_query($conn, "
    INSERT INTO transaksi 
        (id_pelanggan, id_paket, tanggal, berat, total)
    VALUES
        ('$id_pelanggan', '$id_paket', NOW(), '$berat', '$total')
");

header("Location: index.php?success=1");
exit;
?>
