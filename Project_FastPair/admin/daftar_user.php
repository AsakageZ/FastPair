<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// =============================================
// PAGINATION PARAMS
// =============================================
$per_page = 15;
$halaman  = isset($_GET['halaman']) ? max(1, (int) $_GET['halaman']) : 1;
$offset   = ($halaman - 1) * $per_page;

// =============================================
// QUERY TOTAL
// =============================================
$total_data    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$total_halaman = (int) ceil($total_data / $per_page);
$halaman       = min($halaman, max(1, $total_halaman));

// =============================================
// QUERY DATA UTAMA
// =============================================
$stmt = mysqli_prepare($conn, "SELECT id_user, foto, username, nama_lengkap, role
    FROM users
    ORDER BY id_user ASC
    LIMIT ? OFFSET ?");

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "ii", $per_page, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Helper query string tanpa halaman
function buildQuery($params = []) {
    $base = $_GET;
    unset($base['halaman']);
    $merged = array_merge($base, $params);
    $merged = array_filter($merged, fn($v) => $v !== '' && $v !== null);
    return http_build_query($merged);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User - FastPair</title>
    <link rel="stylesheet" href="../css/daftar_user.css">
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
    <main class="page-content">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <h2 class="page-title">Daftar User</h2>
        </div>

        <!-- INFO ROW -->
        <div class="info-row">
            <span>
                Menampilkan
                <strong><?= min($offset + 1, max($total_data, 0)) ?>–<?= min($offset + $per_page, $total_data) ?></strong>
                dari <strong><?= $total_data ?></strong> user
            </span>
            <span>Halaman <strong><?= $halaman ?></strong> dari <strong><?= max($total_halaman, 1) ?></strong></span>
        </div>

        <!-- TABLE CARD -->
        <div class="table-card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total_data === 0): ?>
                        <tr class="empty-row">
                            <td colspan="5">Belum ada data user.</td>
                        </tr>
                        <?php endif; ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <!-- Foto -->
                            <td class="avatar-td">
                                <img src="../images_data/<?= htmlspecialchars($row['foto']) ?>"
                                     alt="<?= htmlspecialchars($row['username']) ?>">
                            </td>

                            <!-- Username -->
                            <td><?= htmlspecialchars($row['username']) ?></td>

                            <!-- Nama Lengkap -->
                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>

                            <!-- Role (badge warna) -->
                            <td>
                                <?php $badge = ($row['role'] === 'admin') ? 'badge-admin' : 'badge-user'; ?>
                                <span class="badge <?= $badge ?>">
                                    <?= htmlspecialchars($row['role']) ?>
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td>
                                <div class="aksi-wrap">
                                    <a href="detail_user.php?id=<?= $row['id_user'] ?>" class="btn-lihat">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        Lihat
                                    </a>
                                    <a href="hapus_akun.php?id=<?= $row['id_user'] ?>"
                                       class="btn-hapus"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus user <?= htmlspecialchars(addslashes($row['username'])) ?>?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                            <path d="M10 11v6M14 11v6"/>
                                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                        </svg>
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ===== PAGINATION ===== -->
        <?php if ($total_halaman > 1): ?>
        <nav class="pagination" aria-label="Navigasi halaman">

            <!-- Sebelumnya -->
            <?php if ($halaman > 1): ?>
            <a href="?<?= buildQuery(['halaman' => $halaman - 1]) ?>" class="page-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
                Sebelumnya
            </a>
            <?php else: ?>
            <span class="page-disabled">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
                Sebelumnya
            </span>
            <?php endif; ?>

            <!-- Nomor Halaman -->
            <?php
            $range = 2;
            $start = max(1, $halaman - $range);
            $end   = min($total_halaman, $halaman + $range);
            ?>

            <?php if ($start > 1): ?>
                <a href="?<?= buildQuery(['halaman' => 1]) ?>" class="page-num">1</a>
                <?php if ($start > 2): ?><span style="color:var(--text-muted);padding:0 2px">…</span><?php endif; ?>
            <?php endif; ?>

            <?php for ($i = $start; $i <= $end; $i++): ?>
                <?php if ($i === $halaman): ?>
                <span class="page-num-active"><?= $i ?></span>
                <?php else: ?>
                <a href="?<?= buildQuery(['halaman' => $i]) ?>" class="page-num"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($end < $total_halaman): ?>
                <?php if ($end < $total_halaman - 1): ?><span style="color:var(--text-muted);padding:0 2px">…</span><?php endif; ?>
                <a href="?<?= buildQuery(['halaman' => $total_halaman]) ?>" class="page-num"><?= $total_halaman ?></a>
            <?php endif; ?>

            <!-- Selanjutnya -->
            <?php if ($halaman < $total_halaman): ?>
            <a href="?<?= buildQuery(['halaman' => $halaman + 1]) ?>" class="page-next">
                Selanjutnya
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
            <?php else: ?>
            <span class="page-disabled">
                Selanjutnya
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </span>
            <?php endif; ?>

        </nav>
        <?php endif; ?>

    </main>

    <!-- ===== FOOTER ===== -->
    <footer>
        <p>&copy; 2026 FastPair. All rights reserved.</p>
    </footer>

</body>
</html>