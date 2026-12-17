<?php
require_once '../config/database.php';
require_once '../config/auth.php';
wajib_peran(['pemilik']);

$sukses = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_produk'])) {
    $nama = trim($_POST['nama_produk'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    if ($nama && $harga > 0) {
        $ins = $pdo->prepare("INSERT INTO produk (nama_produk, harga, deskripsi, status_aktif) VALUES (?, ?, ?, 1)");
        $ins->execute([$nama, $harga, $deskripsi]);
        $sukses = 'Produk baru berhasil ditambahkan.';
    }
}

$produkList = $pdo->query("SELECT * FROM produk ORDER BY id_produk DESC")->fetchAll();
$resepList = $pdo->query("
    SELECT r.id_produk, b.nama_bahan, r.jumlah_takaran, b.satuan
    FROM resep_produk r
    JOIN bahan_baku b ON b.id_bahan = r.id_bahan
    ORDER BY r.id_produk ASC
")->fetchAll();

$resepByProduk = [];
foreach ($resepList as $r) {
    $resepByProduk[$r['id_produk']][] = "{$r['nama_bahan']} (" . number_format($r['jumlah_takaran'], 0, ',', '.') . " {$r['satuan']})";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Kue Lokal Borneo</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=20261218-1">
</head>
<body>
    <div class="topbar">
        <div class="topbar-brand">
            <span class="topbar-badge">KLB</span>
            <span>Kue Lokal Borneo &mdash; Kelola Produk &amp; Resep</span>
        </div>
        <div class="topbar-nav">
            <a href="index.php">Dashboard</a>
            <a href="produk.php" class="active">Kelola Produk</a>
            <a href="laporan.php">Laporan &amp; Rekap</a>
            <a href="../actions/auth_logout.php" class="logout-link">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if ($sukses): ?><div class="alert alert-success"><?= htmlspecialchars($sukses) ?></div><?php endif; ?>

        <div class="card" style="margin-bottom: 20px;">
            <h2>Tambah Produk Kue Baru</h2>
            <form method="POST">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" required placeholder="Contoh: Kue Lam Banjar">
                <label>Harga per Loyang (Rp)</label>
                <input type="number" name="harga" min="1000" required placeholder="55000">
                <label>Deskripsi</label>
                <input type="text" name="deskripsi" placeholder="Deskripsi singkat produk">
                <button type="submit" name="tambah_produk" class="btn btn-primary" style="width:auto;">+ Simpan Produk</button>
            </form>
        </div>

        <div class="card">
            <h2>Daftar Produk & Takaran Resep</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Takaran Bahan per Loyang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produkList as $pr): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($pr['nama_produk']) ?></strong></td>
                        <td>Rp <?= number_format($pr['harga'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($pr['deskripsi']) ?></td>
                        <td><?= isset($resepByProduk[$pr['id_produk']]) ? implode(', ', $resepByProduk[$pr['id_produk']]) : '<em>Belum diatur</em>' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>