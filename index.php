<?php
session_start();
require_once __DIR__ . '/config/database.php';

// Jika sudah login, langsung arahkan sesuai peran
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'pemilik') {
        header('Location: pemilik/index.php');
        exit;
    } elseif ($_SESSION['role'] === 'produksi') {
        header('Location: produksi/index.php');
        exit;
    } else {
        header('Location: pelanggan/index.php');
        exit;
    }
}

$error = $_GET['error'] ?? ($_SESSION['error'] ?? '');
unset($_SESSION['error']);

// Ambil daftar produk aktif untuk ditampilkan di Beranda publik (tanpa harus login)
$produkBeranda = [];
try {
    $produkBeranda = $pdo->query("SELECT nama_produk, harga, deskripsi FROM produk WHERE status_aktif = 1 ORDER BY id_produk ASC")->fetchAll();
} catch (Throwable $e) {
    $produkBeranda = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kue Lokal Borneo Tarakan - Beranda Katalog Kue Tradisional Pesisir & Sistem Pemesanan">
    <title>Beranda &mdash; Kue Lokal Borneo Tarakan</title>
    <link rel="stylesheet" href="assets/css/login.css?v=20261218-2">
</head>
<body>

    <!-- Navigasi Beranda Publik -->
    <nav class="pub-nav" aria-label="Navigasi Beranda">
        <div class="pub-nav-inner">
            <a href="#beranda" class="pub-brand">
                <span class="brand-badge">KLB</span>
                <span>Kue Lokal Borneo</span>
            </a>
            <div class="pub-links">
                <a href="#beranda">Beranda</a>
                <a href="#katalog">Katalog Kue</a>
                <a href="#keunggulan">Tentang Kami</a>
                <a href="#login-box" class="btn-nav-cta">Masuk Sistem</a>
            </div>
        </div>
    </nav>

    <!-- Hero Pesisir Pantai Tarakan + Panel Login -->
    <section id="beranda" class="hero-coastal">
        <div class="hero-coastal-inner">

            <!-- Kiri: Beranda Publik -->
            <div class="hero-text">
                <div class="hero-kicker">
                    <span class="hero-dot" aria-hidden="true"></span>
                    <span>Cita Rasa Pesisir Kota Tarakan</span>
                </div>
                <h1>Kue Tradisional Asli Borneo, Segar dari Dapur Pesisir</h1>
                <p>
                    Nikmati kelezatan Amparan Tatak Pisang, Bingka Kentang, hingga Kue Sari Pengantin yang diolah higienis setiap hari. Jelajahi katalog di bawah atau masuk ke sistem untuk memesan dan memantau produksi secara langsung.
                </p>

                <div class="hero-actions">
                    <a href="#katalog" class="btn-hero-main">Lihat Katalog Kue &rarr;</a>
                    <a href="#keunggulan" class="btn-hero-ghost">Tentang Dapur Borneo</a>
                </div>

                <div class="hero-highlights">
                    <div class="hl-item">
                        <strong>100% Lokal</strong>
                        <span>Resep warisan pesisir Tarakan</span>
                    </div>
                    <div class="hl-item">
                        <strong>Bahan Segar</strong>
                        <span>Stok terkontrol &amp; higienis</span>
                    </div>
                    <div class="hl-item">
                        <strong>Real-Time</strong>
                        <span>Pantau antrean produksi online</span>
                    </div>
                </div>
            </div>

            <!-- Kanan: Form Login + 3 Tombol Isi Cepat -->
            <div id="login-box" class="login-card">
                <div class="login-card-header">
                    <h2>Masuk ke Sistem</h2>
                    <p>Pilih peran di bawah atau masukkan email &amp; kata sandi Anda.</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert-error" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form action="actions/auth_login.php" method="POST" autocomplete="off" id="loginForm">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="contoh: pemilik@kueborneo.id"
                            autocomplete="off"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <div class="password-field">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="toggle-pw" id="togglePw" aria-label="Tampilkan kata sandi">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">Masuk ke Sistem</button>
                </form>

                <!-- 3 Tombol Isi Cepat Role (Pemilik, Produksi, Pelanggan) -->
                <div class="quick-roles">
                    <div class="quick-roles-label">Akun Demo</div>
                    <div class="quick-roles-grid">
                        <button type="button" class="btn-role-fill" data-role="pemilik" data-email="pemilik@kueborneo.id" data-pass="password123">
                            Pemilik
                        </button>
                        <button type="button" class="btn-role-fill" data-role="produksi" data-email="produksi@kueborneo.id" data-pass="password123">
                            Produksi
                        </button>
                        <button type="button" class="btn-role-fill" data-role="pelanggan" data-email="pelanggan@kueborneo.id" data-pass="password123">
                            Pelanggan
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Katalog Publik (Bisa Dilihat Tanpa Login) -->
    <section id="katalog" class="pub-section">
        <div class="sec-head">
            <div>
                <h2>Katalog Kue Unggulan Borneo</h2>
                <p>Daftar kue tradisional pilihan yang tersedia untuk dipesan per loyang.</p>
            </div>
            <a href="#login-box" class="btn-hero-main" style="padding: 9px 16px; font-size: 13px;">Pesan Sekarang</a>
        </div>

        <div class="catalog-grid">
            <?php if (empty($produkBeranda)): ?>
                <article class="cake-card">
                    <span class="cake-chip">Kue Khas Borneo</span>
                    <h3>Amparan Tatak Pisang</h3>
                    <p>Kue tradisional lapis santan dan pisang manis khas Borneo per loyang.</p>
                    <div class="cake-price">Rp 45.000 / loyang</div>
                </article>
            <?php else: ?>
                <?php foreach ($produkBeranda as $pr): ?>
                    <article class="cake-card">
                        <span class="cake-chip">Tersedia</span>
                        <h3><?= htmlspecialchars($pr['nama_produk'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($pr['deskripsi'] ?: 'Kue tradisional olahan segar khas pesisir Tarakan.', ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="cake-price">Rp <?= number_format((int)$pr['harga'], 0, ',', '.') ?> / loyang</div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Bagian Tentang / Alur Sistem -->
    <section id="keunggulan" class="pub-section" style="padding-bottom: 50px;">
        <div class="sec-head">
            <div>
                <h2>Terintegrasi untuk 3 Peran Pengguna</h2>
                <p>Mendukung operasional usaha kue pesisir dari pemesanan pelanggan hingga laporan pemilik.</p>
            </div>
        </div>

        <div class="catalog-grid">
            <article class="cake-card">
                <span class="cake-chip">Pelanggan</span>
                <h3>Pemesanan Mudah</h3>
                <p>Pilih kue favorit, tentukan jumlah loyang dan tanggal ambil, lalu pantau status pesanan secara real-time.</p>
            </article>
            <article class="cake-card">
                <span class="cake-chip">Produksi</span>
                <h3>Kontrol Dapur &amp; Stok</h3>
                <p>Kelola antrean pembuatan kue dan pencatatan pemakaian bahan baku otomatis sesuai takaran resep.</p>
            </article>
            <article class="cake-card">
                <span class="cake-chip">Pemilik Usaha</span>
                <h3>Laporan &amp; Pendapatan</h3>
                <p>Pantau total pesanan, pendapatan bersih, bahan menipis, serta cetak rekap laporan kapan saja.</p>
            </article>
        </div>
    </section>

    <footer class="pub-footer">
        &copy; 2026 Kue Lokal Borneo &bull; Pesisir Kota Tarakan, Kalimantan Utara
    </footer>

    <script>
        const togglePw = document.getElementById('togglePw');
        const pwInput = document.getElementById('password');
        const emailInput = document.getElementById('email');

        togglePw.addEventListener('click', () => {
            const isHidden = pwInput.type === 'password';
            pwInput.type = isHidden ? 'text' : 'password';
            togglePw.textContent = isHidden ? 'Tutup' : 'Lihat';
        });

        // Tombol isi cepat email & kata sandi sesuai role
        const roleButtons = document.querySelectorAll('.btn-role-fill');
        roleButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                emailInput.value = btn.dataset.email || '';
                pwInput.value = btn.dataset.pass || '';
                roleButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                emailInput.focus();
            });
        });
    </script>
</body>
</html>
