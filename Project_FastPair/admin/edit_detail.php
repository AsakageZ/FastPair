<?php
session_start();
include '../includes/koneksi.php';
include '../includes/notifikasi_helper.php'; // <-- helper notifikasi

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id_servis = (int) $_GET['id'];

$query = mysqli_prepare($conn, "SELECT servis.*, transaksi_servis.biaya, transaksi_servis.status_transaksi
    FROM servis
    INNER JOIN transaksi_servis ON servis.id_servis = transaksi_servis.id_servis
    WHERE servis.id_servis = ?");
mysqli_stmt_bind_param($query, "i", $id_servis);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$p = mysqli_fetch_assoc($result);

if (!$p) {
    echo "Servis tidak ditemukan.";
    exit;
}

if (isset($_POST['update'])) {
    $gambar_lama      = $_POST['gambar_lama'];
    $nama_barang      = $_POST['nama_barang'];
    $keluhan          = $_POST['keluhan'];
    $id_status_baru   = (int) $_POST['id_status'];
    $id_status_lama   = (int) $p['id_status'];   // status sebelum diubah
    $keterangan       = $_POST['keterangan'];
    $id_kategori      = $_POST['kategori'];
    $biaya            = $_POST['biaya'];
    $status_transaksi = $_POST['status_transaksi'];

    mysqli_begin_transaction($conn);

    // Proses upload gambar baru jika ada
    if ($_FILES['gambar']['name'] != '' && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $ext_baru = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $gambar   = uniqid() . '.' . $ext_baru;
        move_uploaded_file($_FILES['gambar']['tmp_name'], '../images_data/' . $gambar);
    } else {
        $gambar = $gambar_lama;
    }

    try {
        // Update servis
        $stmt1 = mysqli_prepare($conn, "UPDATE servis
            SET gambar = ?, nama_barang = ?, id_kategori = ?, keluhan = ?,
                id_status = ?, keterangan = ?
            WHERE id_servis = ?");
        mysqli_stmt_bind_param($stmt1, "ssisisi",
            $gambar, $nama_barang, $id_kategori,
            $keluhan, $id_status_baru, $keterangan, $id_servis);
        mysqli_stmt_execute($stmt1);

        // Update transaksi
        $stmt2 = mysqli_prepare($conn, "UPDATE transaksi_servis SET biaya = ?, status_transaksi = ? WHERE id_servis = ?");
        mysqli_stmt_bind_param($stmt2, "isi", $biaya, $status_transaksi, $id_servis);
        mysqli_stmt_execute($stmt2);

        // =============================================
        // TRIGGER NOTIFIKASI — jika status jadi Selesai
        // =============================================
        buatNotifikasiSelesai($conn, $id_servis, $id_status_baru, $id_status_lama);

        mysqli_commit($conn);

        echo "<script>alert('Data berhasil diperbarui!'); window.location='detail_servis.php?id=$id_servis';</script>";

    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<p style='color:red'>Gagal memperbarui servis: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Detail Servis - FastPair</title>
    <link rel="stylesheet" href="../css/edit_detail_user.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <!-- ===== HEADER ===== -->
    <header>
        <a href="beranda.php" class="logo">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2.2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
            </svg>
            FastPair
        </a>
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
        <div class="form-card">

            <h2 class="form-card-title">Edit Detail Servis</h2>

            <!-- Foto preview saat ini -->
            <div class="foto-preview-wrap">
                <img src="../images_data/<?= htmlspecialchars($p['gambar']) ?>"
                     alt="Foto Servis Saat Ini" id="foto-preview">
            </div>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($p['gambar']) ?>">

                <div class="form-fields">

                    <!-- Upload Gambar Baru -->
                    <div class="field-group">
                        <label>Ganti Foto Barang :</label>
                        <div class="upload-area">
                            <input type="file" name="gambar" id="gambar"
                                   accept=".jpg,.jpeg,.png" onchange="gantiPreview(event)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            <div class="upload-area-text">
                                <strong>Klik untuk upload foto baru</strong>
                                Format jpg, jpeg, png
                            </div>
                        </div>
                    </div>

                    <!-- Nama Barang -->
                    <div class="field-group">
                        <label for="nama_barang">Nama Barang :</label>
                        <input type="text" id="nama_barang" name="nama_barang"
                               value="<?= htmlspecialchars($p['nama_barang']) ?>" required>
                    </div>

                    <!-- Kategori -->
                    <div class="field-group">
                        <label for="kategori">Kategori :</label>
                        <div class="select-wrapper">
                            <select id="kategori" name="kategori" required>
                                <?php
                                $res_kat = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori_barang");
                                while ($kat = mysqli_fetch_assoc($res_kat)) {
                                    $sel = ($kat['id_kategori'] == $p['id_kategori']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($kat['id_kategori']) . "' $sel>"
                                       . htmlspecialchars($kat['nama_kategori']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Keluhan -->
                    <div class="field-group">
                        <label for="keluhan">Keluhan :</label>
                        <textarea id="keluhan" name="keluhan" required><?= htmlspecialchars($p['keluhan']) ?></textarea>
                    </div>

                    <!-- Status Servis -->
                    <div class="field-group">
                        <label for="id_status">Status Servis :</label>
                        <div class="select-wrapper">
                            <select id="id_status" name="id_status" required>
                                <?php
                                $res_st = mysqli_query($conn, "SELECT id_status, nama_status FROM status_servis");
                                while ($st = mysqli_fetch_assoc($res_st)) {
                                    $sel = ($st['id_status'] == $p['id_status']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($st['id_status']) . "' $sel>"
                                       . htmlspecialchars($st['nama_status']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <!-- Hint notifikasi -->
                        <p class="field-hint notif-hint">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2.2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                            Jika status diubah ke <strong>Selesai</strong>, user akan otomatis menerima notifikasi.
                        </p>
                    </div>

                    <!-- Keterangan Admin -->
                    <div class="field-group">
                        <label for="keterangan">Catatan Admin :</label>
                        <textarea id="keterangan" name="keterangan"><?= htmlspecialchars($p['keterangan']) ?></textarea>
                    </div>

                    <!-- Biaya -->
                    <div class="field-group">
                        <label for="biaya">Biaya (Rp) :</label>
                        <input type="number" id="biaya" name="biaya" min="0"
                               value="<?= htmlspecialchars($p['biaya']) ?>">
                    </div>

                    <!-- Status Transaksi -->
                    <div class="field-group">
                        <label for="status_transaksi">Status Pembayaran :</label>
                        <div class="select-wrapper">
                            <select id="status_transaksi" name="status_transaksi" required>
                                <option value="Belum dibayar" <?= ($p['status_transaksi'] == 'Belum dibayar') ? 'selected' : '' ?>>Belum dibayar</option>
                                <option value="Sudah dibayar" <?= ($p['status_transaksi'] == 'Sudah dibayar') ? 'selected' : '' ?>>Sudah dibayar</option>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- Tombol Aksi -->
                <div class="form-actions">
                    <a href="detail_servis.php?id=<?= $id_servis ?>" class="btn-kembali">Kembali</a>
                    <button type="submit" name="update" class="btn-update">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function gantiPreview(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('foto-preview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    </script>

</body>
</html>
