<?php
include '../../koneksi.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM cucian WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

$users = mysqli_query($conn, "SELECT id, nama FROM users WHERE role='user'");
$paket = mysqli_query($conn, "SELECT * FROM paket");

if (isset($_POST['update'])) {
    $id_user = $_POST['id_user'];
    $id_paket = $_POST['id_paket'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $berat = $_POST['berat'];
    $status = $_POST['status'];

    mysqli_query($conn, "
        UPDATE cucian SET
            id_user='$id_user',
            id_paket='$id_paket',
            tanggal_masuk='$tanggal_masuk',
            berat='$berat',
            status='$status'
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
<title>Edit Cucian</title>

<style>
body{font-family:Arial;background:#f5f6fa;margin:0}
.header{background:#007bff;color:white;padding:15px;text-align:center;font-size:22px;font-weight:bold}
.box{width:50%;margin:30px auto;background:white;padding:25px;border-radius:10px;box-shadow:0 2px 6px rgba(0,0,0,.2)}
label{font-weight:bold;margin-top:15px;display:block}
select,input{width:100%;padding:10px;margin-top:5px;border-radius:6px;border:1px solid #ccc}
.btn-submit{background:#28a745;color:white;padding:12px;width:100%;border:none;border-radius:6px;margin-top:20px}
.btn-back{display:block;text-align:center;background:#6c757d;color:white;padding:10px;border-radius:6px;margin-top:10px;text-decoration:none}
</style>
</head>

<body>

<div class="header">Edit Cucian</div>

<div class="box">

<form method="POST">

<label>Pelanggan</label>
<select name="id_user" required>
<?php while ($u = mysqli_fetch_assoc($users)) { ?>
<option value="<?= $u['id']; ?>" <?= $d['id_user'] == $u['id'] ? 'selected' : '' ?>>
<?= $u['nama']; ?>
</option>
<?php } ?>
</select>

<label>Paket</label>
<select name="id_paket" required>
<?php while ($p = mysqli_fetch_assoc($paket)) { ?>
<option value="<?= $p['id_paket']; ?>" <?= $d['id_paket'] == $p['id_paket'] ? 'selected' : '' ?>>
<?= $p['nama_paket']; ?>
</option>
<?php } ?>
</select>

<label>Tanggal Masuk</label>
<input type="date" name="tanggal_masuk" value="<?= $d['tanggal_masuk']; ?>" required>

<label>Berat (kg)</label>
<input type="number" name="berat" value="<?= $d['berat']; ?>" required>

<label>Status</label>
<select name="status">
<option value="Proses" <?= $d['status']=='Proses'?'selected':'' ?>>Proses</option>
<option value="Selesai" <?= $d['status']=='Selesai'?'selected':'' ?>>Selesai</option>
</select>

<button type="submit" name="update" class="btn-submit">Update</button>

</form>

<a href="index.php" class="btn-back">← Kembali</a>

</div>

</body>
</html>
