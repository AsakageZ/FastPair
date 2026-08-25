<?php
session_start();
include '../includes/koneksi.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = (int) $_GET['id'];

// ambil foto user
$stmt_img = mysqli_prepare($conn, "SELECT foto FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt_img, "i", $id);
mysqli_stmt_execute($stmt_img);

$result = mysqli_stmt_get_result($stmt_img);
$row = mysqli_fetch_assoc($result);

// hapus file foto
if ($row && !empty($row['foto'])) {

    $foto_path = '../images_data/' . $row['foto'];

    if (file_exists($foto_path)) {
        unlink($foto_path);
    }
}

// delete user
$stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

echo "<script>
    alert('Akun berhasil dihapus!');
    window.location='daftar_user.php';
</script>";
?>