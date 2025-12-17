<?php
include "../../koneksi.php";

$awal  = $_GET['awal'] ?? "";
$akhir = $_GET['akhir'] ?? "";

$query = "
    SELECT 
        t.tanggal,
        t.berat,
        t.total,
        p.nama_paket
    FROM transaksi t
    JOIN paket p ON t.id_paket = p.id_paket
";

if ($awal && $akhir) {
    $query .= " WHERE t.tanggal BETWEEN '$awal' AND '$akhir' ";
}

$query .= " ORDER BY t.id ASC";
$data = mysqli_query($conn, $query);

$total = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT SUM(total) AS total FROM transaksi 
     " . ($awal && $akhir ? "WHERE tanggal BETWEEN '$awal' AND '$akhir'" : "")
))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Laporan Laundry</title>

<style>
body{
    font-family: Arial, sans-serif;
    background: white;
    padding: 40px 60px;
}
h2{
    text-align:center;
    margin-bottom:0;
    font-size:26px;
}
.periode{
    text-align:center;
    margin-top:5px;
    margin-bottom:25px;
    font-size:16px;
}
table{
    width:100%;
    border-collapse:collapse;
    font-size:15px;
}
th{
    background:#007bff;
    color:white;
    padding:10px;
    border:1px solid #ddd;
}
td{
    padding:10px;
    border:1px solid #ccc;
    text-align:center;
}
.grand-total{
    background:#ffe9a8;
    font-weight:bold;
}
.text-right{
    text-align:right;
}
.ttd{
    margin-top:30px;
    text-align:right;
    font-size:15px;
}
.ttd-name{
    margin-top:80px;
    text-align:right;
    font-weight:bold;
    font-size:16px;
}
@media print{
    body{padding:20px}
}
</style>
</head>

<body>

<h2>Laporan Laundry</h2>
<div class="periode">
    Periode: <?= $awal ?: '-' ?> s/d <?= $akhir ?: '-' ?>
</div>

<table>
<tr>
    <th width="50">No</th>
    <th width="150">Tanggal</th>
    <th>Jenis</th>
    <th width="120">Berat (kg)</th>
    <th width="150">Total (Rp)</th>
</tr>

<?php 
$no = 1;
while ($d = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['tanggal']; ?></td>
    <td><?= htmlspecialchars($d['nama_paket']); ?></td>
    <td><?= $d['berat']; ?></td>
    <td class="text-right">
        Rp <?= number_format($d['total'], 0, ',', '.'); ?>
    </td>
</tr>
<?php } ?>

<tr class="grand-total">
    <td colspan="4">Grand Total</td>
    <td class="text-right">
        Rp <?= number_format($total, 0, ',', '.'); ?>
    </td>
</tr>
</table>

<div class="ttd">
    Padang, <?= date("Y-m-d"); ?>
</div>

<div class="ttd-name">
    M. Raditya Aldri
</div>

</body>
</html>
