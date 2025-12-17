<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$paket = mysqli_query($conn, "SELECT * FROM paket ORDER BY nama_paket ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Order Laundry</title>

<style>
body {
    margin: 0;
    background: #f0f3f8;
    font-family: 'Segoe UI', sans-serif;
}

/* ===== NAVBAR ===== */
.navbar {
    background: #ffffff;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.navbar .brand {
    font-size: 20px;
    font-weight: bold;
    color: #333;
}
.navbar .nav-right {
    display: flex;
    align-items: center;
    gap: 12px;
}
.navbar .username {
    font-weight: 600;
    color: #555;
}
.navbar a {
    text-decoration: none;
    font-size: 14px;
    padding: 8px 14px;
    border-radius: 6px;
    font-weight: 600;
}
.navbar .history {
    background: #007bff;
    color: white;
}
.navbar .history:hover {
    background: #0056b3;
}
.navbar .logout {
    background: red;
    color: white;
}
.navbar .logout:hover {
    background: darkred;
}

/* ===== CONTENT ===== */
.container {
    width: 90%;
    max-width: 900px;
    margin: 30px auto;
}
h2 {
    text-align: center;
    font-weight: 700;
    color: #333;
    margin-bottom: 10px;
    font-size: 32px;
}
.subtitle {
    text-align: center;
    color: #666;
    margin-bottom: 30px;
}
.paket-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}
.paket-card {
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: 0.3s;
    border: 3px solid transparent;
}
.paket-card:hover {
    transform: scale(1.04);
}
.paket-card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
}
.paket-info {
    padding: 14px;
    text-align: center;
}
.paket-name {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 6px;
}
.paket-price {
    color: #007bff;
    font-weight: bold;
}
input[type=radio] {
    display: none;
}
input[type=radio]:checked + .paket-card {
    border: 3px solid #4f8bff;
    box-shadow: 0 8px 25px rgba(79,139,255,0.3);
}
label {
    font-weight: bold;
    display: block;
    margin-top: 15px;
}
input, textarea {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #ccc;
    background: #fafafa;
    margin-top: 8px;
    font-size: 15px;
}
.btn {
    width: 100%;
    padding: 14px;
    margin-top: 25px;
    background: linear-gradient(135deg, #4f8bff, #0066ff);
    border: none;
    color: white;
    font-size: 18px;
    font-weight: bold;
    border-radius: 10px;
    cursor: pointer;
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<div class="navbar">
    <div class="brand">🧺 Laundry App</div>
    <div class="nav-right">
        <div class="username">Halo, <?= $_SESSION['nama']; ?></div>
        <a href="tracking.php" class="history">Riwayat Order</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Order Laundry</h2>
    <p class="subtitle">Pilih paket dan isi detail pesanan Anda</p>

    <form action="order_act.php" method="POST">

        <label>Pilih Paket Laundry</label>

        <div class="paket-container">
            <?php while ($p = mysqli_fetch_assoc($paket)) {
                $img = (!empty($p['gambar']))
                    ? $p['gambar']
                    : "https://cdn-icons-png.flaticon.com/512/1046/1046857.png";
            ?>
                <label>
                    <input type="radio" name="id_paket" value="<?= $p['id_paket']; ?>" required>
                    <div class="paket-card">
                        <img src="<?= $img; ?>" alt="gambar paket">
                        <div class="paket-info">
                            <div class="paket-name"><?= $p['nama_paket']; ?></div>
                            <div class="paket-price">Rp <?= number_format($p['harga']); ?>/kg</div>
                        </div>
                    </div>
                </label>
            <?php } ?>
        </div>

        <label>Perkiraan Berat (kg)</label>
        <input type="number" name="berat" min="1" required>

        <label>Catatan Tambahan</label>
        <textarea name="catatan" rows="3"></textarea>

        <button type="submit" class="btn">Kirim Order</button>

    </form>

</div>

</body>
</html>
