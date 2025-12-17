<?php
include '../../koneksi.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$query = "
    SELECT 
        c.id,
        c.tanggal_masuk,
        c.berat,
        c.status,
        p.nama_paket,
        u.nama AS nama_pelanggan
    FROM cucian c
    JOIN users u ON c.id_user = u.id
    JOIN paket p ON c.id_paket = p.id_paket
    ORDER BY c.id DESC
";

$data = mysqli_query($conn, $query);
if (!$data) {
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Cucian</title>

<style>
body{font-family:Arial;background:#f5f6fa;margin:0}
.header{background:#007bff;color:#fff;padding:15px;text-align:center;font-size:22px;font-weight:bold}
.container{width:95%;margin:20px auto;background:#fff;padding:20px;border-radius:10px}
.btn{padding:8px 12px;border-radius:5px;color:#fff;text-decoration:none;font-size:14px}
.green{background:#28a745}
.gray{background:#6c757d}
.yellow{background:#ffc107;color:#000}
.red{background:#dc3545}
.blue{background:#17a2b8}
table{width:100%;border-collapse:collapse;margin-top:15px}
th{background:#007bff;color:#fff;padding:10px}
td{padding:10px;text-align:center;border-bottom:1px solid #ddd}
.proses{color:orange;font-weight:bold}
.selesai{color:green;font-weight:bold}
.diambil{color:blue;font-weight:bold}
</style>
</head>

<body>

<div class="header">Data Cucian</div>

<div class="container">

<a href="../dashboard_admin.php" class="btn gray">← Kembali</a>

<table>
<tr>
<th>No</th>
<th>Pelanggan</th>
<th>Paket</th>
<th>Tanggal Masuk</th>
<th>Berat (kg)</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;
while ($d = mysqli_fetch_assoc($data)) {
    $cls = $d['status'] == 'Proses' ? 'proses' :
           ($d['status'] == 'Selesai' ? 'selesai' : 'diambil');
?>
<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($d['nama_pelanggan']) ?></td>
<td><?= htmlspecialchars($d['nama_paket']) ?></td>
<td><?= $d['tanggal_masuk'] ?></td>
<td><?= $d['berat'] ?></td>
<td class="<?= $cls ?>"><?= $d['status'] ?></td>
<td>
<a href="edit.php?id=<?= $d['id'] ?>" class="btn yellow">Edit</a>
<a href="hapus.php?id=<?= $d['id'] ?>" class="btn red" onclick="return confirm('Hapus data?')">Hapus</a>
<?php if ($d['status'] != 'Diambil') { ?>
<a href="diambil.php?id=<?= $d['id'] ?>" class="btn blue">Diambil</a>
<?php } ?>
</td>
</tr>
<?php } ?>

<?php if ($no == 1) { ?>
<tr>
<td colspan="7" style="color:red">Tidak ada data</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>
