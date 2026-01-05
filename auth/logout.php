<?php
session_start(); // Memulai sesi agar bisa dihapus
session_unset(); // Menghapus semua variabel sesi
session_destroy(); // Menghancurkan sesi

// Mengarahkan kembali ke halaman login utama
header("Location: ../index.php"); 
exit;