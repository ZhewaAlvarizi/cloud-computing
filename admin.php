<?php
session_start();
require_once "config/database.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/admin.css">
    <title>Admin Console | LIBSYS</title>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="logo">LIBSYS<span>.</span>PRO</div>
        <nav>
            <a class="active" onclick="showSection('dash', event)">Dashboard</a>
            <a onclick="showSection('m-books', event)">Manajemen Buku</a>
            <a onclick="showSection('m-users', event)">Manajemen User</a>
        </nav>
    </aside>
    <main class="main">
        <header class="topbar">
            <span class="page-title">Admin Console</span>
            <button class="btn danger" onclick="location.href='auth/logout.php'">Logout</button>
        </header>

        <section id="dash" class="content">
            <h2>Panel Kendali Admin</h2>
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap:20px; margin-top:20px;">
                <div class="stat-card"><h3>Dashboard Aktif</h3><p>Kelola Buku & Anggota</p></div>
            </div>
        </section>

        <section id="m-books" class="content hidden">
            <div style="display:flex; justify-content: space-between; margin-bottom: 20px;">
                <input type="text" id="adminSearch" placeholder="Cari buku..." onkeyup="searchBook()" style="width:40%; padding:10px; border-radius:10px; background:var(--card-bg); border:1px solid var(--glass-border); color:white;">
                <button class="btn primary" onclick="openModal()">+ Tambah Buku</button>
            </div>
            <table id="adminBookTable"></table>
        </section>

        <section id="m-users" class="content hidden">
            <h3>Daftar Anggota</h3>
            <table id="userTable">
                <tr><th>Username</th><th>Status</th><th>Aksi</th></tr>
                <?php
                $uQ = mysqli_query($conn, "SELECT * FROM users WHERE role='user'");
                while($u = mysqli_fetch_assoc($uQ)): ?>
                <tr>
                    <td><?= $u['username'] ?></td>
                    <td><span class="badge"><?= $u['status'] ?></span></td>
                    <td><button class="btn danger" onclick="location.href='api/toggle_user.php?id=<?= $u['id'] ?>'">Ubah Status</button></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </section>
    </main>
</div>

<div id="bookModal" class="modal">
    <form class="modal-box" onsubmit="saveBook(event)">
        <h3>Tambah Buku</h3>
        <input type="text" id="m_judul" placeholder="Judul" required>
        <input type="text" id="m_penulis" placeholder="Penulis" required>
        <input type="number" id="m_stok" placeholder="Stok" required>
        <select id="m_category_id" required>
            <?php
            $cat = mysqli_query($conn, "SELECT * FROM categories");
            while($c = mysqli_fetch_assoc($cat)) echo "<option value='{$c['id']}'>{$c['nama_genre']}</option>";
            ?>
        </select>
        <div class="modal-action">
            <button type="submit" class="btn primary">Simpan</button>
            <button type="button" class="btn danger" onclick="closeModal()">Batal</button>
        </div>
    </form>
</div>
<div id="editModal" class="modal">
    <form class="modal-box" onsubmit="updateBook(event)">
        <h3>Edit Data Buku</h3>
        <input type="hidden" id="e_id"> 
        
        <input type="text" id="e_judul" placeholder="Judul" required>
        <input type="text" id="e_penulis" placeholder="Penulis" required>
        <input type="number" id="e_stok" placeholder="Stok" required>
        
        <select id="e_category_id" required>
            <?php
            $cat = mysqli_query($conn, "SELECT * FROM categories");
            while($c = mysqli_fetch_assoc($cat)) {
                echo "<option value='{$c['id']}'>{$c['nama_genre']}</option>";
            }
            ?>
        </select>
        
        <div class="modal-action">
            <button type="submit" class="btn primary">Update Data</button>
            <button type="button" class="btn danger" onclick="closeEditModal()">Batal</button>
        </div>
    </form>
</div>
<section id="m-books" class="content hidden">
            <div style="display:flex; justify-content: space-between; margin-bottom: 20px;">
                <input type="text" id="adminSearch" placeholder="Cari buku..." onkeyup="searchBook()" style="width:40%; padding:10px; border-radius:10px; background:var(--card-bg); border:1px solid var(--glass-border); color:white;">
                <div style="display:flex; gap:10px;">
                    <button class="btn secondary" onclick="printData()" style="background: #27ae60; color: white; border: none; padding: 10px 15px; border-radius: 8px; cursor: pointer;">💾 Export PDF</button>
                    <button class="btn primary" onclick="openModal()">+ Tambah Buku</button>
                </div>
            </div>
            <table id="adminBookTable"></table>
        </section>

<script>
function printData() {
    // Memberikan judul pada halaman cetak
    const originalTitle = document.title;
    document.title = "Laporan_Data_Buku_LIBSYS";
    
    // Memicu dialog cetak browser
    window.print();
    
    // Mengembalikan judul asli
    document.title = originalTitle;
}
</script>

<style>
/* CSS KHUSUS UNTUK CETAK/EXPORT */
@media print {
    /* Sembunyikan elemen yang tidak perlu dicetak */
    .sidebar, .topbar, .btn, .modal, .modal-box, input[type="text"] {
        display: none !important;
    }
    
    /* Atur tampilan tabel agar rapi di kertas */
    .main {
        margin: 0;
        padding: 0;
        width: 100%;
    }
    
    .content {
        display: block !important;
        background: white !important;
        color: black !important;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        color: black !important;
    }

    th, td {
        border: 1px solid #333 !important;
        padding: 8px;
        text-align: left;
    }
    
    /* Pastikan section buku terlihat saat di-print meskipun sedang 'hidden' di UI */
    #m-books {
        display: block !important;
    }
}
</style>

<script src="js/admin.js"></script>
</body>
</html>