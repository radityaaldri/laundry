<?php
include '../../koneksi.php';
session_start();

// Ambil data transaksi + pelanggan + paket
$data = mysqli_query($conn, "
    SELECT transaksi.*, 
           pelanggan.nama AS nama_pelanggan,
           paket.nama_paket
    FROM transaksi
    JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id
    JOIN paket ON transaksi.id_paket = paket.id_paket
    ORDER BY transaksi.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Transaksi</title>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #f5f6fa;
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
        width: 90%;
        margin: 20px auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 1px 6px rgba(0,0,0,0.1);
    }

    .btn-tambah {
        background: #28a745;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 16px;
    }

    .btn-back {
        background: #6c757d;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 16px;
        margin-left: 10px;
    }

    .btn-tambah:hover { background: #218838; }
    .btn-back:hover { background: #5a6268; }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    th {
        background: #007bff;
        color: white;
        padding: 12px;
        font-size: 15px;
    }

    td {
        padding: 10px;
        text-align: center;
        background: #fafafa;
        border-bottom: 1px solid #ddd;
    }

    tr:hover td {
        background: #f1f1f1;
    }

    .btn-edit {
        background: #ffc107;
        padding: 6px 10px;
        text-decoration: none;
        color: black;
        border-radius: 5px;
    }

    .btn-hapus {
        background: #dc3545;
        padding: 6px 10px;
        text-decoration: none;
        color: white;
        border-radius: 5px;
    }

    .btn-edit:hover { background: #d39e00; }
    .btn-hapus:hover { background: #b21f2d; }
</style>
</head>

<body>

<div class="header">Data Transaksi</div>

<div class="container">

    <a href="../dashboard_admin.php" class="btn-back">← Kembali</a>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Jenis / Paket</th>
            <th>Berat (kg)</th>
            <th>Total (Rp)</th>
            <th>Aksi</th>
        </tr>

        <?php 
        $no = 1;
        while ($d = mysqli_fetch_array($data)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['tanggal']; ?></td>
                <td><?= $d['nama_paket']; ?></td>
                <td><?= $d['berat']; ?></td>
                <td><?= number_format($d['total']); ?></td>
                <td>
                    <a href="edit.php?id=<?= $d['id']; ?>" class="btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $d['id']; ?>" class="btn-hapus" onclick="return confirm('Hapus transaksi?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>

        <?php if ($no == 1) { ?>
            <tr>
                <td colspan="7" style="color:red; padding:15px;">
                    Tidak ada data ditemukan...
                </td>
            </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
