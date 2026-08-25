<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id_user = (int) $_GET['id'];

$query = mysqli_prepare($conn, "SELECT * FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($query, "i", $id_user);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$p = mysqli_fetch_assoc($result);

if (!$p) {
    echo "User tidak ditemukan.";
    exit;
}

if (isset($_POST['update'])) {
    $foto_lama    = $_POST['foto_lama'];
    $username     = $_POST['username'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $nomor_telp   = $_POST['nomor_telp'];
    $alamat       = $_POST['alamat'];
    $role         = $_POST['role'];

    mysqli_begin_transaction($conn);

    // Proses upload foto baru jika ada
    if ($_FILES['foto']['name'] != '' && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $ext_baru = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $foto     = uniqid() . '.' . $ext_baru;
        move_uploaded_file($_FILES['foto']['tmp_name'], '../images_data/' . $foto);
    } else {
        $foto = $foto_lama;
    }

    try {
        $stmt1 = mysqli_prepare($conn, "UPDATE users SET foto = ?, username = ?, nama_lengkap = ?, nomor_telp = ?, alamat = ?, role = ? WHERE id_user = ?");
        mysqli_stmt_bind_param($stmt1, "ssssssi",
            $foto, $username, $nama_lengkap,
            $nomor_telp, $alamat, $role, $id_user
        );
        mysqli_stmt_execute($stmt1);

        mysqli_commit($conn);

        echo "<script>alert('Profil berhasil diperbarui!'); window.location='detail_user.php?id=" . $id_user . "';</script>";

    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<p style='color:red'>Gagal memperbarui profil: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User (Admin) - FastPair</title>
    <link rel="stylesheet" href="../css/edit_profil_user.css">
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
                <li><a href="daftar_servis.php">Daftar Servis</a></li>
                <li><a href="daftar_user.php" class="active">Daftar User</a></li>
                <li><a href="profil.php">Profil</a></li>
            </ul>
        </nav>
    </header>

    <!-- ===== MAIN ===== -->
    <div class="page-wrapper">
        <div class="form-card">

            <h2 class="form-card-title">Edit User</h2>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($p['foto']) ?>">

                <!-- Avatar Upload -->
                <div class="avatar-upload-wrap">
                    <div class="avatar-preview">
                        <img src="../images_data/<?= htmlspecialchars($p['foto']) ?>"
                             alt="Foto Profil"
                             id="avatar-preview">
                        <label for="foto" title="Ganti foto">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                <circle cx="12" cy="13" r="4"/>
                            </svg>
                        </label>
                        <input type="file" id="foto" name="foto"
                               accept=".jpg,.jpeg,.png"
                               onchange="gantiAvatar(event)">
                    </div>
                    <span class="avatar-upload-hint">Arahkan ke foto lalu klik untuk menggantinya</span>
                </div>

                <div class="form-fields">

                    <!-- Username -->
                    <div class="field-group">
                        <label for="username">Username :</label>
                        <input type="text" id="username" name="username"
                               value="<?= htmlspecialchars($p['username']) ?>" required>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="field-group">
                        <label for="nama_lengkap">Nama Lengkap :</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap"
                               value="<?= htmlspecialchars($p['nama_lengkap']) ?>" required>
                    </div>

                    <!-- No. Telepon -->
                    <div class="field-group">
                        <label for="nomor_telp">No. Telepon :</label>
                        <input type="text" id="nomor_telp" name="nomor_telp"
                               value="<?= htmlspecialchars($p['nomor_telp']) ?>" required>
                    </div>

                    <!-- Alamat -->
                    <div class="field-group">
                        <label for="alamat">Alamat :</label>
                        <textarea id="alamat" name="alamat" required><?= htmlspecialchars($p['alamat']) ?></textarea>
                    </div>

                    <!-- Role -->
                    <div class="field-group">
                        
                        <label for="role">Role :</label>
                        <select id="role" name="role" required>
                            <option value="user" <?= $p['role'] === 'user' ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= $p['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>

                </div>

                <!-- Tombol Aksi -->
                <div class="form-actions">
                    <button type="submit" name="update" class="btn-simpan">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                    <a href="detail_user.php?id=<?= $p['id_user'] ?>" class="btn-batal">Batal</a>
                </div>

            </form>
        </div>
    </div>

    <script>
        function gantiAvatar(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('avatar-preview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    </script>

</body>
</html>
