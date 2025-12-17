<?php
include "koneksi.php";

// Ambil semua paket
$paket = mysqli_query($conn, "SELECT * FROM paket ORDER BY id_paket ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laundry Online</title>

<style>
    body { font-family: Arial, sans-serif; margin: 0; background-color: #f2f6fc; }
    header { background: #007bff; padding: 25px; color: white; text-align: center; font-size: 32px; font-weight: bold; }
    .hero {
        width: 100%; height: 280px;
        background: url('https://png.pngtree.com/thumb_back/fh260/background/20240712/pngtree-washing-machines-in-the-self-service-laundry-image_15872274.jpg');
        background-size: cover; background-position: center;
        display: flex; justify-content: center; align-items: center;
        color: white; font-size: 36px; font-weight: bold;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.6);
    }
    .container { width: 80%; margin: 30px auto; background: white; padding: 20px; border-radius: 10px; 
                 box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
    .layanan-box { display: flex; justify-content: space-around; flex-wrap: wrap; margin-top: 20px; }
    .card {
        width: 30%; background: #fff; padding: 15px; border-radius: 10px; 
        box-shadow: 0 2px 6px rgba(0,0,0,0.2); text-align: center; margin-bottom: 20px;
    }
    .card img { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; }
    .btn { display: inline-block; background: #17a2b8; color: white; padding: 12px 25px;
           border-radius: 5px; font-size: 18px; text-decoration: none; }
    footer { margin-top: 40px; text-align: center; background: #007bff; padding: 15px; color: white; }
</style>

</head>
<body>

<header>Selamat Datang di Laundry Online</header>

<div class="hero">Laundry Cepat, Bersih & Terpercaya</div>

<div class="container">
    <h2 style="text-align:center;">Layanan Kami</h2>

    <div class="layanan-box">

        <?php 
        while ($p = mysqli_fetch_assoc($paket)) { 

            // Ambil gambar dari database
            $gambar = $p['gambar'];

            // Jika kosong → pakai default
            if (empty($gambar)) {
                $gambar = "https://cdn-icons-png.flaticon.com/512/1046/1046857.png";
            }
        ?>
        
        <div class="card">
            <img src="<?= htmlspecialchars($gambar); ?>"
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/1046/1046857.png';">
            
            <h3><?= htmlspecialchars($p['nama_paket']); ?></h3>
            <p>Harga: Rp <?= number_format($p['harga']); ?></p>
        </div>

        <?php } ?>

    </div>

    <div style="text-align:center; margin-top:30px;">
        <a href="login.php" class="btn">Login</a>
    </div>

</div>

<footer>© 2025 Laundry Online. All rights reserved.</footer>

</body>
</html>
