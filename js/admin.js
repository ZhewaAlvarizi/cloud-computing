function showSection(id, e) {
    document.querySelectorAll('.content').forEach(s => s.classList.add('hidden'));
    document.getElementById(id).classList.remove('hidden');
    document.querySelectorAll('.sidebar nav a').forEach(a => a.classList.remove('active'));
    if(e) e.target.classList.add('active');
    if(id === 'm-books') loadAdminBooks();
}

function openModal() { document.getElementById('bookModal').style.display = 'flex'; }
function closeModal() { document.getElementById('bookModal').style.display = 'none'; }
function closeEditModal() { document.getElementById('editModal').style.display = 'none'; }

async function loadAdminBooks() {
    const res = await fetch("api/books.php");
    const data = await res.json();
    renderTable(data);
}

function renderTable(data) {
    const table = document.getElementById("adminBookTable");
    table.innerHTML = `<tr><th>Judul</th><th>Genre</th><th>Stok</th><th>Aksi</th></tr>`;
    data.forEach(b => {
        table.innerHTML += `
            <tr>
                <td>${b.judul}</td>
                <td><span class="badge">${b.nama_genre || 'Umum'}</span></td>
                <td>${b.stok}</td>
                <td>
                    <button class="btn primary" onclick='openEditModal(${JSON.stringify(b)})'>Edit</button>
                    <button class="btn danger" onclick="deleteBook(${b.id})">Hapus</button>
                </td>
            </tr>`;
    });
}

function openEditModal(book) {
    document.getElementById('editModal').style.display = 'flex';
    document.getElementById('e_id').value = book.id;
    document.getElementById('e_judul').value = book.judul;
    document.getElementById('e_penulis').value = book.penulis;
    document.getElementById('e_stok').value = book.stok;
    document.getElementById('e_category_id').value = book.category_id;
}

async function saveBook(event) {
    event.preventDefault();

    // Ambil data dari form modal
    const judul = document.getElementById('m_judul').value;
    const penulis = document.getElementById('m_penulis').value;
    const stok = document.getElementById('m_stok').value;
    const category_id = document.getElementById('m_category_id').value;

    const fd = new FormData();
    fd.append('judul', judul);
    fd.append('penulis', penulis);
    fd.append('stok', stok);
    fd.append('category_id', category_id);

    try {
        const res = await fetch("api/add_book.php", { 
            method: "POST", 
            body: fd 
        });
        
        const result = await res.text();

        if (result.trim() === "success") {
            alert("✅ Buku Berhasil Ditambahkan!");
            closeModal(); // Tutup modal
            document.querySelector("form").reset(); // Reset isi form
            loadAdminBooks(); // Refresh tabel tanpa reload halaman
        } else {
            alert("❌ Gagal: " + result);
        }
    } catch (error) {
        console.error("Error:", error);
        alert("Terjadi kesalahan koneksi ke server.");
    }
}


async function deleteBook(id) {
    if(confirm("Hapus buku ini?")) {
        await fetch(`api/delete_book.php?id=${id}`);
        loadAdminBooks();
    }
}

function searchBook() {
    let input = document.getElementById('adminSearch').value.toLowerCase();
    let rows = document.querySelectorAll('#adminBookTable tr:not(:first-child)');
    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(input) ? '' : 'none';
    });
}

function toggleBlock(id) { window.location.href = `api/toggle_user.php?id=${id}`; }
function logout() { window.location.href = "auth/logout.php"; }

// Fungsi untuk memanggil modal dan mengisi datanya
function openEditModal(id, judul, penulis, stok, category_id) {
    document.getElementById('editModal').style.display = 'flex';
    
    // Isi form dengan data yang ada
    document.getElementById('e_id').value = id;
    document.getElementById('e_judul').value = judul;
    document.getElementById('e_penulis').value = penulis;
    document.getElementById('e_stok').value = stok;
    document.getElementById('e_category_id').value = category_id;
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

// Fungsi Update ke Database
async function updateBook(event) {
    event.preventDefault();
    const fd = new FormData();
    fd.append('id', document.getElementById('e_id').value);
    fd.append('judul', document.getElementById('e_judul').value);
    fd.append('penulis', document.getElementById('e_penulis').value);
    fd.append('stok', document.getElementById('e_stok').value);
    fd.append('category_id', document.getElementById('e_category_id').value);

    const res = await fetch("api/update_book.php", { method: "POST", body: fd });
    const out = await res.text();
    
    if(out.trim() === 'success') {
        alert("Data berhasil diperbarui!");
        closeEditModal();
        loadAdminBooks(); // Segarkan tabel
    } else {
        alert("Gagal mengupdate data");
    }
}

// Update fungsi loadAdminBooks agar tombol editnya mengirim parameter dengan benar
async function loadAdminBooks() {
    const res = await fetch("api/books.php");
    const data = await res.json();
    const table = document.getElementById("adminBookTable");
    table.innerHTML = `<tr><th>Judul</th><th>Penulis</th><th>Stok</th><th>Aksi</th></tr>`;
    
    data.forEach(b => {
        table.innerHTML += `
            <tr>
                <td>${b.judul}</td>
                <td>${b.penulis}</td>
                <td>${b.stok}</td>
                <td>
                    <button class="btn primary" onclick="openEditModal(${b.id}, '${b.judul}', '${b.penulis}', ${b.stok}, ${b.category_id})">Edit</button>
                    <button class="btn danger" onclick="deleteBook(${b.id})">Hapus</button>
                </td>
            </tr>`;
    });
}