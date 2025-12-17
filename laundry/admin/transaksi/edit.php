<?php
include '../../koneksi.php';
session_start();

$id = $_GET['id'];

$transaksi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        t.*,
        p.nama AS nama_pelanggan
    FROM transaksi t
    JOIN pelanggan p ON t.id_pelanggan = p.id
    WHERE t.id='$id'
"));

$paket = mysqli_query($conn, "SELECT * FROM paket ORDER BY nama_paket ASC");

if (isset($_POST['update'])) {

    $id_pelanggan = $_POST['id_pelanggan'];
    $id_paket     = $_POST['id_paket'];
    $tanggal      = $_POST['tanggal'];
    $berat        = $_POST['berat'];

    $pk = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT harga FROM paket WHERE id_paket='$id_paket'
    "));

    $total = $berat * $pk['harga'];

    mysqli_query($conn, "
        UPDATE transaksi SET 
            tanggal='$tanggal',
            id_paket='$id_paket',
            berat='$berat',
            total='$total'
        WHERE id='$id'
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Transaksi</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>
body { background:#f5f6fa; }
.header {
    background:#007bff;
    color:white;
    padding:15px;
    text-align:center;
    font-size:22px;
    font-weight:bold;
}
.card {
    width:50%;
    margin:25px auto;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<div class="header">Edit Transaksi</div>

<div class="card">

<form method="post">

    <label class="form-label">Pelanggan</label>
    <input type="text" class="form-control" 
           value="<?= htmlspecialchars($transaksi['nama_pelanggan']); ?>" readonly>

    <input type="hidden" name="id_pelanggan" 
           value="<?= $transaksi['id_pelanggan']; ?>">

    <br>

    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" class="form-control"
           value="<?= $transaksi['tanggal']; ?>" required>
    <br>

    <label class="form-label">Paket / Jenis</label>
    <select name="id_paket" class="form-select" required>
        <?php while ($pk = mysqli_fetch_assoc($paket)) { ?>
            <option value="<?= $pk['id_paket']; ?>"
                <?= $pk['id_paket'] == $transaksi['id_paket'] ? 'selected' : '' ?>>
                <?= $pk['nama_paket']; ?> - Rp <?= number_format($pk['harga']); ?>
            </option>
        <?php } ?>
    </select>
    <br>

    <label class="form-label">Berat (kg)</label>
    <input type="number" name="berat" class="form-control"
           step="0.1" value="<?= $transaksi['berat']; ?>" required>
    <br>

    <button type="submit" name="update" class="btn btn-success w-100">
        Update
    </button>

</form>

<a href="index.php" class="btn btn-secondary mt-3 w-100">← Kembali</a>

</div>

</body>
</html>
