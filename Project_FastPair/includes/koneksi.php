<?php
$host = "localhost";
$username = "root";
$password = "root";
$database = "project_fastpair";

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>