<?php
include '../../koneksi.php';
session_start();

$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY nama ASC");
$paket = mysqli_query($conn, "SELECT * FROM paket ORDER BY nama_paket ASC");

if (isset($_POST['simpan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_paket = $_POST['id_paket'];
    $tanggal = $_POST['tanggal'];
    $berat = $_POST['berat'];

    // ambil harga paket
    $harga_query = mysqli_query($conn, "SELECT harga FROM paket WHERE id_paket='$id_paket'");
    $harga_data = mysqli_fetch_assoc($harga_query);
    $harga = $harga_data['harga'];

    $total = $harga * $berat;

    mysqli_query($conn, "INSERT INTO transaksi VALUES('', '$id_pelanggan', '$tanggal', '$id_paket', '$berat', '$total')");
    header("location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Transaksi</title>

<!-- Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 CSS + JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    body {
        background: #f5f6fa;
        font-family: Arial, sans-serif;
    }
    .header {
        background: #007bff;
        padding: 15px;
        text-align: center;
        color: white;
        font-size: 22px;
        font-weight: bold;
    }
    .card {
        width: 50%;
        margin: 25px auto;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .select2-container .select2-selection--single {
        height: 48px !important;
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #ced4da;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 10px;
        right: 10px;
    }
</style>
</head>

<body>

<div class="header">Tambah Transaksi</div>

<div class="card">

<form method="post">

    <!-- Pelanggan -->
    <label class="form-label">Pelanggan</label>
    <select name="id_pelanggan" id="selectPelanggan" class="form-select" required>
        <option value="">-- Cari Pelanggan --</option>
        <?php while ($p = mysqli_fetch_array($pelanggan)) { ?>
            <option value="<?= $p['id']; ?>"><?= $p['nama']; ?></option>
        <?php } ?>
    </select>
    <br>

    <!-- Paket -->
    <label class="form-label">Paket / Jenis</label>
    <select name="id_paket" class="form-select" required>
        <option value="">-- Pilih Paket --</option>
        <?php while ($pk = mysqli_fetch_array($paket)) { ?>
            <option value="<?= $pk['id_paket']; ?>">
                <?= $pk['nama_paket']; ?> - Rp <?= number_format($pk['harga']); ?>
            </option>
        <?php } ?>
    </select>
    <br>

    <!-- Tanggal -->
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" class="form-control" required>
    <br>

    <!-- Berat -->
    <label class="form-label">Berat (kg)</label>
    <input type="number" name="berat" class="form-control" step="0.1" required>
    <br>

    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">← Kembali</a>

</form>

</div>

<!-- Aktifkan Select2 -->
<script>
$(document).ready(function() {
    $('#selectPelanggan').select2({
        placeholder: "Cari pelanggan...",
        allowClear: true
    });
});
</script>

</body>
</html>
