<?php
// admin/paket/tambah.php
include '../../koneksi.php';
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Paket</title>
  <style>
    body{font-family:Arial;background:#f5f6fa;padding:30px;}
    .card{max-width:600px;margin:0 auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
    label{display:block;margin-top:12px;font-weight:600;}
    input,select{width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;margin-top:6px;}
    button{margin-top:16px;padding:10px 16px;background:#28a745;color:#fff;border:none;border-radius:6px;cursor:pointer;}
    a.back{display:inline-block;margin-top:8px;color:#666;text-decoration:none;}
  </style>
</head>
<body>
  <div class="card">
    <h2>Tambah Paket</h2>

    <form action="tambah_aksi.php" method="post">
      <label>Nama Paket</label>
      <input type="text" name="nama_paket" required>

      <label>Harga (Rp)</label>
      <input type="number" name="harga" required min="0">

      <label>Durasi (hari)</label>
      <input type="number" name="durasi" value="1" min="1">

      <label>Gambar (URL)</label>
      <input type="url" name="gambar" placeholder="https://... (opsional)">

      <button type="submit" name="submit">Simpan</button>
    </form>

    <a class="back" href="index.php">← Kembali</a>
  </div>
</body>
</html>
