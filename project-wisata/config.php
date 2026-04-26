<?php
$host = "127.0.0.1";
$user = "root";
$pass = "admin";
$db   = "db_pariwisata";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>