/* ================= NAVIGASI DASHBOARD ================= */
function showUser(id, e) {
  // 1. Sembunyikan semua konten
  document.querySelectorAll('.content').forEach(s => s.classList.add('hidden'));
  
  // 2. Tampilkan section yang dipilih
  const targetSection = document.getElementById(id);
  if (targetSection) {
    targetSection.classList.remove('hidden');
  }

  // 3. Update menu aktif di sidebar
  document.querySelectorAll('.sidebar a').forEach(a => a.classList.remove('active'));
  
  // Perbaikan: Pastikan e.target ada sebelum menambah class active
  if (e && e.target) {
    e.target.classList.add('active');
    // Update judul di topbar
    const pageTitle = document.querySelector('.page-title');
    if (pageTitle) pageTitle.innerText = e.target.innerText;
  }
}

/* ================= FUNGSI LOGOUT ================= */
function logout() {
  if (confirm("Apakah anda yakin ingin keluar?")) {
    // Mengarahkan ke file PHP yang menghapus session
    window.location.href = "auth/logout.php";
  }
}

/* ================= AMBIL DATA DARI DATABASE ================= */
async function loadUserBooks() {
  try {
    const response = await fetch("api/books.php");
    const data = await response.json();
    
    const table = document.getElementById("userBookList");
    if (!table) return;

    table.innerHTML = `
      <tr>
        <th>Judul</th>
        <th>Genre</th>
        <th>Penulis</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>
    `;

    data.forEach(book => {
      table.innerHTML += `
        <tr>
          <td>${book.judul}</td>
          <td>${book.genre}</td>
          <td>${book.penulis}</td>
          <td>${book.stok}</td>
          <td>
            <button class="btn primary" onclick="borrowBook(${book.id})">Pinjam</button>
          </td>
        </tr>
      `;
    });
  } catch (err) {
    console.error("Gagal memuat buku:", err);
  }
}

/* ================= FITUR PINJAM ================= */
async function borrowBook(id) {
  if (!confirm("Konfirmasi peminjaman buku?")) return;

  const fd = new FormData();
  fd.append('book_id', id);

  const res = await fetch("api/borrow.php", {
    method: "POST",
    body: fd
  });

  if (res.ok) {
    alert("Buku berhasil dipinjam!");
    location.reload(); // Refresh untuk update stok dan riwayat
  } else {
    alert("Gagal meminjam buku. Periksa koneksi atau stok.");
  }
}

// Jalankan fungsi load data saat halaman siap
document.addEventListener("DOMContentLoaded", () => {
  loadUserBooks();
});