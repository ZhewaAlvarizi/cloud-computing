<?php
require_once "../config/database.php";
$query = "SELECT books.*, categories.nama_genre 
          FROM books 
          LEFT JOIN categories ON books.category_id = categories.id";
$res = mysqli_query($conn, $query);
$data = mysqli_fetch_all($res, MYSQLI_ASSOC);
echo json_encode($data);