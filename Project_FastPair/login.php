<?php
session_start();
include 'includes/koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id_user, username, password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['id_user']   = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == "admin") {
            header("Location: admin/beranda.php");
        } else {
            header("Location: user/beranda.php");
        }
        exit();
    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FastPair</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Log In Akun<br>FastPair</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="username" style="margin-bottom: 10px;">Masukkan Username :</label><br>
                        <input type="text" name="username" placeholder="Username" required style="margin-bottom: 10px; padding-left: 10px;"><br><br>
                    </div>

                    <div class="form-group">
                        <label for="password" style="margin-bottom: 10px;">Masukkan Password :</label><br>
                        <input type="password" name="password" placeholder="Password" required style="margin-bottom: 10px; padding-left: 10px;"><br><br>
                    </div>
                </div>
                <div class="container-btn">
                    <button type="submit" name="login">Log In</button>
                </div>
            </form>
            <span><div id="atau">Atau</div></span>
            <p id="belum-punya-akun">belum punya akun? <a id="register-link" href="register.php">Register akun</a></p>
        </div>
    </div>
    <footer>
        <p class="footer">FastPair &copy; Copyright 2026. Semua Hak Dilindungi.</p>
    </footer>
</body>
</html>