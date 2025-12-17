<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>
    body {
        background: #dfeaff;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        font-family: Arial, sans-serif;
    }
    .card {
        width: 380px;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }
    .btn-primary {
        width: 100%;
        padding: 10px;
        font-weight: bold;
    }
    .btn-home {
        width: 100%;
        padding: 10px;
        background: #6c757d;
        color: white;
        border-radius: 6px;
        text-align: center;
        display: block;
        margin-top: 10px;
        text-decoration: none;
    }
    .btn-home:hover {
        background: #5a6268;
        color: white;
    }
</style>
</head>

<body>

<div class="card">
    <h3 class="text-center mb-4">Login</h3>

    <form action="proses_login.php" method="post">

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-3" required>

        <label>Password</label>
        <input type="password" name="password" class="form-control mb-3" required>

        <button class="btn btn-primary">Login</button>

    </form>

    <div class="text-center mt-3">
        Belum punya akun? <a href="register.php">Daftar</a>
    </div>

    <!-- 🔥 Tombol kembali ke halaman utama -->
    <a href="index.php" class="btn-home">← Kembali ke Halaman Utama</a>

</div>

</body>
</html>
