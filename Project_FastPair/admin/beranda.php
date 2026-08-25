<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT servis.id_servis, servis.gambar, servis.nama_barang, kategori_barang.nama_kategori, servis.keluhan, status_servis.nama_status, servis.keterangan, servis.tanggal_masuk, transaksi_servis.biaya, transaksi_servis.status_transaksi FROM servis 
inner join kategori_barang on servis.id_kategori = kategori_barang.id_kategori
inner join status_servis on servis.id_status = status_servis.id_status
left join transaksi_servis on servis.id_servis = transaksi_servis.id_servis
where status_servis.nama_status != 'selesai'
order by tanggal_masuk asc limit 4";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Admin - FarPair</title>
    <link rel="stylesheet" href="../css/beranda_user.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo">
            FastPair <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 59 59" fill="none">
            <path d="M26.4449 26.445L11.1692 11.171" stroke="black" stroke-width="4"/>
            <path d="M8.11384 15.7532L15.7517 8.11621L6.58627 3.534L3.53112 6.58881L8.11384 15.7532ZM53.8647 20.2591C55.3315 18.7937 56.3406 16.9336 56.7691 14.9051C57.1977 12.8767 57.0271 10.7674 56.2783 8.83409L51.9339 13.178H45.8236V7.06841L50.168 2.72448C48.2343 1.97404 46.1242 1.80211 44.0945 2.22965C42.0649 2.65719 40.2034 3.66573 38.7369 5.1324C37.2704 6.59907 36.2621 8.46056 35.835 10.4901C35.4079 12.5196 35.5803 14.6295 36.3312 16.5627L16.5644 36.3304C14.6309 35.5795 12.5208 35.4071 10.491 35.8342C8.46129 36.2613 6.59959 37.2694 5.13275 38.7358C3.66592 40.2021 2.65726 42.0634 2.22967 44.0928C1.80209 46.1222 1.97403 48.2322 2.72456 50.1656L7.06593 45.8217H13.1762V51.9313L8.8318 56.2752C10.765 57.0256 12.8746 57.1978 14.9039 56.7708C16.9332 56.3438 18.7945 55.336 20.2612 53.8701C21.7279 52.4042 22.7366 50.5436 23.1646 48.5147C23.5926 46.4859 23.4213 44.3763 22.6716 42.4431L42.4446 22.6724C44.3773 23.4198 46.4856 23.5896 48.513 23.1612C50.5405 22.7328 52.3997 21.7245 53.8647 20.2591Z" stroke="black" stroke-width="4" stroke-linejoin="round"/>
            <path d="M28.8796 37.1369L46.0007 54.256C46.3838 54.6398 46.8388 54.9442 47.3397 55.152C47.8406 55.3597 48.3776 55.4667 48.9199 55.4667C49.4622 55.4667 49.9992 55.3597 50.5001 55.152C51.001 54.9442 51.456 54.6398 51.8391 54.256L54.2588 51.8366C54.6426 51.4535 54.9471 50.9986 55.1549 50.4977C55.3626 49.9969 55.4696 49.46 55.4696 48.9177C55.4696 48.3755 55.3626 47.8386 55.1549 47.3377C54.9471 46.8369 54.6426 46.3819 54.2588 45.9989L37.1377 28.8797" stroke="black" stroke-width="4" stroke-linejoin="round"/>
            </svg> </div>
        <nav>
            <ul>
                <li><a href="beranda.php" class="active">Beranda</a></li>
                <li><a href="daftar_servis.php">Daftar Servis</a></li>
                <li><a href="daftar_user.php">Daftar User</a></li>
                <li><a href="profil.php">Profil</a></li>
            </ul>
        </nav>
    </header>
    
    <!-- ===== HERO / GREETING ===== -->
    <section id="hero" class="hero">
        <h1>
            <span>Halo, admin</span>
            <span><?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
        </h1>
        <p class="subtitle">Mari selesaikan masalah device pelanggan!</p>
        <hr class="hero-divider">
    </section>

    <!-- ===== DAFTAR SERVIS TERAKHIR ===== -->
    <p class="section-label">Daftar Servis Yang Belum Selesai :</p>

    <div class="container">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="card">
            <div class="card-img-wrap">
                <img src="../images_data/<?= htmlspecialchars($row['gambar']) ?>"
                     alt="<?= htmlspecialchars($row['nama_barang']) ?>">
            </div>
            <div class="card-body">
                <h3><?= htmlspecialchars($row['nama_barang']) ?></h3>

                <span class="badge"><?= htmlspecialchars($row['nama_kategori']) ?></span>

                <div class="card-row">
                    <strong>Keluhan :</strong>
                    <p><?= htmlspecialchars($row['keluhan']) ?></p>
                </div>

                <?php if (htmlspecialchars($row['nama_status']) == 'Menunggu') {
                    echo '<div class="status-label-menunggu">Menunggu</div>';
                } elseif (htmlspecialchars($row['nama_status']) == 'Proses') {
                    echo '<div class="status-label-proses">Proses</div>';
                } else {
                    echo '<div class="status-label-selesai">' . htmlspecialchars($row['nama_status']) . '</div>';
                }
                ?>

                <div class="card-row">
                    <strong>Catatan Admin :</strong>
                    <p><?= htmlspecialchars($row['keterangan']) ?></p>
                </div>  

                <?php if (!empty($row['status_transaksi'])): ?>
                <div class="card-row">
                    <strong>Status Transaksi :</strong>
                    <?php if (htmlspecialchars($row['status_transaksi']) == 'Belum dibayar') {
                    echo '<div class="status-label-menunggu">Belum dibayar</div>';
                } elseif (htmlspecialchars($row['status_transaksi']) == 'Sudah dibayar') {
                    echo '<div class="status-label-selesai">Sudah dibayar</div>';
                }?>
                </div>
                <?php endif; ?>

                <div class="card-link">
                    <a href="detail_servis.php?id=<?= $row['id_servis'] ?>">Lihat Detail</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- ===== TOMBOL LAINNYA ===== -->
    <div class="lainnya-wrap">
        <a href="daftar_servis.php" class="btn-lainnya">Lainnya</a>
    </div>

    <!-- ===== FOOTER ===== -->
    <footer>
        <p>&copy; 2026 FastPair. All rights reserved.</p>
    </footer>
</body>
</html>