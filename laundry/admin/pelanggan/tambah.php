<?php
include '../../koneksi.php';
session_start();

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "INSERT INTO pelanggan VALUES ('', '$nama', '$no_hp', '$alamat')");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pelanggan</title>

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
        text-align: center;
        font-size: 22px;
        font-weight: bold;
    }

    .container {
        width: 90%;
        max-width: 500px;
        margin: 30px auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 1px 6px rgba(0,0,0,0.15);
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    input, textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-bottom: 15px;
        font-size: 14px;
    }

    textarea {
        resize: vertical;
        height: 80px;
    }

    .btn-simpan {
        background: #28a745;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
    }
    .btn-simpan:hover {
        background: #218838;
    }

    .btn-kembali {
        display: inline-block;
        margin-top: 15px;
        text-decoration: none;
        background: #6c757d;
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 14px;
    }
    .btn-kembali:hover {
        background: #5a6268;
    }

</style>
</head>

<body>

<div class="header">Tambah Pelanggan</div>

<div class="container">

    <form method="post">
        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>No HP</label>
        <input type="text" name="no_hp" required>

        <label>Alamat</label>
        <textarea name="alamat" required></textarea>

        <button type="submit" name="simpan" class="btn-simpan">Simpan</button>
    </form>

    <a href="index.php" class="btn-kembali">Kembali</a>

</div>

</body>
</html>
