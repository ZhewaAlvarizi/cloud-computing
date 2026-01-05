<?php
require_once "../config/database.php";

$username = $_POST['username'];
// GANTI hash('sha256') dengan password_hash yang lebih aman
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Cek apakah username sudah ada
$check = $conn->prepare("SELECT id FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    die("Username sudah terdaftar! <a href='../index.php'>Kembali</a>");
}

// Simpan user baru dengan role 'user'
$stmt = $conn->prepare("INSERT INTO users (username, password, role, status) VALUES (?, ?, 'user', 'aktif')");
$stmt->bind_param("ss", $username, $password);

if ($stmt->execute()) {
    header("Location: ../index.php?success=registered");
} else {
    echo "Gagal mendaftar.";
}