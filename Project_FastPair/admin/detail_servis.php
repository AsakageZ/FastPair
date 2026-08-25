<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id_servis = intval($_GET['id']);

$query = "SELECT servis.*, kategori_barang.nama_kategori, status_servis.nama_status, transaksi_servis.biaya, transaksi_servis.status_transaksi, users.nama_lengkap, users.id_user
          FROM servis
          INNER JOIN kategori_barang  ON servis.id_kategori = kategori_barang.id_kategori
          INNER JOIN status_servis    ON servis.id_status   = status_servis.id_status
          INNER JOIN transaksi_servis ON servis.id_servis   = transaksi_servis.id_servis
          INNER JOIN users            ON servis.id_user     = users.id_user
          WHERE servis.id_servis = ?";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id_servis);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Servis - FastPair</title>
    <link rel="stylesheet" href="../css/detail_servis_user.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <!-- ===== HEADER ===== -->
    <header>
        <div class="logo">
            FastPair <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 59 59" fill="none">
            <path d="M26.4449 26.445L11.1692 11.171" stroke="black" stroke-width="4"/>
            <path d="M8.11384 15.7532L15.7517 8.11621L6.58627 3.534L3.53112 6.58881L8.11384 15.7532ZM53.8647 20.2591C55.3315 18.7937 56.3406 16.9336 56.7691 14.9051C57.1977 12.8767 57.0271 10.7674 56.2783 8.83409L51.9339 13.178H45.8236V7.06841L50.168 2.72448C48.2343 1.97404 46.1242 1.80211 44.0945 2.22965C42.0649 2.65719 40.2034 3.66573 38.7369 5.1324C37.2704 6.59907 36.2621 8.46056 35.835 10.4901C35.4079 12.5196 35.5803 14.6295 36.3312 16.5627L16.5644 36.3304C14.6309 35.5795 12.5208 35.4071 10.491 35.8342C8.46129 36.2613 6.59959 37.2694 5.13275 38.7358C3.66592 40.2021 2.65726 42.0634 2.22967 44.0928C1.80209 46.1222 1.97403 48.2322 2.72456 50.1656L7.06593 45.8217H13.1762V51.9313L8.8318 56.2752C10.765 57.0256 12.8746 57.1978 14.9039 56.7708C16.9332 56.3438 18.7945 55.336 20.2612 53.8701C21.7279 52.4042 22.7366 50.5436 23.1646 48.5147C23.5926 46.4859 23.4213 44.3763 22.6716 42.4431L42.4446 22.6724C44.3773 23.4198 46.4856 23.5896 48.513 23.1612C50.5405 22.7328 52.3997 21.7245 53.8647 20.2591Z" stroke="black" stroke-width="4" stroke-linejoin="round"/>
            <path d="M28.8796 37.1369L46.0007 54.256C46.3838 54.6398 46.8388 54.9442 47.3397 55.152C47.8406 55.3597 48.3776 55.4667 48.9199 55.4667C49.4622 55.4667 49.9992 55.3597 50.5001 55.152C51.001 54.9442 51.456 54.6398 51.8391 54.256L54.2588 51.8366C54.6426 51.4535 54.9471 50.9986 55.1549 50.4977C55.3626 49.9969 55.4696 49.46 55.4696 48.9177C55.4696 48.3755 55.3626 47.8386 55.1549 47.3377C54.9471 46.8369 54.6426 46.3819 54.2588 45.9989L37.1377 28.8797" stroke="black" stroke-width="4" stroke-linejoin="round"/>
            </svg> </div>
        <nav>
            <ul>
                <li><a href="beranda.php">Beranda</a></li>
                <li><a href="daftar_servis.php" class="active">Daftar Servis</a></li>
                <li><a href="daftar_user.php">Daftar User</a></li>
                <li><a href="profil.php">Profil</a></li>
            </ul>
        </nav>
    </header>

    <!-- ===== MAIN ===== -->
    <div class="page-wrapper">
        <div class="detail-card">

            <h2 class="detail-card-title">Detail Servis (admin) :</h2>
            <hr class="form-divider">

            <!-- Foto Barang -->
            <span class="foto-label">Foto Barang :</span>
            <div class="foto-wrap">
                <img src="../images_data/<?= htmlspecialchars($data['gambar']) ?>"
                     alt="<?= htmlspecialchars($data['nama_barang']) ?>">
            </div>

            <!-- Info List -->
            <div class="info-list">

                <div class="info-row">
                    <span class="info-label">Nama Barang :</span>
                    <span class="info-value"><?= htmlspecialchars($data['nama_barang']) ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Kategori :</span>
                    <span class="info-value"><?= htmlspecialchars($data['nama_kategori']) ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Keluhan :</span>
                    <span class="info-value"><?= htmlspecialchars($data['keluhan']) ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Status :</span>
                    <span class="info-value">

                    <?php if (htmlspecialchars($data['nama_status']) == 'Menunggu') {
                    echo '<div class="status-label-menunggu">Menunggu</div>';
                } elseif (htmlspecialchars($data['nama_status']) == 'Proses') {
                    echo '<div class="status-label-proses">Proses</div>';
                } else {
                    echo '<div class="status-label-selesai">' . htmlspecialchars($data['nama_status']) . '</div>';
                }
                ?>

                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Catatan Admin :</span>
                    <span class="info-value"><?= htmlspecialchars($data['keterangan'] ?: '-') ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Tanggal Pengajuan :</span>
                    <span class="info-value"><?= htmlspecialchars($data['tanggal_masuk']) ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Biaya :</span>
                    <span class="info-value">Rp <?= number_format($data['biaya'], 0, ',', '.') ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Status pembayaran :</span>
                    <span class="info-value">
                        <?php if (htmlspecialchars($data['status_transaksi']) == 'Belum dibayar') {
                    echo '<div class="status-label-menunggu">Belum dibayar</div>';
                } elseif (htmlspecialchars($data['status_transaksi']) == 'Sudah dibayar') {
                    echo '<div class="status-label-selesai">Sudah dibayar</div>';
                }?>
                </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nama Pelanggan :</span>
                    <span class="info-value"><?= htmlspecialchars($data['nama_lengkap']) ?></span>
                </div>

            </div>

            <!-- Tombol Aksi -->
            <div class="detail-actions">
                <a href="hapus_servis.php?id=<?= htmlspecialchars($data['id_servis']) ?>" class="btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus servis ini?')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2.5"
                         stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6L18.3333 19.3333C18.2778 20.3889 17.5556 21.3333 16.5 21.3333H7.5C6.44444 21.3333 5.72222 20.3889 5.66667 19.3333L5 6M10 11V17M14 11V17"/>
                    </svg>Hapus</a>
                <a href="daftar_servis.php" class="btn-batal">Batal</a>
                <a href="edit_detail.php?id=<?= htmlspecialchars($data['id_servis']) ?>" class="btn-edit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2.5"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>Edit</a>
            </div>

        </div>
    </div>

</body>
</html>