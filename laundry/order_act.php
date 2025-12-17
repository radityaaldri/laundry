<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    die("Error: Anda belum login sebagai user");
}

$user_id = $_SESSION['user_id'];

$id_paket = $_POST['id_paket'] ?? null;
$berat    = $_POST['berat'] ?? null;
$catatan  = $_POST['catatan'] ?? '';
$tanggal  = date("Y-m-d");

if (!$id_paket || !$berat) {
    die("Error: Data order tidak lengkap");
}

/* optional: ambil harga jika mau ditampilkan, tidak disimpan */
$qPaket = mysqli_query($conn, "
    SELECT harga 
    FROM paket 
    WHERE id_paket='$id_paket'
");

$paket = mysqli_fetch_assoc($qPaket);

if (!$paket) {
    die("Error: Paket tidak ditemukan");
}

/* SIMPAN ORDER TANPA KOLOM total */
$query = "
    INSERT INTO cucian 
    (id_user, id_paket, tanggal_masuk, berat, catatan, status)
    VALUES 
    ('$user_id','$id_paket','$tanggal','$berat','$catatan','Proses')
";

if (mysqli_query($conn, $query)) {
    echo "
    <script>
        alert('Order berhasil dibuat!');
        window.location='tracking.php';
    </script>
    ";
} else {
    die('Error Query: ' . mysqli_error($conn));
}
?>
