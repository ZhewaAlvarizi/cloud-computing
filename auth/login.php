<?php
session_start();
require_once "../config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];

// 1. Cari user berdasarkan username saja
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // 2. Verifikasi password yang di-hash
    if (password_verify($password, $user['password'])) {
        
        // Cek jika akun diblokir
        if ($user['status'] === 'blocked') {
            echo "<script>alert('Akun anda diblokir oleh admin'); window.history.back();</script>";
            exit;
        }

        $_SESSION['user'] = $user;
        
        // Redireksi sesuai role
        if ($user['role'] === 'admin') {
            header("Location: ../admin.php");
        } else {
            header("Location: ../user.php");
        }
    } else {
        echo "<script>alert('Password salah'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Username tidak ditemukan'); window.history.back();</script>";
}
?>