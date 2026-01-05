<?php
session_start();
require_once "../config/database.php";

if (isset($_SESSION['user']) && isset($_POST['book_id'])) {
    $user_id = $_SESSION['user']['id'];
    $book_id = $_POST['book_id'];
    
    // Set batas kembali 7 hari dari sekarang
    $tgl_kembali = date('Y-m-d H:i:s', strtotime('+7 days'));

    // 1. Kurangi stok buku
    mysqli_query($conn, "UPDATE books SET stok = stok - 1 WHERE id = $book_id AND stok > 0");
    
    if (mysqli_affected_rows($conn) > 0) {
        // 2. Catat di tabel borrow
        $stmt = $conn->prepare("INSERT INTO borrow (user_id, book_id, tgl_kembali) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $book_id, $tgl_kembali);
        echo $stmt->execute() ? "success" : "error";
    } else {
        echo "stok_habis";
    }
}