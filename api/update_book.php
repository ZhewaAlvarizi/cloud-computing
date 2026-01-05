<?php
session_start();
require_once "../config/database.php";

if ($_SESSION['user']['role'] === 'admin') {
    $id    = $_POST['id'];
    $judul = $_POST['judul'];
    $pen = $_POST['penulis'];
    $stok  = $_POST['stok'];
    $cat   = $_POST['category_id'];

    $stmt = $conn->prepare("UPDATE books SET judul=?, penulis=?, stok=?, category_id=? WHERE id=?");
    $stmt->bind_param("ssiii", $judul, $pen, $stok, $cat, $id);
    
    if($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }
}
?>