<?php
session_start();
require_once "../config/database.php";

if ($_SESSION['user']['role'] === 'admin') {
    $id = $_GET['id'];
    $res = mysqli_query($conn, "SELECT status FROM users WHERE id=$id");
    $u = mysqli_fetch_assoc($res);
    $status = ($u['status'] == 'aktif') ? 'blokir' : 'aktif';
    
    mysqli_query($conn, "UPDATE users SET status='$status' WHERE id=$id");
    header("Location: ../admin.php");
}