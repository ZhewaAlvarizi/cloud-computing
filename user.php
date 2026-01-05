<?php
session_start();
require_once "config/database.php";
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

// Statistik sederhana untuk dashboard
$uid = $_SESSION['user']['id'];
$countDipinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM borrow WHERE user_id = $uid AND status='dipinjam'"))['t'];
$totalBuku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM books"))['t'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/admin.css">
    <title>Papan Utama Pengguna | LIBSYS</title>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="logo">LIBSYS<span>.</span>USER</div>
        <nav>
            <a class="active" onclick="showSection('udash', event)">Ringkasan</a>
            <a onclick="showSection('ubooks', event)">Katalog Lengkap</a>
            <a onclick="showSection('upro', event)">Pengaturan Akun</a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <span class="page-title">Beranda Perpustakaan</span>
            <button class="btn danger" onclick="location.href='auth/logout.php'">LOGOUT</button>
        </header>

        <section id="udash" class="content">
            <div class="welcome-card" style="background: linear-gradient(135deg, var(--primary), #1e40af); padding: 30px;">
                <h1>Selamat Datang Kembali, <?= $_SESSION['user']['username'] ?></h1>
                <p>Temukan pengetahuan baru melalui koleksi buku digital kami hari ini.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 25px;">
                <div class="stat-card" style="border-top: 4px solid var(--primary);">
                    <p style="color: var(--text-dim); font-size: 14px;">Buku Dipinjam</p>
                    <h2 style="font-size: 32px; margin-top: 10px;"><?= $countDipinjam ?></h2>
                </div>
                <div class="stat-card" style="border-top: 4px solid #10b981;">
                    <p style="color: var(--text-dim); font-size: 14px;">Total Koleksi</p>
                    <h2 style="font-size: 32px; margin-top: 10px;"><?= $totalBuku ?></h2>
                </div>
                <div class="stat-card" style="border-top: 4px solid #facc15;">
                    <p style="color: var(--text-dim); font-size: 14px;">Batas Waktu</p>
                    <p style="font-size: 14px; margin-top: 10px; color: white;">7 Hari Peminjaman</p>
                </div>
            </div>

            <div style="margin-top: 40px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3>Daftar Peminjaman Berlangsung</h3>
                </div>
                <div class="table-container">
                    <table id="myBorrowTable">
                        </table>
                </div>
            </div>
        </section>

        <section id="ubooks" class="content hidden">
            <div style="margin-bottom: 30px;">
                <h2>Katalog Koleksi</h2>
                <p style="color: var(--text-dim);">Gunakan filter dan pencarian untuk menemukan buku yang spesifik.</p>
            </div>

            <div style="background: var(--card-bg); padding: 25px; border-radius: 12px; border: 1px solid var(--glass-border); margin-bottom: 30px;">
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div style="flex: 2; min-width: 300px;">
                        <input type="text" id="userSearch" placeholder="Cari judul buku atau nama penulis..." onkeyup="searchAndFilter()" style="width: 100%; padding: 12px; border-radius: 8px; background: rgba(0,0,0,0.3); border: 1px solid var(--glass-border); color: white;">
                    </div>
                    <div style="flex: 1; min-width: 200px;">
                        <select id="genreFilter" onchange="searchAndFilter()" style="width: 100%; padding: 12px; border-radius: 8px; background: rgba(0,0,0,0.3); border: 1px solid var(--glass-border); color: white;">
                            <option value="all">Semua Kategori Genre</option>
                            <?php
                            $catQuery = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_genre ASC");
                            while($cat = mysqli_fetch_assoc($catQuery)) {
                                echo "<option value='".strtolower($cat['nama_genre'])."'>".$cat['nama_genre']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="table-container">
                <table id="userCatalogTable">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Genre</th>
                            <th>Ketersediaan</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody id="catalogBody"></tbody>
                </table>
            </div>
        </section>

        <section id="upro" class="content hidden">
            <div class="stat-card" style="max-width: 500px;">
                <h3>Profil Anggota</h3>
                <div style="margin-top: 20px;">
                    <p style="margin-bottom: 10px; color: var(--text-dim);">Nama Pengguna</p>
                    <p style="font-weight: bold; font-size: 18px; margin-bottom: 20px;"><?= $_SESSION['user']['username'] ?></p>
                    
                    <p style="margin-bottom: 10px; color: var(--text-dim);">Status Keanggotaan</p>
                    <span class="badge" style="background: #10b981;">Aktif</span>
                </div>
            </div>
        </section>
    </main>
</div>

<script>
let allBooks = [];

function showSection(id, e) {
    document.querySelectorAll('.content').forEach(s => s.classList.add('hidden'));
    document.getElementById(id).classList.remove('hidden');
    document.querySelectorAll('.sidebar nav a').forEach(a => a.classList.remove('active'));
    if(e) e.currentTarget.classList.add('active');
    if(id === 'ubooks') fetchAllBooks();
}

async function fetchAllBooks() {
    const res = await fetch("api/books.php");
    allBooks = await res.json();
    renderCatalog(allBooks);
}

function renderCatalog(data) {
    const tbody = document.getElementById('catalogBody');
    tbody.innerHTML = "";
    if(data.length === 0) {
        tbody.innerHTML = "<tr><td colspan='5' style='text-align:center;'>Data tidak ditemukan.</td></tr>";
        return;
    }
    data.forEach(b => {
        tbody.innerHTML += `
            <tr>
                <td style="font-weight: bold;">${b.judul}</td>
                <td>${b.penulis}</td>
                <td><span class="badge" style="background: rgba(255,255,255,0.1);">${b.nama_genre}</span></td>
                <td>${b.stok} Unit</td>
                <td><button class="btn primary" onclick="borrowBook(${b.id})">Pinjam</button></td>
            </tr>`;
    });
}

function searchAndFilter() {
    const s = document.getElementById('userSearch').value.toLowerCase();
    const g = document.getElementById('genreFilter').value.toLowerCase();
    const filtered = allBooks.filter(b => {
        const ms = b.judul.toLowerCase().includes(s) || b.penulis.toLowerCase().includes(s);
        const mg = g === "all" || b.nama_genre.toLowerCase() === g;
        return ms && mg;
    });
    renderCatalog(filtered);
}

async function borrowBook(id) {
    if(!confirm("Konfirmasi peminjaman buku?")) return;
    const fd = new FormData(); fd.append('book_id', id);
    const res = await fetch("api/borrow_book.php", { method: "POST", body: fd });
    const out = await res.text();
    if(out.trim()==='success') { 
        alert("Peminjaman berhasil dicatat."); 
        location.reload(); 
    } else alert("Stok buku tidak mencukupi.");
}

async function loadMyBorrow() {
    const res = await fetch("api/get_my_borrow.php");
    const data = await res.json();
    const table = document.getElementById('myBorrowTable');
    table.innerHTML = `<tr><th>Tajuk</th><th>Mulai Pinjam</th><th>Tenggat Kembali</th><th>Status</th></tr>`;
    
    if(data.length === 0) {
        table.innerHTML += `<tr><td colspan="4" style="text-align:center; padding: 30px; color: var(--text-dim);">Anda tidak memiliki pinjaman aktif.</td></tr>`;
        return;
    }
    data.forEach(d => {
        table.innerHTML += `<tr>
            <td>${d.judul}</td>
            <td>${d.tgl_pinjam}</td>
            <td style="color:#facc15; font-weight:bold;">${d.tgl_kembali}</td>
            <td><span class="badge">Dipinjam</span></td>
        </tr>`;
    });
}

window.onload = loadMyBorrow;
</script>
</body>
</html>