<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$total_pelanggan = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pelanggan")
)['total'];

$total_cucian = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM cucian")
)['total'];

$total_transaksi = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi")
)['total'];

$total_pemasukan = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(total) AS total FROM transaksi")
)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<style>
body{margin:0;font-family:Arial;background:#f4f6f9}
.sidebar{width:240px;background:#343a40;color:white;height:100vh;position:fixed;padding-top:20px}
.sidebar h2{text-align:center;font-size:22px;margin-bottom:30px}
.sidebar a{display:block;padding:15px 20px;color:white;text-decoration:none}
.sidebar a:hover{background:#495057}
.navbar{margin-left:240px;padding:15px;background:#007bff;color:white;font-size:20px}
.content{margin-left:260px;padding:20px}
.cards{display:flex;gap:20px;flex-wrap:wrap}
.card{width:23%;background:white;padding:20px;border-radius:10px;text-align:center;box-shadow:0 2px 6px rgba(0,0,0,0.2)}
.card h3{color:#555;margin-bottom:10px}
.card p{font-size:26px;font-weight:bold}
.table-box{margin-top:40px;background:white;padding:20px;border-radius:10px;box-shadow:0 2px 6px rgba(0,0,0,0.2)}
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:12px;border-bottom:1px solid #ddd;text-align:center}
th{background:#007bff;color:white}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard_admin.php">📊 Dashboard</a>
    <a href="pelanggan/index.php">👥 Kelola Pelanggan</a>
    <a href="paket/index.php">📦 Kelola Paket</a>
    <a href="cucian/index.php">🧺 Kelola Cucian</a>
    <a href="transaksi/index.php">💰 Kelola Transaksi</a>
    <a href="laporan/index.php">📄 Laporan</a>
    <a href="../logout.php" style="background:#dc3545;margin-top:30px">🚪 Logout</a>
</div>

<div class="navbar">
    Selamat Datang, <?= $_SESSION['nama']; ?> 👋
</div>

<div class="content">
<h2>Dashboard Admin</h2>

<div class="cards">
    <div class="card">
        <h3>Total Pelanggan</h3>
        <p><?= $total_pelanggan ?></p>
    </div>
    <div class="card">
        <h3>Total Cucian</h3>
        <p><?= $total_cucian ?></p>
    </div>
    <div class="card">
        <h3>Total Transaksi</h3>
        <p><?= $total_transaksi ?></p>
    </div>
    <div class="card">
        <h3>Total Pemasukan</h3>
        <p>Rp <?= number_format($total_pemasukan,0,',','.') ?></p>
    </div>
</div>

<div class="table-box">
<h3>Transaksi Terbaru</h3>

<table>
<tr>
    <th>ID</th>
    <th>Paket</th>
    <th>Berat</th>
    <th>Total</th>
    <th>Tanggal</th>
</tr>

<?php
$q_last = mysqli_query($conn,"
    SELECT t.id, t.berat, t.total, t.tanggal, pk.nama_paket
    FROM transaksi t
    LEFT JOIN paket pk ON t.id_paket = pk.id_paket
    ORDER BY t.id DESC
    LIMIT 5
");

while($r=mysqli_fetch_assoc($q_last)){
?>
<tr>
    <td><?= $r['id'] ?></td>
    <td><?= $r['nama_paket'] ?? '-' ?></td>
    <td><?= $r['berat'] ?> Kg</td>
    <td>Rp <?= number_format($r['total'],0,',','.') ?></td>
    <td><?= $r['tanggal'] ?></td>
</tr>
<?php } ?>

</table>
</div>

</div>
</body>
</html>
