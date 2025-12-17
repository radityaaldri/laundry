<?php
// admin/paket/tambah_aksi.php
include '../../koneksi.php';
session_start();

if (!isset($_POST['submit'])) {
    header("Location: tambah.php");
    exit;
}

// Ambil dan bersihkan input
$nama_paket = isset($_POST['nama_paket']) ? trim($_POST['nama_paket']) : '';
$harga      = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;
$durasi     = isset($_POST['durasi']) ? (int)$_POST['durasi'] : 1;
$gambar     = isset($_POST['gambar']) ? trim($_POST['gambar']) : null;

// validasi sederhana
if ($nama_paket === '' || $harga < 0 || $durasi < 1) {
    echo "<script>alert('Data tidak valid'); window.history.back();</script>";
    exit;
}

// escape untuk keamanan
$nama_paket_safe = mysqli_real_escape_string($conn, $nama_paket);
$gambar_safe = $gambar !== null ? mysqli_real_escape_string($conn, $gambar) : null;

// INSERT dengan menyebutkan kolom secara eksplisit (PENTING)
if ($gambar_safe !== null && $gambar_safe !== '') {
    $sql = "INSERT INTO paket (nama_paket, harga, durasi, gambar) 
            VALUES ('$nama_paket_safe', $harga, $durasi, '$gambar_safe')";
} else {
    $sql = "INSERT INTO paket (nama_paket, harga, durasi) 
            VALUES ('$nama_paket_safe', $harga, $durasi)";
}

$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: index.php");
    exit;
} else {
    // debug: tampilkan error db (hapus di production)
    echo "Error: " . mysqli_error($conn);
}
