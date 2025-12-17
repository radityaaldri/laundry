<?php
include '../../koneksi.php';
session_start();

// Pastikan ada ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data paket
$q = mysqli_query($conn, "SELECT * FROM paket WHERE id_paket = $id");
if (!$q || mysqli_num_rows($q) == 0) {
    header("Location: index.php");
    exit;
}

$p = mysqli_fetch_assoc($q);

// Proses update
if (isset($_POST['update'])) {

    $nama   = mysqli_real_escape_string($conn, $_POST['nama_paket']);
    $harga  = floatval($_POST['harga']);
    $durasi = intval($_POST['durasi']);
    $gambar = mysqli_real_escape_string($conn, $_POST['gambar']);

    mysqli_query($conn, "
        UPDATE paket SET
            nama_paket = '$nama',
            harga      = '$harga',
            durasi     = '$durasi',
            gambar     = '$gambar'
        WHERE id_paket = $id
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Paket</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f6fa;
        margin: 0;
    }

    .header {
        background: #007bff;
        padding: 15px;
        color: white;
        font-size: 22px;
        font-weight: bold;
        text-align: center;
    }

    .box {
        width: 45%;
        max-width: 680px;
        margin: 30px auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    label {
        font-weight: bold;
        margin-top: 10px;
        display: block;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 5px;
        border-radius: 6px;
        border: 1px solid #ccc;
        background: #fafafa;
        font-size: 15px;
    }

    .preview-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 8px;
        margin-top: 10px;
        border: 1px solid #ddd;
        background: #fff;
    }

    .btn-submit {
        width: 100%;
        background: #28a745;
        padding: 12px;
        color: white;
        font-size: 16px;
        border: none;
        border-radius: 6px;
        margin-top: 20px;
        cursor: pointer;
    }
    .btn-submit:hover {
        background: #218838;
    }

    .btn-back {
        width: 100%;
        display: block;
        text-align: center;
        background: #6c757d;
        padding: 12px;
        color: white;
        border-radius: 6px;
        margin-top: 10px;
        text-decoration: none;
    }
    .btn-back:hover {
        background: #5a6268;
    }
</style>

</head>
<body>

<div class="header">Edit Paket</div>

<div class="box">

<form method="POST">

    <label>Nama Paket</label>
    <input type="text" name="nama_paket" required
           value="<?= htmlspecialchars($p['nama_paket']); ?>">

    <label>Harga (Rp)</label>
    <input type="number" name="harga" required step="1"
           value="<?= htmlspecialchars($p['harga']); ?>">

    <label>Durasi (hari)</label>
    <input type="number" name="durasi" required step="1" min="1"
           value="<?= isset($p['durasi']) ? htmlspecialchars($p['durasi']) : 1; ?>">

    <label>Gambar (URL)</label>
    <input type="text" name="gambar" id="gambar" placeholder="https://...(opsional)"
           value="<?= isset($p['gambar']) ? htmlspecialchars($p['gambar']) : ''; ?>">

    <img id="preview" class="preview-img"
         src="<?= (isset($p['gambar']) && !empty($p['gambar']))
                ? htmlspecialchars($p['gambar'])
                : 'https://cdn-icons-png.flaticon.com/512/1046/1046857.png'; ?>">

    <script>
        // Preview otomatis saat input link gambar diubah
        document.getElementById("gambar").addEventListener("input", function() {
            document.getElementById("preview").src =
                this.value || 'https://cdn-icons-png.flaticon.com/512/1046/1046857.png';
        });
    </script>

    <button type="submit" name="update" class="btn-submit">Update</button>

</form>

<a href="index.php" class="btn-back">← Kembali</a>

</div>

</body>
</html>
