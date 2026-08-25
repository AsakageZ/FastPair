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

// ambil gambar
$stmt_img = mysqli_prepare($conn, "SELECT gambar FROM servis WHERE id_servis = ?");
mysqli_stmt_bind_param($stmt_img, "i", $id);
mysqli_stmt_execute($stmt_img);

$result = mysqli_stmt_get_result($stmt_img);
$row = mysqli_fetch_assoc($result);

// hapus file gambar
if ($row && !empty($row['gambar'])) {

    $gambar_path = '../images_data/' . $row['gambar'];

    if (file_exists($gambar_path)) {
        unlink($gambar_path);
    }
}

// transaction
mysqli_begin_transaction($conn);

try {

    // hapus transaksi
    $stmt1 = mysqli_prepare($conn, "DELETE FROM transaksi_servis WHERE id_servis = ?");
    mysqli_stmt_bind_param($stmt1, "i", $id);
    mysqli_stmt_execute($stmt1);

    // hapus servis
    $stmt2 = mysqli_prepare($conn, "DELETE FROM servis WHERE id_servis = ?");
    mysqli_stmt_bind_param($stmt2, "i", $id);
    mysqli_stmt_execute($stmt2);

    mysqli_commit($conn);

    echo "<script>
        alert('Data berhasil dihapus!');
        window.location='beranda.php';
    </script>";

} catch (Exception $e) {

    mysqli_rollback($conn);

    echo "<pre>";
    echo "ERROR: " . $e->getMessage();
    echo "</pre>";
}
?>