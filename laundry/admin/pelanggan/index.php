<?php
include '../../koneksi.php';
session_start();

/* ===============================
   CEK LOGIN ADMIN
================================ */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$keyword = $_GET['search'] ?? "";

/* ===============================
   AMBIL DATA PELANGGAN
   DARI USERS ROLE = USER
================================ */
$data = mysqli_query($conn, "
    SELECT 
        p.id AS id_pelanggan,
        u.nama,
        u.email,
        p.no_hp,
        p.alamat
    FROM users u
    LEFT JOIN pelanggan p ON p.id_user = u.id
    WHERE u.role = 'user'
      AND u.nama LIKE '%$keyword%'
    ORDER BY u.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pelanggan</title>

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
.btn-back {
    background: #6c757d;
    color: white;
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 16px;
}
.btn-back:hover {
    background: #5a6268;
}
.search-box {
    margin: 15px 0;
    display: flex;
    gap: 10px;
}
.search-box input {
    width: 250px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
}
.search-btn {
    background: #007bff;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th {
    background: #007bff;
    color: white;
    padding: 12px;
}
td {
    padding: 10px;
    text-align: center;
    background: #fafafa;
    border-bottom: 1px solid #ddd;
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
</style>
</head>

<body>

<div class="header">Data Pelanggan</div>

<div class="container">

    <a href="../dashboard_admin.php" class="btn-back">← Kembali</a>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Cari nama pelanggan..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="search-btn">Cari</button>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['email']; ?></td>
            <td><?= $d['no_hp'] ?? '-'; ?></td>
            <td><?= $d['alamat'] ?? '-'; ?></td>
            <td>
                <?php if ($d['id_pelanggan']) { ?>
                    <a href="edit.php?id=<?= $d['id_pelanggan']; ?>" class="btn-edit">Edit</a>
                <?php } else { ?>
                    <span style="color:red;">Belum Lengkap</span>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>

        <?php if ($no === 1) { ?>
        <tr>
            <td colspan="6" style="color:red; padding:15px;">
                Tidak ada data pelanggan
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
