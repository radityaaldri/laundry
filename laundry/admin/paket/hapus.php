<?php
include '../../koneksi.php';

$id = $_GET['id'];

$cek = mysqli_query($conn, "
    SELECT id FROM cucian 
    WHERE id_paket = '$id'
");

if (mysqli_num_rows($cek) > 0) {
    echo "
    <script>
        alert('Paket tidak bisa dihapus karena sudah digunakan pada data cucian.');
        window.location='index.php';
    </script>
    ";
    exit;
}

mysqli_query($conn, "
    DELETE FROM paket 
    WHERE id_paket = '$id'
");

echo "
<script>
    alert('Paket berhasil dihapus');
    window.location='index.php';
</script>
";
exit;
?>
