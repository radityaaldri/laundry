<?php
include '../../koneksi.php';
session_start();

/* ===============================
   CEK LOGIN ADMIN
================================ */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$id = $_GET['id'] ?? '';

/* ===============================
   AMBIL DATA PELANGGAN + USER
================================ */
$query = mysqli_query($conn, "
    SELECT 
        p.id,
        p.no_hp,
        p.alamat,
        u.nama
    FROM pelanggan p
    JOIN users u ON p.id_user = u.id
    WHERE p.id = '$id'
");

$d = mysqli_fetch_assoc($query);

if (!$d) {
    die("Data pelanggan tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pelanggan</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f6fa;
    margin: 0;
}
.header {
    background: #007bff;
    padding: 15px;
    color: white;
    font-size: 22px;
    text-align: center;
    font-weight: bold;
}
.container {
    width: 450px;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.15);
}
label {
    font-size: 15px;
    font-weight: bold;
}
input, textarea {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
    font-size: 15px;
}
input[readonly] {
    background: #e9ecef;
    cursor: not-allowed;
}
textarea {
    resize: none;
    height: 80px;
}
.btn-update {
    width: 100%;
    padding: 10px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}
.btn-update:hover {
    background: #218838;
}
.btn-kembali {
    display: block;
    margin-top: 10px;
    text-align: center;
    padding: 10px;
    background: #6c757d;
    color: white;
    border-radius: 6px;
    text-decoration: none;
}
.btn-kembali:hover {
    background: #5a6268;
}
</style>
</head>

<body>

<div class="header">Edit Pelanggan</div>

<div class="container">

<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $d['id']; ?>">

    <label>Nama</label>
    <input type="text" value="<?= htmlspecialchars($d['nama']); ?>" readonly>

    <label>No HP</label>
    <input type="text" name="no_hp" value="<?= htmlspecialchars($d['no_hp']); ?>" required>

    <label>Alamat</label>
    <textarea name="alamat" required><?= htmlspecialchars($d['alamat']); ?></textarea>

    <button type="submit" class="btn-update">Update</button>
</form>

<a href="index.php" class="btn-kembali">← Kembali</a>

</div>

</body>
</html>
