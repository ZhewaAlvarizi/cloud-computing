<?php
session_start();
require_once "../config/database.php";
$uid = $_SESSION['user']['id']; $bid = $_POST['book_id'];
$limit = date('Y-m-d H:i:s', strtotime('+7 days'));

mysqli_query($conn, "UPDATE books SET stok = stok - 1 WHERE id = $bid AND stok > 0");
if(mysqli_affected_rows($conn) > 0) {
    $stmt = $conn->prepare("INSERT INTO borrow (user_id, book_id, tgl_kembali) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $uid, $bid, $limit);
    echo $stmt->execute() ? "success" : "error";
} else echo "empty";