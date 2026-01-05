<?php
$getCat = mysqli_query($conn, "SELECT * FROM categories ORDER BY tipe, nama_genre");
while($cat = mysqli_fetch_assoc($getCat)) {
    echo "<option value='".$cat['id']."'>".$cat['nama_genre']."</option>";
}
?>