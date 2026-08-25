<?php
session_start();
include 'includes/koneksi.php';

if (isset($_POST['register'])) {
    $username     = $_POST['username'];
    $nama_lengkap    = $_POST['nama_lengkap'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $nomor_telp = $_POST['nomor_telp'];
    $alamat = $_POST['alamat'];
    $role     = 'user';

    if ($password !== $confirm_password) {
        echo "Password tidak sama!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
    }

    $cek = mysqli_prepare($conn, "SELECT id_user FROM users WHERE username = ?");
    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, nama_lengkap, password, nomor_telp, alamat, role) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssss", $username, $nama_lengkap, $hash, $nomor_telp, $alamat, $role);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Berhasil Daftar!'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Gagal mendaftar, coba lagi!');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FastPair</title>
    <link rel="stylesheet" href="css/register.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Register Akun<br>FastPair</h2>
            <form method="POST">
                <div class="form-grid">
                <div class="form-group">
                    <label for="username">Masukkan Username :</label><br>
                    <input type="text" name="username" placeholder="Username" required style="margin-bottom: 10px; padding-left: 10px;"><br><br>
                </div>

                <div class="form-group">
                    <label for="nama_lengkap">Masukkan Nama Lengkap :</label><br>
                    <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required style="margin-bottom: 10px; padding-left: 10px;"><br><br>
                </div>

                <div class="form-group">
                    <label for="password">Masukkan Password :</label><br>
                    <input type="password" name="password" placeholder="Password" required style="margin-bottom: 10px; padding-left: 10px;"><br><br>
                </div>

                <div class="form-group">
                    <label for="password">Konfirmasi Password :</label><br>
                    <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required style="margin-bottom: 10px; padding-left: 10px;"><br><br>
                </div>

                <div class="form-group">
                    <label for="nomor_telp">Masukkan Nomor Telepon :</label><br>
                    <input type="text" name="nomor_telp" placeholder="+62-XXX-XXXX-XXXX" required style="margin-bottom: 10px; padding-left: 10px;"><br><br>
                </div>

                <div class="form-group">
                    <label for="alamat">Masukkan Alamat lengkap :</label><br>
                    <input type="text" name="alamat" placeholder="jalan, desa/kelurahan, kecamatan" required style="margin-bottom: 10px; padding-left: 10px;"><br><br>
                </div>
                </div>

                <div class="container-btn">
                    <button type="submit" name="register">Register</button>
                </div>
            </form>
            <span><div id="atau">Atau</div></span>
            <p id="sudah-punya-akun">Sudah punya akun? <a id="login-link" href="login.php">Log in akun</a></p>
        </div>
    </div>
    <footer>
        <p class="footer">FastPair &copy; Copyright 2026. Semua Hak Dilindungi.</p>
    </footer>
</body>
</html>