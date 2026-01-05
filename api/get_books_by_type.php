<?php
require_once "../config/database.php";
$tipe = $_GET['tipe'];
$query = "SELECT b.*, c.nama_genre FROM books b JOIN categories c ON b.category_id = c.id WHERE c.tipe = '$tipe'";
$res = mysqli_query($conn, $query);
echo json_encode(mysqli_fetch_all($res, MYSQLI_ASSOC));