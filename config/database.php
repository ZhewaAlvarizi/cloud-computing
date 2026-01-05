<?php
// Mengambil data dari Environment Variables Azure
$host = getenv('DB_HOST') ?: "32i62o.h.filess.io";
$port = getenv('DB_PORT') ?: "61031";
$user = getenv('DB_USER') ?: "Perpustakaan_avoidfully";
$pass = getenv('DB_PASS') ?: "ab63f4b22d1fec63d76c7cc67a65bc32c782aff9";
$db   = getenv('DB_NAME') ?: "Perpustakaan_avoidfully";

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>