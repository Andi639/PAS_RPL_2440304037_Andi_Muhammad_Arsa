# Sistem Manajemen Produksi Makanan Lokal (Kue Lokal Borneo)

Aplikasi web berbasis **PHP 8** dan **MySQL** untuk mengelola katalog produk kue tradisional, pemesanan pelanggan, pemantauan status produksi, pengurangan stok bahan baku otomatis berbasis resep, serta pelaporan operasional bagi UMKM **Kue Lokal Borneo**.

Proyek ini disusun untuk memenuhi **Proyek Akhir Semester (PAS)** mata kuliah **Rekayasa Perangkat Lunak (Kode MK: 26TJ453025)** — **Proyek 17 (Tema 4: Technopreneurship dan Usaha)**.

---

## 👤 Identitas Pengembang

- **Nama:** Andi Muhammad Arsa
- **NPM:** 2440304037
- **Program Studi:** Sarjana Teknik Komputer, Fakultas Teknik, Universitas Borneo Tarakan
- **Dosen Pengampu:** Kharis Hudaiby Hanif, S.Pd., M.Kom.
- **Tahun:** 2026

---

## ✨ Fitur Utama

- **Autentikasi & Hak Akses (RBAC):** Pemisahan login dan halaman untuk 3 peran (**Pelanggan**, **Bagian Produksi**, dan **Pemilik Usaha**) menggunakan hashing `bcrypt` dan session PHP.
- **Katalog Produk & Resep (`pemilik/produk.php`):** Menampilkan daftar produk kue lokal lengkap dengan harga dan takaran bahan baku per loyang dari tabel `resep_produk`.
- **Pemesanan & Pelacakan Status (`pelanggan/index.php`):** Pelanggan dapat memesan kue dan memantau status pesanan secara berurutan (`Menunggu` → `Diproses` → `Selesai`).
- **Manajemen Stok Bahan Baku (`produksi/stok.php`):** Bagian Produksi dapat melihat stok bahan terkini dan mencatat penambahan stok masuk.
- **Validasi & Pengurangan Stok Otomatis (`actions/produksi_mulai.php`):** Saat produksi dimulai, sistem menghitung kebutuhan bahan berdasarkan resep × jumlah pesanan dan memotong stok secara atomik menggunakan transaksi InnoDB (`BEGIN TRANSACTION`, `FOR UPDATE`, `COMMIT`, `ROLLBACK`). Jika ada bahan yang kurang, transaksi dibatalkan otomatis dan stok tidak menjadi negatif.
- **Dashboard & Laporan Rekap (`pemilik/index.php` & `pemilik/laporan.php`):** Menampilkan ringkasan total pesanan, pendapatan selesai, rekap pemakaian bahan baku, serta fitur **Cetak Laporan**.

---

## 🛠️ Teknologi yang Digunakan

- **Server Web & Runtime:** Apache, PHP 8 (native) melalui **Laragon 5**
- **Basis Data:** MySQL (`kue_lokal_borneo`) dengan 7 tabel relasional (InnoDB)
- **Antarmuka (Frontend):** HTML5, CSS3, dan Vanilla JavaScript
- **Keamanan & Keandalan:** PDO Prepared Statements, `password_hash()` / `password_verify()` (`bcrypt`), Session RBAC, dan Transaksi Database Atomik
- **Tools:** Visual Studio Code, HeidiSQL, Git, Google Chrome

---

## 📁 Struktur Direktori

```text
PAS_RPL_2440304037_Andi Muhammad Arsa/
├── actions/          # Logika backend (auth, pemesanan, mulai produksi, update stok)
├── assets/           # File CSS dan JavaScript
├── config/           # Konfigurasi koneksi database (PDO) & middleware auth/RBAC
├── database/         # File skema & data awal SQL (kue_lokal_borneo.sql)
├── pelanggan/        # Antarmuka katalog, pemesanan, dan riwayat status pelanggan
├── pemilik/          # Antarmuka dashboard, kelola produk/resep, dan laporan rekap
├── produksi/         # Antarmuka antrean produksi dan stok bahan baku
├── index.php         # Halaman login & landing page
└── README.md         # Dokumentasi proyek