<?php
session_start();
include "koneksi.php";

$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    echo "<script>alert('Email dan password wajib diisi'); window.location='login.php';</script>";
    exit;
}

$qUser = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (mysqli_num_rows($qUser) === 0) {
    echo "<script>alert('Email tidak ditemukan!'); window.location='login.php';</script>";
    exit;
}

$user = mysqli_fetch_assoc($qUser);

if (!password_verify($password, $user['password'])) {
    echo "<script>alert('Password salah!'); window.location='login.php';</script>";
    exit;
}

/* ===============================
   SET SESSION LOGIN
================================ */
$_SESSION['user_id'] = $user['id'];
$_SESSION['nama']    = $user['nama'];
$_SESSION['role']    = $user['role'];

/* ===============================
   REDIRECT BERDASARKAN ROLE
================================ */
if ($user['role'] === 'admin') {
    header("Location: admin/dashboard_admin.php");
} else {
    header("Location: order.php"); // halaman booking / user
}
exit;
?>
