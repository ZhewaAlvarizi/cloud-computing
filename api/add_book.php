<?php
session_start();
require_once "../config/database.php";

// Cek apakah yang akses adalah admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Unauthorized");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = $_POST['judul'] ?? '';
    $penulis = $_POST['penulis'] ?? '';
    $stok    = $_POST['stok'] ?? 0;
    $cat_id  = $_POST['category_id'] ?? null;

    if (!empty($judul) && !empty($cat_id)) {
        $stmt = $conn->prepare("INSERT INTO books (judul, penulis, stok, category_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $judul, $penulis, $stok, $cat_id);
        
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "error: " . $conn->error;
        }
    } else {
        echo "missing_data";
    }
}
?>