<?php
include '../../koneksi.php';
session_start();

$tgl_awal  = $_GET['awal'] ?? '';
$tgl_akhir = $_GET['akhir'] ?? '';

$where = "";
if ($tgl_awal !== '' && $tgl_akhir !== '') {
    $where = "WHERE t.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$data = mysqli_query($conn, "
    SELECT 
        t.id,
        t.tanggal,
        t.berat,
        t.total,
        pk.nama_paket
    FROM transaksi t
    JOIN paket pk ON t.id_paket = pk.id_paket
    $where
    ORDER BY t.id DESC
");

$grand = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(t.total) AS total
    FROM transaksi t
    $where
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Laundry</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0
}
.header{
    background:#007bff;
    padding:16px;
    color:#fff;
    font-size:22px;
    font-weight:bold;
    text-align:center
}
.container{
    width:90%;
    max-width:900px;
    margin:30px auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1)
}
.filter-box{
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    gap:10px;
    margin-bottom:20px
}
label{
    font-weight:bold
}
input[type=date]{
    padding:8px 10px;
    border-radius:6px;
    border:1px solid #ccc
}
.btn-filter{
    padding:8px 14px;
    background:#17a2b8;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer
}
.action-btn{
    display:flex;
    gap:10px;
    margin-bottom:15px
}
.btn-cetak{
    padding:8px 14px;
    background:#28a745;
    color:#fff;
    text-decoration:none;
    border-radius:6px
}
.btn-back{
    padding:8px 14px;
    background:#6c757d;
    color:#fff;
    text-decoration:none;
    border-radius:6px
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px
}
th{
    background:#007bff;
    color:#fff;
    padding:12px;
    font-size:14px
}
td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd
}
tr:nth-child(even) td{
    background:#f9f9f9
}
.grand-total td{
    background:#fff3cd;
    font-weight:bold;
    font-size:15px
}
.text-right{
    text-align:right
}
</style>
</head>

<body>

<div class="header">Laporan Laundry</div>

<div class="container">

<form method="get" class="filter-box">
    <label>Tanggal Awal</label>
    <input type="date" name="awal" value="<?= $tgl_awal ?>">
    <label>Tanggal Akhir</label>
    <input type="date" name="akhir" value="<?= $tgl_akhir ?>">
    <button class="btn-filter">Filter</button>
</form>

<div class="action-btn">
    <a href="cetak.php?awal=<?= $tgl_awal ?>&akhir=<?= $tgl_akhir ?>" target="_blank" class="btn-cetak">
        Cetak Laporan
    </a>
    <a href="../dashboard_admin.php" class="btn-back">
        ← Kembali
    </a>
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
if (mysqli_num_rows($data) > 0) {
    while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['tanggal'] ?></td>
    <td><?= htmlspecialchars($d['nama_paket']) ?></td>
    <td><?= $d['berat'] ?></td>
    <td class="text-right"><?= number_format($d['total']) ?></td>
</tr>
<?php
    }
} else {
?>
<tr>
    <td colspan="5" style="color:red;padding:15px">
        Tidak ada data ditemukan
    </td>
</tr>
<?php } ?>

<tr class="grand-total">
    <td colspan="4">Grand Total</td>
    <td class="text-right">Rp <?= number_format($grand['total'] ?? 0) ?></td>
</tr>
</table>

</div>
</body>
</html>
