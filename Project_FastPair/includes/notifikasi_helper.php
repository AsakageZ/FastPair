<?php

/**
 * Buat notifikasi ke user saat status servis berubah menjadi Selesai (id_status = 3)
 *
 * @param mysqli $conn      Koneksi database
 * @param int    $id_servis ID servis yang diupdate
 * @param int    $id_status_baru Status baru yang di-set admin
 * @param int    $id_status_lama Status sebelumnya
 */
function buatNotifikasiSelesai($conn, $id_servis, $id_status_baru, $id_status_lama) {

    // Hanya buat notifikasi kalau status berubah MENJADI Selesai (id = 3)
    if ((int)$id_status_baru !== 3 || (int)$id_status_lama === 3) {
        return;
    }

    // Ambil id_user dan nama_barang dari servis
    $stmt = mysqli_prepare($conn, "SELECT id_user, nama_barang FROM servis WHERE id_servis = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_servis);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$row) return;

    $id_user     = $row['id_user'];
    $nama_barang = $row['nama_barang'];
    $pesan       = "Servis perangkat \"$nama_barang\" Anda telah selesai diperbaiki. Silakan cek detail dan lakukan pembayaran jika belum.";

    // Cek apakah sudah ada notifikasi selesai untuk servis ini agar tidak duplikat
    $cek = mysqli_prepare($conn, "SELECT id_notifikasi FROM notifikasi WHERE id_servis = ? AND pesan LIKE '%selesai diperbaiki%'");
    mysqli_stmt_bind_param($cek, "i", $id_servis);
    mysqli_stmt_execute($cek);
    $ada = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));
    if ($ada) return;

    // Insert notifikasi baru
    $ins = mysqli_prepare($conn, "INSERT INTO notifikasi (id_user, id_servis, pesan, status_baca) VALUES (?, ?, ?, 'belum')");
    mysqli_stmt_bind_param($ins, "iis", $id_user, $id_servis, $pesan);
    mysqli_stmt_execute($ins);
}

/**
 * Hitung notifikasi belum dibaca milik user tertentu
 *
 * @param mysqli $conn
 * @param int    $id_user
 * @return int
 */
function hitungNotifBelumBaca($conn, $id_user) {
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total FROM notifikasi WHERE id_user = ? AND status_baca = 'belum'");
    mysqli_stmt_bind_param($stmt, "i", $id_user);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return (int)($row['total'] ?? 0);
}
