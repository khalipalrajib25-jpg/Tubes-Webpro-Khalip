# 🍳 Resep Kita

**Resep Kita** adalah website katalog resep rumahan berbasis **PHP** dan **MySQL** yang menggabungkan daftar menu interaktif, fitur favorit, forum diskusi komunitas, serta panel admin dalam satu tampilan hangat dan responsif dengan palet warna oranye-krem dan tipografi *Plus Jakarta Sans*.

Proyek ini dibuat sebagai Tugas Besar (Tubes) mata kuliah Pemrograman Web.

---

## ✨ Fitur Utama

### 1. Beranda (`index.php`)
- Banner utama dengan tombol pintas menuju seluruh katalog resep.
- Ringkasan kategori menu (**Makanan Berat**, **Camilan**, dan **Minuman**) yang jumlahnya diambil langsung dari database MySQL.
- Rekomendasi menu pilihan dan pratinjau obrolan terbaru dari forum diskusi.
- *Sidebar* navigasi tetap (*sticky*) untuk berpindah halaman dengan cepat.

### 2. Katalog & Pencarian Resep (`katalog.php`)
- Menampilkan **15 resep aktif** (6 Makanan Berat, 3 Camilan, dan 6 Minuman).
- Kolom pencarian resep berdasarkan judul.
- Filter tab berdasarkan kategori dan tab **Favorit**.
- Efek interaktif pada kartu menu dan ikon hati untuk menandai favorit.

### 3. Detail Resep Interaktif (`resep.php`)
- Badge informasi memasak (waktu, porsi, dan tingkat kesulitan).
- **Checklist interaktif** untuk bahan dan langkah pembuatan saat sedang memasak.
- Tombol simpan ke **Favorit** menggunakan `localStorage` browser.
- Kolom ulasan/catatan menu bagi pengguna yang sudah login.

### 4. Forum Diskusi & Request Resep (`diskusi.php`)
- Pengguna yang login dapat membuat pesan baru, membalas pesan secara berjenjang (*reply*), dan mengedit/menghapus pesannya sendiri.
- Pengelompokan label topik: **Request Resep**, **Tips Masak**, **Tanya Jawab**, dan **Umum**.
- Fitur pencarian obrolan/nama, tombol dukungan (*like*), dan **pesan disematkan (*pin*)** oleh admin.

### 5. Autentikasi & Keamanan
- Sistem registrasi, login, dan logout pengguna terpisah dari sesi admin.
- Password diamankan menggunakan *hashing* satu arah **bcrypt** (`password_hash()` dan `password_verify()`).
- Hak edit dan hapus pesan dibatasi khusus untuk pemilik pesan atau admin.

### 6. Panel Kontrol Admin (`admin/`)
- **Kelola Resep (CRUD):** Tambah resep baru, ubah detail menu, unggah foto otomatis dengan validasi tipe file, dan hapus resep.
- **Moderasi Forum:** Kirim pengumuman/balasan sebagai Admin, sematkan pesan penting, serta edit/hapus pesan masuk.

---

## 🛠️ Teknologi yang Digunakan

| Lapisan | Teknologi |
| :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript, Google Fonts (*Plus Jakarta Sans*) |
| **Backend** | PHP |
| **Database** | MySQL (`phpMyAdmin`) |
| **Penyimpanan Klien** | `localStorage` (untuk fitur resep favorit) |
| **Web Server Lokal** | XAMPP (Apache + MySQL) |

---

## 📂 Struktur Folder & File

```text
Tubes-Webpro-Khalip/
├── admin/                  # Halaman & logika Panel Admin
├── Gambar/                 # Aset foto makanan & minuman
├── db_resep.sql            # File ekspor database MySQL
├── koneksi.php             # Konfigurasi koneksi ke database db_resep
├── index.php               # Halaman Beranda
├── katalog.php             # Halaman Katalog, filter & pencarian resep
├── resep.php               # Halaman Detail resep, checklist & ulasan
├── diskusi.php             # Halaman Forum diskusi & request resep
├── edit_diskusi.php        # Halaman edit pesan diskusi
├── tentang.php             # Halaman Tentang Kami
├── login.php               # Halaman login pengguna
├── register.php            # Halaman pendaftaran akun baru
├── logout.php              # Proses logout pengguna
├── script.js               # Interaksi JavaScript (filter, favorit, reply, dll.)
└── style.css               # Styling utama tema oranye-krem
```

---

## 🗄️ Struktur Database (`db_resep`)

Database terdiri dari **5 tabel utama**:
1. **`users`** — Menyimpan data akun pengguna forum dan password ter-*hash*.
2. **`resep`** — Menyimpan data katalog resep (judul, *slug*, kategori, waktu, bahan, langkah, dan gambar).
3. **`saran_resep`** — Menyimpan pesan utama dan balasan forum (`parent_id`, `is_pinned`, `kategori`).
4. **`saran_likes`** — Merekam dukungan (*like*) pengguna agar satu akun tidak menyukai pesan yang sama lebih dari sekali.
5. **`komentar_resep`** — Menyimpan ulasan pengguna pada halaman detail masing-masing resep.

---

## 🚀 Cara Menjalankan di Lokal (XAMPP)

1. **Clone atau download repository**
   ```bash
   git clone [https://github.com/khalipalrajib25-jpg/Tubes-Webpro-Khalip.git](https://github.com/khalipalrajib25-jpg/Tubes-Webpro-Khalip.git)
   ```
   Pindahkan folder hasil download ke dalam direktori `C:\xampp\htdocs\` (misalnya beri nama folder `Assesment`).

2. **Jalankan Apache & MySQL**
   Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.

3. **Import Database**
   - Buka `http://localhost/phpmyadmin` di browser.
   - Buat database baru bernama **`db_resep`**.
   - Pilih tab **Import**, unggah file **`db_resep.sql`**, lalu klik **Go / Import**.

4. **Cek Koneksi**
   Pastikan pengaturan di `koneksi.php` sesuai dengan konfigurasi MySQL lokal (default XAMPP: host `localhost`, user `root`, password kosong, database `db_resep`).

5. **Buka Website**
   Akses melalui browser di alamat:
   ```text
   http://localhost/Assesment/
   ```
---

## 👤 Pembuat

- **Nama:** Muhamad Khalip Al Rajib
- **Program Studi:** D3 Teknologi Komputer, Telkom University
- **Repository:** [github.com/khalipalrajib25-jpg/Tubes-Webpro-Khalip](https://github.com/khalipalrajib25-jpg/Tubes-Webpro-Khalip)
