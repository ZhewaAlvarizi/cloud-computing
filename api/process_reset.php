<?php
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $ans  = $_POST['answer'];
    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // Cek apakah username dan jawaban cocok
    $query = "SELECT * FROM users WHERE username = ? AND security_answer = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $user, $ans);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Jika cocok, update password
        $update = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
        $update->bind_param("ss", $new_pass, $user);
        
        if ($update->execute()) {
            echo "<script>alert('Password berhasil diubah!'); window.location.href='../index.php';</script>";
        } else {
            echo "Terjadi kesalahan saat memperbarui password.";
        }
    } else {
        echo "<script>alert('Username atau Jawaban Salah!'); window.history.back();</script>";
    }
}
?>