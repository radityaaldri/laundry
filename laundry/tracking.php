<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

$query = mysqli_query($conn, "
    SELECT c.*, p.nama_paket
    FROM cucian c
    JOIN paket p ON c.id_paket = p.id_paket
    WHERE c.id_user = '$id_user'
    ORDER BY c.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tracking Cucian</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #eef3f9;
    margin: 0;
}
.container {
    width: 80%;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
h2 {
    margin: 0;
    padding-bottom: 10px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th {
    background: #007bff;
    color: white;
    padding: 12px;
    text-align: center;
}
td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}
.btn-back {
    background: #007bff;
    color: white;
    padding: 8px 15px;
    border-radius: 5px;
    float: right;
    text-decoration: none;
}
.btn-back:hover {
    background: #0056b3;
}
</style>

</head>
<body>

<div class="container">

    <a href="order.php" class="btn-back">← Kembali ke Order</a>

    <h2>Halo, <?= $_SESSION['nama']; ?> 👋</h2>
    <p><b>Status Cucian Anda</b></p>

    <table>
        <tr>
            <th>Kode Cucian</th>
            <th>Paket</th>
            <th>Status</th>
            <th>Tanggal Masuk</th>
            <th>Berat (kg)</th>
        </tr>

        <?php if (mysqli_num_rows($query) > 0) {
            while ($c = mysqli_fetch_assoc($query)) { ?>
                <tr>
                    <td><?= $c['id']; ?></td>
                    <td><?= $c['nama_paket']; ?></td>
                    <td><?= $c['status']; ?></td>
                    <td><?= $c['tanggal_masuk']; ?></td>
                    <td><?= $c['berat']; ?></td>
                </tr>
        <?php } } else { ?>
            <tr>
                <td colspan="5" style="color:red; font-weight:bold;">
                    Belum ada cucian.
                </td>
            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
