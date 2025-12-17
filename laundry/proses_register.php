<?php
include "koneksi.php";

$nama     = $_POST['nama'] ?? '';
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$no_hp    = $_POST['no_hp'] ?? '';
$alamat   = $_POST['alamat'] ?? '';

if ($nama == '' || $email == '' || $password == '' || $no_hp == '' || $alamat == '') {
    echo "<script>
        alert('Semua field wajib diisi!');
        window.location='register.php';
    </script>";
    exit;
}

$cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Email sudah digunakan!');
        window.location='register.php';
    </script>";
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

mysqli_query($conn, "
    INSERT INTO users (nama, email, password, role)
    VALUES ('$nama', '$email', '$password_hash', 'user')
");

$id_user = mysqli_insert_id($conn);

mysqli_query($conn, "
    INSERT INTO pelanggan (id_user, no_hp, alamat)
    VALUES ('$id_user', '$no_hp', '$alamat')
");

echo "<script>
    alert('Registrasi berhasil! Silakan login.');
    window.location='login.php';
</script>";
exit;
