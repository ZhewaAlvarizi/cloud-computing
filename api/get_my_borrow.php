<?php
session_start();
require_once "../config/database.php";
$uid = $_SESSION['user']['id'];
$q = mysqli_query($conn, "SELECT b.judul, br.tgl_pinjam, br.tgl_kembali FROM borrow br JOIN books b ON br.book_id = b.id WHERE br.user_id = $uid AND br.status='dipinjam'");
echo json_encode(mysqli_fetch_all($q, MYSQLI_ASSOC));